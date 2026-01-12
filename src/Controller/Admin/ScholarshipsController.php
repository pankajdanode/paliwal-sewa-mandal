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

class ScholarshipsController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    protected \App\Model\Table\UserDetailsTable $UserDetails;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	
	public function initialize(): void{
        parent::initialize();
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

        $Scholarships = $this->fetchTable('Scholarships');
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $scholarship = $Scholarships->find()
            ->where(['Scholarships.id' => (int)$id])
            ->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])
            ->firstOrFail();

        $isApproved = ((int)($scholarship->status ?? 0) === 1);
        $canEdit = ((int)($scholarship->status ?? 0) === 2); // Under Review

		if ($this->request->is(['patch','post','put'])) {
			//echo Time::now(); exit;
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {				
				$flag=true;
				$msg='';
				//echo Time::now(); exit;
				if(isset($data['documents']) && !empty($data['documents'])){											
					$uploadedFiles = $data['documents'];
					//print_r($uploadedFiles); exit; //echo '<br>';					
					$dirTemp = WWW_ROOT.'uploads'.DS.'temp';
					$dirScholarships = WWW_ROOT.'uploads'.DS.'scholarships';
					if(!is_dir(dirname($dirScholarships))) {
						mkdir(dirname($dirScholarships), 0755, true);
					}
					$savedFiles = [];
					foreach ($uploadedFiles as $file) {
						//print_r($file);
						if($file && !$file->getError()) {
							$microTime = microtime(true);
							$microTimeFormatted = sprintf('%.6f', $microTime); // e.g., 1721208811.123456
							$timestamp = str_replace('.', '', $microTimeFormatted); // e.g., 1721208811123456

							$originalName = $file->getClientFilename();
							$safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);

							$filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
							$fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
							$fileType = $file->getClientMediaType();
							$fileSize = $file->getSize();
							$file->moveTo($dirTemp.DS.$filename);			
							$savedFiles[] = ['original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize];	
						}
						
					}
					//print_r($savedFiles); exit;
				}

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

					$scholarship = $this->Scholarships->patchEntity($scholarship, $scholarshipData, [
					'associated' => ['ScholarshipEducations', 'ScholarshipRecommendations']]);
					$scholarship->status = 2;				
					$scholarship->is_deleted = 0;
					//$user->created = Time::now();
					//$user->modified = Time::now();
					if ($this->Scholarships->save($scholarship)) {
						//print_r($scholarship); exit;
						$scholarshipId = $scholarship->id;						
						
						if(!empty($savedFiles)) {
							//print_r($savedFiles); exit;						
							foreach($savedFiles as $savedFile){
								$filename = $savedFile['file_name'];
								$sourcePath = $dirTemp.DS.$filename ;
								$targetPath = $dirScholarships.DS.$filename;
								if(file_exists($sourcePath)){
									//mkdir($targetDir, 0775, true);
									if(copy($sourcePath, $targetPath)) {
										$document = $this->ScholarshipDocuments->newEmptyEntity(); // adjust for your model association
										$document->scholarship_id = $scholarshipId; // If applicable
										$document->original_file_name = $savedFile['original_file_name'];
										$document->file_name = $savedFile['file_name'];
										$document->file_type = $savedFile['file_type'];
										$document->file_title = $savedFile['file_title'];
										$document->file_size = $savedFile['file_size'];
									
										$this->ScholarshipDocuments->save($document);
										unlink($sourcePath); // Delete original
									}
									
								}
							}					
						}									
						$session->write('Scholarship.unique_id', $scholarship->unique_id);
						// Send Email Notification to Member and Admin
						try {
							
							//$this->getMailer('User')->send('scholarship', [$scholarship, $savedFiles, $scholarshipData['scholarship_educations'], $scholarshipData['scholarship_recommendations']]); 
							//$this->getMailer('User')->send('scholarshiptoadmin', [$scholarship, $savedFiles, $scholarshipData['scholarship_educations'], $scholarshipData['scholarship_recommendations']]);           
							
						} catch (\Exception $e) {
							//$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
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


    /* public function edit($id = null)
    {
        $this->set("pageTitle","Edit Scholarship");
        $this->set('menu', 'admin');
        $this->set('submenu', 'scholarships');

        $Scholarships = $this->fetchTable('Scholarships');
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $scholarship = $Scholarships->find()
            ->where(['Scholarships.id' => (int)$id])
            ->contain(['ScholarshipDocuments'])
            ->firstOrFail();

        $isApproved = ((int)($scholarship->status ?? 0) === 1);
        $canEdit = ((int)($scholarship->status ?? 0) === 2); // Under Review

        // Predefined document categories for identification
        $docCategories = [
            'पासपोर्ट साइज फोटो',
            'आधार कार्ड की कॉपी',
            'मार्कशीट्स (10वीं/12वीं/UG/PG)',
            'आय प्रमाण पत्र',
            'जाति प्रमाण पत्र (यदि लागू हो)',
            'बैंक पासबुक की कॉपी',
            'निवास प्रमाण पत्र',
            'स्कूल/कॉलेज बोनाफाइड सर्टिफिकेट',
            'आपका हस्ताक्षर',
            'पिता / माता का हस्ताक्षर',
            'स्कूल / कॉलेज प्राचार्य का हस्ताक्षर',
            'सिफारिशकर्ता 1 का हस्ताक्षर',
            'सिफारिशकर्ता 2 का हस्ताक्षर',
            'कोई अन्य प्रासंगिक दस्तावेज़'
        ];

        if ($this->request->is(['patch','post','put'])) {
            if (!$canEdit) {
                $this->Message('Only Under Review scholarships can be edited.', 0);
                return $this->redirect(['action' => 'index']);
            }

            $data = $this->request->getData();
            if (empty($data['unique_id'])) {
                $data['unique_id'] = $scholarship->unique_id;
            }

            // Normalize date_of_birth to Y-m-d if provided as string
            if (!empty($data['date_of_birth']) && is_string($data['date_of_birth'])) {
                $dt = \DateTime::createFromFormat('Y-m-d', $data['date_of_birth']) ?: \DateTime::createFromFormat('d-m-Y', $data['date_of_birth']);
                if ($dt) { $data['date_of_birth'] = $dt->format('Y-m-d'); }
            }

            $scholarship = $Scholarships->patchEntity($scholarship, $data);

            $uploadDir = WWW_ROOT . 'uploads' . DS . 'scholarships' . DS;
            if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0755, true); }

            $newDocs = (array)($this->request->getData('new_documents') ?? []);
            $toSaveDocs = [];
            foreach ($newDocs as $file) {
                if (!$file || $file->getError()) { continue; }
                // Enforce 2 MB per-file size limit
                $size = (int)($file->getSize() ?? 0);
                if ($size > (2 * 1024 * 1024)) {
                    $this->Message('File "' . h($file->getClientFilename()) . '" exceeds the 2 MB limit and was skipped.', 0);
                    continue;
                }
                $originalName = $file->getClientFilename();
                $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                $timestamp = (string)round(microtime(true) * 1000000);
                $newName = $timestamp . '_' . uniqid() . '_' . $safeName;
                $targetPath = $uploadDir . $newName;
                try {
                    $file->moveTo($targetPath);
                    $doc = $ScholarshipDocuments->newEmptyEntity();
                    $doc->scholarship_id = (int)$scholarship->id;
                    $doc->original_file_name = $originalName;
                    $doc->file_name = $newName;
                    $doc->file_type = $file->getClientMediaType();
                    $doc->file_title = pathinfo($originalName, PATHINFO_FILENAME);
                    $doc->file_size = (string)$file->getSize();
                    $toSaveDocs[] = $doc;
                } catch (\Throwable $e) {
                    $this->Message('File upload failed: ' . $e->getMessage(), 0);
                }
            }

            if ($Scholarships->save($scholarship)) {
                foreach ($toSaveDocs as $doc) { $ScholarshipDocuments->save($doc); }
                $this->Message('Scholarship has been saved.', 1);
                return $this->redirect(['action' => 'index']);
            }
            $this->Message('Scholarship could not be saved. Please try again.', 0);
        }

        $statusOptions = [1 => 'Approved', 2 => 'Under Review', 3 => 'Rejected', 4 => 'Pending'];
        $this->set(compact('scholarship', 'statusOptions', 'isApproved', 'canEdit', 'docCategories'));
    } */

    public function delete($id = null)
    {
        $this->request->allowMethod(['post','delete']);
        $Scholarships = $this->fetchTable('Scholarships');
        $sch = $Scholarships->get((int)$id);
        if ((int)($sch->status ?? 0) === 1) {
            $this->Message('Approved scholarship cannot be deleted.', 0);
            return $this->redirect(['action' => 'index']);
        }
        $sch->is_deleted = 1;
        if ($Scholarships->save($sch)) {
            $this->Message('Scholarship deleted successfully.', 1);
        } else {
            $this->Message('Scholarship could not be deleted. Please try again.', 0);
        }
        return $this->redirect(['action' => 'index']);
    }

    public function deleteDocument($scholarshipId, $docId)
    {
        $this->request->allowMethod(['post','delete']);
        $Scholarships = $this->fetchTable('Scholarships');
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $sch = $Scholarships->get((int)$scholarshipId);
        $canEdit = ((int)($sch->status ?? 0) === 2);
        if (!$canEdit) {
            $this->Message('Documents can be changed only when status is Under Review.', 0);
            return $this->redirect(['action' => 'edit', $scholarshipId]);
        }

        $doc = $ScholarshipDocuments->find()
            ->where(['id' => (int)$docId, 'scholarship_id' => (int)$scholarshipId])
            ->firstOrFail();

        $filePath = WWW_ROOT . 'uploads' . DS . 'scholarships' . DS . $doc->file_name;
        if ($ScholarshipDocuments->delete($doc)) {
            if (is_file($filePath)) { @unlink($filePath); }
            $this->Message('Document deleted.', 1);
        } else {
            $this->Message('Document could not be deleted.', 0);
        }
        return $this->redirect(['action' => 'edit', $scholarshipId]);
    }

    public function updateDocument($scholarshipId, $docId)
    {
        $this->request->allowMethod(['post','put']);
        $Scholarships = $this->fetchTable('Scholarships');
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');

        $sch = $Scholarships->get((int)$scholarshipId);
        $canEdit = ((int)($sch->status ?? 0) === 2);
        if (!$canEdit) {
            $this->Message('Documents can be edited only when status is Under Review.', 0);
            return $this->redirect(['action' => 'edit', $scholarshipId]);
        }

        $doc = $ScholarshipDocuments->find()
            ->where(['id' => (int)$docId, 'scholarship_id' => (int)$scholarshipId])
            ->firstOrFail();

        $newTitle = trim((string)($this->request->getData('file_title') ?? ''));
        if ($newTitle === '') {
            $this->Message('Document title cannot be empty.', 0);
            return $this->redirect(['action' => 'edit', $scholarshipId]);
        }

        $doc->file_title = $newTitle;
        if ($ScholarshipDocuments->save($doc)) {
            $this->Message('Document updated successfully.', 1);
        } else {
            $this->Message('Failed to update document.', 0);
        }
        return $this->redirect(['action' => 'edit', $scholarshipId]);
    }

    public function viewDocument($id)
    {
        $ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');
        try {
            $doc = $ScholarshipDocuments->get((int)$id);
        } catch (RecordNotFoundException $e) {
            $this->Message('Document not found.', 0);
            $fallback = ['prefix' => 'Admin', 'controller' => 'Scholarships', 'action' => 'index'];
            $ref = $this->referer($fallback, true);
            return $this->redirect($ref ?: $fallback);
        }

        $filePath = WWW_ROOT . 'uploads' . DS . 'scholarships' . DS . ($doc->file_name ?? '');
        if (!$doc || !is_file($filePath)) {
            $this->Message('File not found on server.', 0);
            $fallback = ['prefix' => 'Admin', 'controller' => 'Scholarships', 'action' => 'index'];
            $ref = $this->referer($fallback, true);
            return $this->redirect($ref ?: $fallback);
        }

        $forceDownload = (bool)$this->request->getQuery('download');
        $response = $this->response->withFile(
            $filePath,
            [
                'download' => $forceDownload,
                'name' => $doc->original_file_name ?: $doc->file_name,
            ]
        );

        $mime = (string)($doc->file_type ?? '');
        if ($mime === '') {
            // Best-effort detection
            $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $map = [
                'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif',
                'pdf' => 'application/pdf', 'webp' => 'image/webp'
            ];
            $mime = $map[$ext] ?? 'application/octet-stream';
        }
        return $response->withHeader('Content-Type', $mime);
    }
}

?>
