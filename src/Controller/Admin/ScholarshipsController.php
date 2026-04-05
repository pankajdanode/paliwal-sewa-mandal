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

use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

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
        $scholarships = $this->fetchTable('Scholarships');

        $query = $scholarships->find()
            ->where(['Scholarships.is_deleted' => 0]);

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
            'order' => ['created' => 'DESC'], // default order here
            'sortableFields' => [
                'Scholarships.id','Scholarships.unique_id','Scholarships.student_name','Scholarships.email','Scholarships.mobile','Scholarships.status','Scholarships.created'
            ]
        ]);

        $statusMap = [1 => 'Approved', 2 => 'Under Review', 3 => 'Rejected', 4 => 'Pending'];
        $this->set(compact('scholarships','search','statusMap'));
    }

    public function view($id=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Details");
		$this->set('menu', 'members');
		$this->set('submenu', '');		
		$scholarship = $this->Scholarships->find()->where(['Scholarships.id' => $id])->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])->first();
		// IMPORTANT for modal		
		$this->set(compact('scholarship'));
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

    public function export(string $format = 'csv'){    

        $scholarshipsTable = $this->fetchTable('Scholarships');
        $scholarship = $scholarshipsTable->find()
            ->where(['Scholarships.is_deleted' => 0])
            ->order(['Scholarships.created' => 'DESC'])
            ->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])
            ->enableHydration(false)
            ->enableBufferedResults(false);
        //print_r($scholarship); exit;

        $headers = ['unique_id','student_name','parents_name','email','mobile','student_address','gender','date_of_birth','age','blood_group','gotra','upjati','marwad_gaon','income_source','annual_income','other_family_members_income','bank_account_name','bank_account_number','bank_ifsc_code','bank_branch_address','Educational Details', 'List of Required Documents', 'Recommended By Details'];

        if (strtolower($format) === 'xlsx') {
            if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
                $this->Message('XLSX export requires phpoffice/phpspreadsheet. Falling back to CSV.', 1);
                $format = 'csv';
            }
        }  
        
        // XLSX path
        if (strtolower($format) === 'xlsx') {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $col = 1; $row = 1;
            $sheet->getStyle('A:Z')->getAlignment()->setWrapText(true);
            foreach (range('A', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            $sheet->getStyle('A1:Z1')->getFont()->setBold(true);
            $sheet->freezePane('A2');

            foreach ($headers as $h) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, $h);
                $col++;
            }

            $sheet->getColumnDimension('U')->setWidth(60);   // your education column
            $sheet->getColumnDimension('V')->setWidth(60);   // your documents column
            $sheet->getColumnDimension('W')->setWidth(60);   // your recomendations column  
            $sheet->getStyle('U')->getAlignment()->setWrapText(true);    
            $sheet->getStyle('V')->getAlignment()->setWrapText(true);
            $sheet->getStyle('W')->getAlignment()->setWrapText(true);      

            foreach ($scholarship as $c) {
                $row++; $col = 1;
                //print_r($c); exit;    
                //$richText = new RichText(); 
                //$richText = new \PhpOffice\PhpSpreadsheet\RichText\RichText();       
                //$richText->createTextRun();    
                $educations ='';
                $documents ='';   
                $recommendations ='';    

                if (!empty($c['scholarship_educations'])) {

                    $i = 1;
                    $lines = [];

                    foreach ($c['scholarship_educations'] as $se) {

                        $lines[] =
                            $i . ") " .
                            ($se['education_level'] ?? '').', '.
                            ($se['course_name'] ?? '').', '.
                            ($se['study_mode'] ?? '').', '.
                            ($se['pasing_year'] ?? '').', '.
                            ($se['semester'] ?? '').', '.
                            ($se['marks_percentage'] ?? '').'%, '.
                            ($se['board_university_name'] ?? '').', '.
                            ($se['school_college_name'] ?? '').', '.
                            ($se['school_college_address'] ?? '');

                        $i++;
                    }

                    $educations = implode("\n", $lines);   // ✅ pure multiline text
                }


                if(isset($c['scholarship_documents']) && !empty($c['scholarship_documents'])){
                    $j=1;
                    $linesd = [];
                    foreach($c['scholarship_documents'] as $sd){
                        $linesd[] =
                            $j . ") " .
                            ($sd['public_url'] ?? '');                            ;

                        $j++;

                    }
                    $documents = implode("\n", $linesd);

                }

                

                if(isset($c['scholarship_recommendations']) && !empty($c['scholarship_recommendations'])){
                    $k=1;
                    $liner = [];
                    foreach($c['scholarship_recommendations'] as $sr){

                        $recommendations .='';
                        $liner[] =
                            $k . ") " .
                            ($sr['name'] ?? '').', '.
                            ($sr['mobile_number'] ?? '').', '.
                            ($sr['email'] ?? '').', '.
                            ($sr['address'] ?? '');

                        $k++;
                    }
                    $recommendations = implode("\n", $liner);

                } 

                foreach ([
                    (string)($c['unique_id'] ?? ''),
                    (string)($c['student_name'] ?? ''),
                    (string)($c['parents_name'] ?? ''),
                    (string)($c['email'] ?? ''),
                    (string)($c['mobile'] ?? ''),
                    (string)($c['student_address'] ?? ''),
                    (string)($c['gender'] ?? ''),
                    (string)($c['date_of_birth'] ?? ''),
                    (string)($c['age'] ?? ''),
                    (string)($c['blood_group'] ?? ''),
                    (string)($c['gotra'] ?? ''),
                    (string)($c['upjati'] ?? ''),
                    (string)($c['marwad_gaon'] ?? ''),
                    (string)($c['income_source'] ?? ''),
                    (string)($c['annual_income'] ?? ''),
                    (string)($c['other_family_members_income'] ?? ''),
                    (string)($c['bank_account_name'] ?? ''),
                    (string)($c['bank_account_number'] ?? ''),
                    (string)($c['bank_ifsc_code'] ?? ''),
                    (string)($c['bank_branch_address'] ?? ''),                    
                    $educations,
                    $documents,
                    $recommendations,                    
                    
                ] as $val) {
                    //$sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, (string)$val);
                    $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row;

                    $sheet->setCellValue($cell, $val);
                    $sheet->getRowDimension($row)->setRowHeight(-1);    
                    $siteURL = Configure::read('SITEURL');
                    
                    if ($col == 1 && !empty($c['unique_id'])) {

                        $downloadurl = $siteURL.'scholarships/download/'.$c['unique_id'];

                        $sheet->getCell($cell)
                            ->getHyperlink()
                            ->setUrl($downloadurl);

                        // Optional blue link style
                        $sheet->getStyle($cell)->applyFromArray([
                            'font' => [
                                'color' => ['rgb' => '0000FF'],
                                'underline' => true,
                            ],
                        ]);
                    }

                    $col++;
                }
            }

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $xlsxData = ob_get_clean();
            $filename = 'scholarships_' . date('Ymd_His') . '.xlsx';
            return $this->response
                ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->withDownload($filename)
                ->withStringBody($xlsxData);
        }

        /*
        if ($format === 'csv') {
            $out = fopen('php://temp', 'r+');
            fputcsv($out, $headers, ',', '"', '\\');
            foreach ($scholarship as $c) {
                //print_r($c); exit;                
                $educations ='';
                $documents ='';   
                $recommendations ='';             

                if(isset($c['scholarship_educations']) && !empty($c['scholarship_educations'])){
                    $i=1;
                    foreach($c['scholarship_educations'] as $se){
                        $educations .= $i;
                        $educations .= $se['education_level'].', '.$se['course_name'].', '.', '.$se['study_mode'].', '.', '.$se['pasing_year'].', '.', '.$se['semester'].', '.', '.$se['marks_percentage'].'% board_university_name, '.', '.$se['school_college_name'].', '.', '.$se['school_college_address'].'\n ';

                        $i++;

                    }

                }

                if(isset($c['scholarship_documents']) && !empty($c['scholarship_documents'])){
                    $j=1;
                    foreach($c['scholarship_documents'] as $sd){
                        $documents .=$j; 

                        $j++;

                    }

                }

                if(isset($c['scholarship_recommendations']) && !empty($c['scholarship_recommendations'])){
                    $k=1;
                    foreach($c['scholarship_recommendations'] as $sr){

                        $recommendations .='';

                        $k++;
                    }

                }

                fputcsv($out, [
                    $c['unique_id'] ?? '',
                    $c['student_name'] ?? '',
                    $c['parents_name'] ?? '',
                    $c['email'] ?? '',
                    $c['mobile'] ?? '',
                    $c['student_address'] ?? '',
                    $c['gender'] ?? '',
                    $c['date_of_birth'] ?? '',
                    $c['age'] ?? '',
                    $c['blood_group'] ?? '',
                    $c['gotra'] ?? '',
                    $c['upjati'] ?? '',
                    $c['marwad_gaon'] ?? '',
                    $c['income_source'] ?? '',
                    $c['annual_income'] ?? '',
                    $c['other_family_members_income'] ?? '',
                    $c['bank_account_name'] ?? '',
                    $c['bank_account_number'] ?? '',
                    $c['bank_ifsc_code'] ?? '',
                    $c['bank_branch_address'] ?? '',
                    $educations,
                    $documents,
                    $recommendations,
                    
                ], ',', '"', '\\');
            }
            rewind($out);
            $csv = stream_get_contents($out);
            fclose($out);
            $filename = 'scholarships_' . date('Ymd_His') . '.csv';
            return $this->response
                ->withType('csv')
                ->withDownload($filename)
                ->withStringBody($csv);
        }
        */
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
