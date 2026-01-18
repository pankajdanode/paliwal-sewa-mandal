<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
namespace App\Controller\Admin;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;
use Cake\I18n\Time;
use Cake\Mailer\MailerAwareTrait;
use Authentication\IdentityInterface;
use Cake\Event\EventInterface;
use Cake\Utility\Inflector;
use Cake\Datasource\Exception\RecordNotFoundException;

use App\Model\Table\ScholarshipDocumentsTable;
use App\Model\Table\ScholarshipEducationsTable;
use App\Model\Table\ScholarshipRecommendationsTable;

use App\Service\MinioService;

class ScholarshipsController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    protected \App\Model\Table\UserDetailsTable $UserDetails;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
    protected ScholarshipDocumentsTable $ScholarshipDocuments;
	protected ScholarshipEducationsTable $ScholarshipEducations;
	protected ScholarshipRecommendationsTable $ScholarshipRecommendations;
	
	public function initialize(): void{
        parent::initialize();
        $this->ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');
		$this->ScholarshipEducations = $this->fetchTable('ScholarshipEducations');
		$this->ScholarshipRecommendations = $this->fetchTable('ScholarshipRecommendations');
		// Users is automatically available in UsersController
        $this->UserDetails = $this->fetchTable('UserDetails');
        $this->FamilyMembers = $this->fetchTable('FamilyMembers'); 
		//$this->viewBuilder()->setLayout('admin');       
	}
	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		
	}

    public function index(){
        $this->set("pageTitle","Scholarships");
        $this->set('menu', 'scholarships');
        $this->set('submenu', 'scholarships');

        $search = (string)($this->request->getQuery('search') ?? '');
        $Scholarships = $this->fetchTable('Scholarships');

        $query = $Scholarships->find()
            ->where(['Scholarships.is_deleted' => 0])
            ->order(['Scholarships.created' => 'DESC']);

        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Scholarships.unique_id LIKE' => "%$search%",
                    'Scholarships.student_name LIKE' => "%$search%",
                    'Scholarships.email LIKE' => "%$search%",
                    'Scholarships.mobile LIKE' => "%$search%",
                ]
            ]);
        }

        $scholarships = $this->paginate($query, [
            'limit' => 25,
            'sortableFields' => [
                'Scholarships.id','Scholarships.unique_id','Scholarships.student_name','Scholarships.email','Scholarships.mobile','Scholarships.status','Scholarships.created'
            ]
        ]);

        $statusMap = [1 => 'Approved', 2 => 'Under Review', 3 => 'Rejected', 4 => 'Pending'];
        $this->set(compact('scholarships','search','statusMap'));
    }

    public function edit($id = null){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Edit Scholarship");
        $this->set('menu', 'admin');
        $this->set('submenu', 'scholarships');

        $scholarshipsTable = $this->fetchTable('Scholarships');
        $scholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $scholarship = $scholarshipsTable->find()
            ->where(['Scholarships.id' => (int)$id])
            ->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])
            ->firstOrFail();
        //print_r($scholarship); exit;
        $isApproved = ((int)($scholarship->status ?? 0) === 1);
        $canEdit = ((int)($scholarship->status ?? 0) === 2); // Under Review

		if ($this->request->is(['patch','post','put'])) {
			//echo Time::now(); exit;
            $minio = new MinioService();
			//print_r($data); exit;
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {				
				$flag=true;
				$msg='';
				//echo Time::now(); exit;
				$scholarshipData = $data;
				//print_r($scholarshipData); exit;
				if(!empty($scholarshipData)) {
					//print_r($scholarshipData); 
					//exit;
					if (!empty($scholarshipData['date_of_birth'])) {
						$dob = \DateTime::createFromFormat('d-m-Y', $scholarshipData['date_of_birth']);
						if($dob){
							$scholarshipData['date_of_birth'] = $dob->format('Y-m-d');
						}
					}
					//print_r($scholarshipData); exit;
					$flag=true;
					$msg='';
					if (isset($scholarshipData['eds']) && !empty($scholarshipData['eds'])) {
						$edsdata = [];
						foreach ($scholarshipData['eds'] as $val) {
							$decoded = json_decode($val, true);
							if (isset($decoded[0])) {
								$edsdata[] = $decoded[0];
							} else {
								$edsdata[] = $decoded; 
							}
						}
						$scholarshipData['scholarship_educations'] = $edsdata;
						unset($scholarshipData['eds']);						
					}
					if (isset($scholarshipData['rbs']) && !empty($scholarshipData['rbs'])) {
						$rbdata = [];
						foreach ($scholarshipData['rbs'] as $val) {
							$decoded = json_decode($val, true);
							if (isset($decoded[0])) {
								$rbdata[] = $decoded[0];
							} else {
								$rbdata[] = $decoded; 
							}
						}
						$scholarshipData['scholarship_recommendations'] = $rbdata;
						unset($scholarshipData['rbs']);
					}

                    // Document upload START
                    $savedFiles = [];
					if(isset($scholarshipData['documents']) && !empty($scholarshipData['documents'])){											
						$uploadedFiles = $scholarshipData['documents'];	
						foreach ($uploadedFiles as $file) {
							//print_r($file);
							if($file && !$file->getError()) {
								$publicUrl = $minio->upload(
									'paliwal',     // bucket key
									$file,
									'scholarships'
								);
								//echo $publicUrl; exit;
								$filename = basename($publicUrl);
								$originalName = $file->getClientFilename();
								//$filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
								$fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
								$fileType = $file->getClientMediaType();
								$fileSize = $file->getSize();
								//$file->moveTo($dirTemp.DS.$filename);			
								$savedFiles[] = ['public_url'=>$publicUrl,'original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize];	
							}
							
						}
						//print_r($savedFiles); exit;						
						$scholarshipData['scholarship_documents'] = $savedFiles;
                        unset($scholarshipData['documents']);
					}
					//print_r($scholarshipData); exit;
                    // Document upload END

					$scholarship = $this->Scholarships->patchEntity($scholarship, $scholarshipData, [
					'associated' => ['ScholarshipEducations', 'ScholarshipRecommendations', 'ScholarshipDocuments']]);
					$scholarship->status = 2;				
					$scholarship->is_deleted = 0;
					//$user->created = Time::now();
					//$user->modified = Time::now();
					if ($this->Scholarships->save($scholarship)) {
						//print_r($scholarship); exit;
						$scholarshipId = $scholarship->id;						
						// Send Email Notification to Member and Admin
						try {							
							$this->getMailer('User')->send('scholarship', [$scholarship]); 
							$this->getMailer('User')->send('scholarshiptoadmin', [$scholarship]);
							
						} catch (\Exception $e) {
                            //$msg ='Email could not be sent: '.$e->getMessage();	
                            //$this->Message($msg,0);						
						}
						$msg ='स्कॉलरशिप आवेदन फॉर्म सफलतापूर्वक सहेजा गया है ।';
						$this->Message($msg);
						//$session->delete('UserScholarshipData');
						return $this->redirect(['action' => 'index']);
					}
					$this->Message('स्कॉलरशिप आवेदन फॉर्म सहेजा नहीं जा सका। कृपया पुनः प्रयास करें ।',0);
				}	
				$this->Message('स्कॉलरशिप आवेदन फॉर्म विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें । ',0);
			}	
			$this->Message('स्कॉलरशिप आवेदन फॉर्म विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।',0);	
		}
		//$this->set(compact('scholarship'));	
        $statusOptions = [1 => 'Approved', 2 => 'Under Review', 3 => 'Rejected', 4 => 'Pending'];
        $this->set(compact('scholarship', 'statusOptions', 'isApproved', 'canEdit'));	
	}

    

    public function delete($id = null){
        $scholarshipsTable = $this->fetchTable('Scholarships');
        $sch = $scholarshipsTable->get((int)$id);
        if ((int)($sch->status ?? 0) === 1) {
            $this->Message('Approved scholarship cannot be deleted.', 0);
            return $this->redirect(['action' => 'index']);
        }
        $sch->is_deleted = 1;
        if ($scholarshipsTable->save($sch)) {
            $this->Message('Scholarship deleted successfully.');
        } else {
            $this->Message('Scholarship could not be deleted. Please try again.', 0);
        }
        return $this->redirect(['action' => 'index']);
    }

    public function deletepermanant($id = null){
        $minio = new MinioService();
        $scholarshipsTable = $this->fetchTable('Scholarships');
        $scholarship = $scholarshipsTable->find()
            ->where(['Scholarships.id' => (int)$id])
            ->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])
            ->firstOrFail();
        //print_r($scholarship); exit;
        // Prevent delete if approved
        if ((int)($scholarship->status ?? 0) === 1) {
            $this->Message('Approved scholarship cannot be deleted.', 0);
            return $this->redirect(['action' => 'index']);
        }
        // DELETE MINIO STORAGE FILES FIRST
        if (!empty($scholarship->scholarship_documents)) {            
            foreach($scholarship->scholarship_documents as $doc){
                $path = 'scholarships/'.$doc->file_name; 
                if($minio->exists('paliwal', $path)) {
                    $minio->delete('paliwal', $path);
                    
                }
            }
        }
        // NOW DELETE MAIN RECORD → ASSOCIATIONS AUTO DELETE
        if ($scholarshipsTable->delete($scholarship)) {
            
            $this->Message('Scholarship permanently deleted successfully. All details have been permanently deleted.');
        } else {
            $this->Message('Scholarship could not be deleted. Please try again.', 0);
        }
        return $this->redirect(['action' => 'index']);
    }

    public function deletedocument($scholarshipId, $docId){
       $Scholarships = $this->fetchTable('Scholarships');
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $doc = $ScholarshipDocuments->find()
            ->where(['id' => (int)$docId, 'scholarship_id' => (int)$scholarshipId])
            ->firstOrFail();
        //print_r($doc); exit;
        $minio = new MinioService();
        $path = 'scholarships/'.$doc->file_name;
        
        if ($ScholarshipDocuments->delete($doc)) {
            		
            if ($minio->exists('paliwal', $path)) {
                $result = $minio->delete('paliwal', $path);
            }            
            $this->Message('Document deleted Successfully.');
        } else {
            $this->Message('Document could not be deleted.', 0);
        }
        return $this->redirect(['action' => 'edit', $scholarshipId]);
    }

    
}

?>
