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
namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;
use Cake\I18n\Time;
use Cake\Mailer\MailerAwareTrait;
use Cake\Event\EventInterface;

use App\Model\Table\ScholarshipDocumentsTable;
use App\Model\Table\ScholarshipEducationsTable;
use App\Model\Table\ScholarshipRecommendationsTable;
use App\Service\MinioService;

class ScholarshipsController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    //protected \App\Model\Table\ScholarshipDocuments $ScholarshipDocuments;
	protected ScholarshipDocumentsTable $ScholarshipDocuments;
	protected ScholarshipEducationsTable $ScholarshipEducations;
	protected ScholarshipRecommendationsTable $ScholarshipRecommendations;
	
	public function initialize(): void
    {
        parent::initialize();
		// Users is automatically available in UsersController
		$this->ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');
		$this->ScholarshipEducations = $this->fetchTable('ScholarshipEducations');
		$this->ScholarshipRecommendations = $this->fetchTable('ScholarshipRecommendations');
        
    }
	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['index','apply','documents','clearParichayPatra','emptyTempDir','thankyou','download','readableFileSize','uploadfileminio']);
	}
    
	public function index(){		
        //$this->request->getSession()->write('Auth.user.name', 'Pankaj');
		$this->set('pageTitle', 'Scholarship');
		$this->set('menu', 'scholarship');
        return $this->render();

    }

	public function apply(){	
		$session = $this->request->getSession();	
		$this->set("pageTitle","Scholarship Application");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'scholarship-apply');
		
		//$this->loadModel('Scholarships'); // load the model
		$scholarship = $this->Scholarships->newEmptyEntity();

		if($this->request->is('post')){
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
							
							$this->getMailer('User')->send('scholarship', [$scholarship, $savedFiles, $scholarshipData['scholarship_educations'], $scholarshipData['scholarship_recommendations']]); 
							$this->getMailer('User')->send('scholarshiptoadmin', [$scholarship, $savedFiles, $scholarshipData['scholarship_educations'], $scholarshipData['scholarship_recommendations']]);           
							
						} catch (\Exception $e) {
							//$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
						}
						$msg ='स्कॉलरशिप आवेदन फॉर्म सफलतापूर्वक सहेजा गया है ।';
						$this->Message($msg);
						//$session->delete('UserScholarshipData');
						return $this->redirect(['action' => 'thankyou']);
					}
					$this->Message('स्कॉलरशिप आवेदन फॉर्म सहेजा नहीं जा सका। कृपया पुनः प्रयास करें ।',0);
				}	
				$this->Message('स्कॉलरशिप आवेदन फॉर्म विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें । ',0);
			}	
			$this->Message('स्कॉलरशिप आवेदन फॉर्म विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।',0);	
		}
		$this->set(compact('scholarship'));		
	}

	public function documents(){	
		$session = $this->request->getSession();	
		$this->set("pageTitle","Scholarship Application");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'scholarship-apply');
		
		//$this->loadModel('ScholarshipDocuments'); // load the model
		$scholarship = $this->Scholarships->newEmptyEntity();

		if($this->request->is('post')){
			//echo Time::now(); exit;
			//$documents = $this->request->getData();			
			$uploadedFiles = $this->request->getData('documents');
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

			$scholarshipData = $session->read('UserScholarshipData');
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
				$scholarship = $this->Scholarships->patchEntity($scholarship, $scholarshipData, []);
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
						
						$this->getMailer('User')->send('scholarship', [$scholarship, $savedFiles]); 
						$this->getMailer('User')->send('scholarshiptoadmin', [$scholarship, $savedFiles]);           
						
					} catch (\Exception $e) {
						//$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
					}

					$this->Flash->success(__('<div class="alert alert-success" role="alert">स्कॉलरशिप आवेदन फॉर्म सफलतापूर्वक सहेजा गया है।.</div>'));
					$session->delete('UserScholarshipData');
					return $this->redirect(['action' => 'thankyou']);
				}
				$this->Flash->error(__('<div class="alert alert-danger" role="alert">स्कॉलरशिप आवेदन फॉर्म सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।</div>'));
				//$session = $this->request->getSession();
            	//$session->write('UserRegistrationData', $data);
				//$this->Flash->success(__('Parichay Details has been saved.'));
				//return $this->redirect(['action' => 'familyMembers']);
				//return $this->redirect(['action' => 'thankyou']);
			}			
			$this->Flash->error(__('<div class="alert alert-danger" role="alert">स्कॉलरशिप आवेदन फॉर्म विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।</div>'));
		}

		$this->set(compact('scholarship'));	
		
	}

	

	public function clearParichayPatra(){	
		//echo 'in submitParichayPatra'; exit;	
		$this->set("pageTitle","Submit Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
        $session->delete('UserRegistrationData');
		$session->delete('FamilyMembersData');
		$this->Flash->success(__('<div class="alert alert-success" role="alert">परिचय पत्र सफलतापूर्वक साफ़ (हटाया) कर दिया गया है।</div>'));
		return $this->redirect(['action' => 'registerMember']);			
	}

	public function emptyTempDir(){	
		//echo 'in submitParichayPatra'; exit;		
		$dirTemp = WWW_ROOT.'uploads'.DS.'temp';
		if (is_dir($dirTemp)) {
			$files = glob($dirTemp . '/*'); // Get all files in the directory
			foreach ($files as $file) {
				if (is_file($file)) {
					unlink($file); // Delete file
				} 
			}
			echo "Directory cleaned successfully.";
		} else {
			echo "Directory does not exist.";
		}
		exit;
		
	}

	public function thankyou(){
		$this->set("pageTitle","Thank You");
		$this->set('menu', 'thankyou');
	}

	public function download($uniqueID=null){
		
		//Configure::write('debug', 2);
		$this->autoRender = false;
		//echo 'downloadparichaypatra'; exit; 
		$this->set("pageTitle","Download Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
        $userData = $session->read('Scholarship');
		if(isset($uniqueID) && $uniqueID !=null){
			$uniqueID = $uniqueID;
		}elseif(isset($userData['unique_id']) && $userData['unique_id'] !=''){
			$uniqueID = $userData['unique_id'];
		}
		/* if(isset($userData['unique_id']) && $userData['unique_id'] !=''){
			$uniqueID = $userData['unique_id'];
		}*/		
		$scholarship = $this->Scholarships->find()->where(['Scholarships.unique_id' => $uniqueID])->contain(['ScholarshipDocuments', 'ScholarshipEducations', 'ScholarshipRecommendations'])->first(); 
		//print_r($scholarship); exit;		
		// Include mpdf vendor for pdf generation
		require_once(ROOT.DS.'vendor'.DS.'mpdf'.DS.'mpdf'.DS.'src'.DS.'Mpdf.php');
		
		//$img_url =  Router::url($img,true); //echo $img_url; exit;
		$logo = WWW_ROOT.'/img/logo-main.png';
		$summary='<h2 style="font-family:notodev;" align="center">स्कॉलरशिप आवेदन फॉर्म - <strong>'.$scholarship->unique_id.' </strong></h2><br>';
		//$dobUser = $scholarship->date_of_birth->format('l, d F Y');
		//echo $scholarship->date_of_birth; exit;
		$dobUser = !empty($scholarship->date_of_birth) ? $scholarship->date_of_birth->format('l, d F Y') : '';
		
		//echo $dobUser; exit;
		$summary .= '<table style=" width: 100%; margin-bottom: 20px; padding: 8px; background: #EEEEEE; border-left: 4px solid rgb(2, 39, 54); ">';
		$summary .= '<tr><td colspan="2" style="margin-top:20px;"><h3>आवेदक की व्यक्तिगत जानकारी(Personal Details)</h3></td></tr>';
		$summary .= '<tr> 
		 	<td><b>पूरा नाम (Full Name)</b> - '.trim($scholarship->student_name).' </td>
			<td><b>पिता / माता का नाम</b> - '.trim($scholarship->parents_name).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>आप कौन हैं</b> - '.trim($scholarship->gender).' </td>
			<td><b>रक्त समूह</b> - '.trim($scholarship->blood_group).'</td> 
			</tr>';

		$summary .= '<tr> 
		 	<td><b>आयु</b> - '.trim($scholarship->age).' </td>
			<td><b>जन्म तिथि</b> - '.trim($dobUser).'</td> 
			</tr>';
			
		$summary .= '<tr> 		 	
			<td><b>गोत्र</b> - '.trim($scholarship->gotra).', <b>उपजाती </b> - '.trim($scholarship->upjati).' </td> 
			<td><b>राजस्थान  का  मूल गाव</b> - '.trim($scholarship->marwad_gaon).' </td>
			</tr>';
		$summary .= '<tr><td colspan="2"><h3>संपर्क विवरण (Contact Details)</h3></td></tr>';
		$summary .= '<tr> 
		 	<td colspan="2"><b>पूरा पता (Full Address):</b> - '.trim($scholarship->student_address).' </td>
			
			</tr>';
		$summary .= '<tr> 
		 	<td><b>ई-मेल</b> - '.trim($scholarship->email).'</td> 
			<td><b>मोबाईल नंबर</b> - '.trim($scholarship->mobile).' </td> 
			</tr>';

		//$summary .= '<tr><td colspan="2"><h3>शैक्षणिक विवरण (Educational Details)</h3></td></tr>';
		/*$summary .= '<tr> 
		 	<td><b>वर्तमान शिक्षा स्तर</b> - '.trim($scholarship->present_school_standard).' </td>
			<td><b>पिछली परीक्षा का नाम </b> - '.trim($scholarship->last_exam_details).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>पिछली परीक्षा में प्राप्त अंक</b> - '.trim($scholarship->last_exam_marks_percentage).' </td>
			<td><b>बोर्ड / विश्वविद्यालय का नाम</b> - '.trim($scholarship->preset_board_university_name).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>स्कूल/कॉलेज का नाम</b> - '.trim($scholarship->present_school_college_name).' </td>
			<td><b>स्कूल/कॉलेज का पता</b> - '.trim($scholarship->preset_school_college_address).'</td> 
			</tr>'; */

		$summary .= '<tr><td colspan="2"><h3>परिवारिक विवरण (Family Details)</h3></td></tr>';
		$summary .= '<tr> 
		 	<td><b>पिता / माता का पेशा </b> - '.trim($scholarship->income_source).' </td>
			<td><b>वार्षिक पारिवारिक आय</b> - '.trim($scholarship->annual_income).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>परिवार के अन्य व्यक्तीयो कि आय</b> - '.trim($scholarship->other_family_members_income).' </td>
			<td>&nbsp;</td> 
			</tr>';

		$summary .= '<tr><td colspan="2"><h3>बैंक विवरण (Bank Details)</h3></td></tr>';
		$summary .= '<tr> 
		 	<td><b>खाता धारक का नाम</b> - '.trim($scholarship->bank_account_name).' </td>
			<td><b>बैंक का नाम</b> - '.trim($scholarship->bank_name).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>खाता संख्या</b> - '.trim($scholarship->bank_account_number).' </td>
			<td><b>IFSC कोड</b> - '.trim($scholarship->bank_ifsc_code).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>शाखा का नाम, पता</b> - '.trim($scholarship->bank_branch_address).' </td>
			<td>&nbsp;</td> 
			</tr>';

		/* $summary .= '<tr><td colspan="2"><h3>सिफारिशकर्ता विवरण (Recommended By Details)</h3></td></tr>';
		$summary .= '<tr> 
		 	<td><b>सिफारिशकर्ता 1 का नाम</b> - '.trim($scholarship->recommend_1_name).' </td>
			<td><b>सिफारिशकर्ता 1 का पता</b> - '.trim($scholarship->recommend_1_address).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>सिफारिशकर्ता 2 का नाम</b> - '.trim($scholarship->recommend_2_name).' </td>
			<td><b>सिफारिशकर्ता 2 का पता</b> - '.trim($scholarship->recommend_2_address).'</td> 
			</tr>';	*/

		$summary .= '<tr> 
		 	<td>&nbsp;</td> 
			<td>&nbsp;</td> 
			</tr>';
		$summary .= '</table>';

		$summary .='<h4 align="center">शैक्षणिक विवरण (Educational Details)</h4><br>';
		if(isset($scholarship->scholarship_educations) && !empty($scholarship->scholarship_educations)){
			$summary .= '<table class="TFamilytable" style="">';
			$summary .= '<thead><tr> 
						<th width="5%">क्र.सं.</th> 
		 				<th width="15%">शिक्षा स्तर</th>
						<th width="20%">परीक्षा का नाम</th> 						
						<th width="15%">परीक्षा में प्राप्त अंक</th>
						<th width="15%">बोर्ड / विश्वविद्यालय का नाम</th>
						<th width="15%">स्कूल/कॉलेज का नाम</th>
						<th width="15%">स्कूल/कॉलेज का पता</th> 
						</tr></thead>'; 
			$summary .= '<tbody>';
			$i=1;
			foreach($scholarship->scholarship_educations as $education){
				$summary .= '<tr>';	
				$summary .= '<td>'.$i.'</td>';			
				$summary .= '<td>'.trim($education->school_standard).' 
				</td>';
				$summary .= '<td>'.trim($education->exam_details).' 
				</td>';
				$summary .= '<td>'.trim($education->marks_percentage).' 
				</td>';
				$summary .= '<td>'.trim($education->board_university_name).' 
				</td>';
				$summary .= '<td>'.trim($education->school_college_name).' 
				</td>';
				$summary .= '<td>'.trim($education->school_college_address).' 
				</td>';
				

				$summary .= '</tr>';
				$i++;
			}
			$summary .= '</tbody>';
			$summary .= '</table>';
		}

		$summary .='<h4 align="center">सिफारिशकर्ता विवरण</h4><br>';
		if(isset($scholarship->scholarship_recommendations) && !empty($scholarship->scholarship_recommendations)){
			$summary .= '<table class="TFamilytable" style="">';
			$summary .= '<thead><tr> 
						<th width="10%">क्र.सं.</th> 
		 				<th width="60%">सिफारिशकर्ता का नाम</th>
						<th width="15%">सिफारिशकर्ता का मोबाईल नंबर</th> 						
						<th width="15%">सिफारिशकर्ता का ई-मेल</th> 
						<th width="15%">सिफारिशकर्ता का पता	</th> 
						</tr></thead>'; 
			$summary .= '<tbody>';
			$i=1;
			foreach($scholarship->scholarship_recommendations as $recommendations){
				$summary .= '<tr>';	
				$summary .= '<td>'.$i.'</td>';			
				$summary .= '<td>'.trim($recommendations->name).' 
				</td>';
				$summary .= '<td>'.trim($recommendations->mobile_number).' 
				</td>';
				$summary .= '<td>'.trim($recommendations->email).' 
				</td>';
				$summary .= '<td>'.trim($recommendations->address).' 
				</td>';
				

				$summary .= '</tr>';
				$i++;
			}
			$summary .= '</tbody>';
			$summary .= '</table>';
		}

		$summary .='<h4 align="center">दस्तावेज़ों की सूची (List of Uploaded or Attached Documents)</h4><br>';
		if(isset($scholarship->scholarship_documents) && !empty($scholarship->scholarship_documents)){
			$summary .= '<table class="TFamilytable" style="">';
			$summary .= '<thead><tr> 
						<th width="10%">क्र.सं.</th> 
						<th width="60%">मूल फ़ाइल</th>
		 				<th width="30%">मूल फ़ाइल नाम</th>
						
						</tr></thead>'; 
			$summary .= '<tbody>';
			$i=1;
			foreach($scholarship->scholarship_documents as $documents){
				$attachedFile = Configure::read('SITEURL').'uploads/scholarships/'.trim($documents->file_name);
				$attachedFilePath = WWW_ROOT.'uploads/scholarships/'.trim($documents->file_name);
				$summary .= '<tr>';	
				$summary .= '<td>'.$i.'</td>';	
				$summary .= '<td><img src="'.$attachedFilePath.'" height="100px" width=""></td>';		
				$summary .= '<td><a href="'.$attachedFile.'" target="_blank">'.trim($documents->original_file_name).' </a> 
				</td>'; 
				$summary .= '</tr>';
				$i++;
			}
			$summary .= '</tbody>';
			$summary .= '</table>';
		}

		$summary .=' <p> आपका स्कॉलरशिप आवेदन फॉर्म सफलतापूर्वक प्राप्त हो गया है। आपका सदस्य पहचान क्रमांक <strong>'.$scholarship->unique_id.' </strong> है। कृपया इसे संभालकर रखें। हमारी टीम आपके द्वारा भेजी गई जानकारी की समीक्षा करेगी और शीघ्र ही आपसे संपर्क करेगी।.<br> यदि आपके कोई प्रश्न हों, तो कृपया हमसे संपर्क करने में संकोच न करें । </p> <p>स्कॉलरशिप आवेदन फॉर्म की जानकारी में सुधार के लिए <strong>एडमिन से संपर्क करें</strong>।<br> संपर्क नंबर: <strong>'.Configure::read('ADMIN_CONTACT').'</strong> <br> संपर्क ई-मेल : <strong>'.Configure::read('SERVER_ADMIN').'</strong> </p> ';
		
		$html = '';
		$string = trim(file_get_contents(WWW_ROOT.'pdftemplates/parichay-patra.html'));
		//echo $string; exit;
		$needles = array('{logo}','{summary}');
		$replacements = array($logo,$summary);
		$html = str_replace($needles, $replacements, $string);
		
		$pdfFilename = 'Scholarship-'.strtolower(str_replace(' ', '-', trim($scholarship->student_name))).'-'.$uniqueID.'.pdf';
		//$mpdf = new \Mpdf\Mpdf();
		//$mpdf = new \Mpdf\Mpdf(['c','A4','','' ,'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 5, 'margin_bottom' => 20, 'margin_header' => 5, 'margin_footer' => 10]);
		$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
		$fontDirs = $defaultConfig['fontDir'];

		$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
		$fontData = $defaultFontConfig['fontdata'];
		
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'utf-8', 
			'format' => 'A4',
			'margin_left' => 10,
			'margin_right' => 10,
			'margin_top' => 5,
			'margin_bottom' => 20,
			'margin_header' => 5,
			'margin_footer' => 10,
			'tempDir' => TMP . 'mpdf',  // Use CakePHP's writable tmp folder
			'fontDir' => array_merge($fontDirs, [WWW_ROOT.'font/Noto_Sans_Devanagari/static/']),
			'fontdata' => $fontData + [
				'notodev' => [
					'R' => 'NotoSansDevanagari-Regular.ttf',
					'B' => 'NotoSansDevanagari-Bold.ttf',
					// You can add 'B', 'I', 'BI' if needed
				]
			],
			'default_font' => 'notodev' // Use it as the default font
		]);
		$mpdf->SetProtection(array('print'));
		$mpdf->SetTitle($scholarship->student_name);
		$mpdf->SetAuthor($scholarship->student_name);
		$mpdf->SetWatermarkText("पालीवाल सेवा मंडल");
		$mpdf->showWatermarkText = true;
		//$mpdf->watermark_font = 'DejaVuSansCondensed';
		$mpdf->watermark_font = 'notodev';
		$mpdf->watermarkTextAlpha = 0.05;
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
		$mpdf->autoLangToFont = true;
		$mpdf->WriteHTML($html);
		
		$mpdf->Output($pdfFilename,'D');
			
		
	}

	
	
	public function readableFileSize($bytes, $precision = 2) {
		$bytes = (float) $bytes; // Cast here once
		$units = ['B', 'KB', 'MB', 'GB', 'TB'];

		$bytes = max($bytes, 0);
		$pow = $bytes > 0 ? floor(log($bytes, 1024)) : 0;
		$pow = min($pow, count($units) - 1);

		return round($bytes / (1024 ** $pow), $precision) . ' ' . $units[$pow];
	}


	/* Minio Function START */
	public function uploadfileminio(){
		if ($this->request->is('post')) {
			$file = $this->request->getData('photo');

			if (!$file || $file->getError() !== UPLOAD_ERR_OK) {
				$this->Flash->error('Invalid file upload');
				return;
			}

			$minio = new MinioService();

			$photoUrl = $minio->upload(
				'paliwal',     // bucket key
				$file,
				//'scholarships'      // folder inside bucket
				//'news'      // folder inside bucket
				'uploads'      // folder inside bucket
			);
			echo $photoUrl; exit;
			// Save $photoUrl in database
			$this->Flash->success('Photo uploaded successfully');
		}
	}

	public function miniodeletefile(){
     	$minio = new MinioService();
		// path exactly as stored in DB AFTER bucket name
		//$result = $minio->delete('paliwal', 'uploads/696a08057e864_logo-2.jpeg');
		$path = 'uploads/696b44c5cef9c_election-result-2.jpg';		
		if ($minio->exists('paliwal', $path)) {
			$result = $minio->delete('paliwal', $path);
			var_dump($result); //exit;
			if($result){
				echo "File existed and deleted successfully.";
			}else{
				echo "File could not been deleted successfully.";
			}
			
		}else{
			echo "File not found in Storage MinIO .";
		}

        exit;
	}

	public function miniodeletefolder(){
     	$minio = new MinioService();
		// path exactly as stored in DB AFTER bucket name		
		$result = $minio->deleteFolderIfExists('paliwal', 'uploads');
		pr($result);
		exit;
	}

	/* Minio Function END */
    
}    




    
?>