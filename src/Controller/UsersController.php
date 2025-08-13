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
use Authentication\IdentityInterface;
use Cake\Event\EventInterface;
use Cake\Utility\Inflector;
/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 */
class UsersController extends AppController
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
    }

	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['register','login','logout','registerMember','familyMembers','addFamilyMember','editFamilyMember','addFamilyMemberPhoto','deleteFamilyMember','removeAllFamilyMember','submitParichayPatra','clearParichayPatra','emptydir','thankyou','downloadparichaypatra','checkemailparichay']);
	}

	public function register(){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Register");
		$this->set('menu', 'register');
		$this->set('submenu', 'register');
		
		//$this->loadModel('Users'); // load the model
		$user = $this->Users->newEmptyEntity();
		if($this->request->is('post')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				$user = $this->Users->patchEntity($user, $data, [
					'associated' => ['UserDetails']
				]);
				$user->type = 1;
				$user->is_admin = 1;
				$user->email_verified = 1;
				$user->is_active = 1;
				$user->is_deleted = 0;			

				if ($this->Users->save($user)) {
					//print_r($user); exit;
					$this->Flash->success(__('<div class="alert alert-success" role="alert">Account has been registered successfully.</div>'));
					return $this->redirect(['action' => 'login']);
				}
				$this->Flash->error(__('<div class="alert alert-danger" role="alert">Account could not been registered successfully. Please try again.</div>'));				
			}			
			$this->Flash->error(__('<div class="alert alert-danger" role="alert">Account could not been registered successfully. Please try again.</div>'));
		}

		$this->set(compact('user'));
	}

	public function login(){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Login");
		$this->set('menu', 'Login');
		$this->request->allowMethod(['get', 'post']);
		$result = $this->Authentication->getResult();
		$flag = true;
		$msg='';
		if($result->isValid()) {
			$user = $result->getData(); //print_r($user); exit;
			$userID = $user->id;
			//echo $user->is_admin; exit;
			// Redirect to dashboard or intended page
			//$redirect = $this->request->getQuery('redirect', ['controller' => 'Dashboard', 'action' => 'index']);
			//return $this->redirect($redirect);
			if($flag == true){	
				if($user->is_admin==1){
					return $this->redirect('/admin/users/dashboard/');
				}
				return $this->redirect('/users/dashboard/');				
			}
		}
		if ($this->request->is('post') && !$result->isValid()) {
			//$this->request->data['username']='';
			//$this->request->data['password']='';
			$this->Flash->error(__('<div class="alert alert-danger" role="alert">Invalid username or password. Please try again.</div>'));
		}

		
		
	}

	public function logout(){
		$result = $this->Authentication->getResult();
		if ($result->isValid()) {
			$this->Authentication->logout();
			return $this->redirect(['controller' => 'Users', 'action' => 'login']);
		}
	}

	public function dashboard(){
		// You can pass user data to the view
		$identity = $this->request->getAttribute('identity');
		$this->set('user', $identity);
	}

	public function profile(){		
		$session = $this->request->getSession();	
		$this->set("pageTitle","Profile");
		$this->set('menu', 'profile');
		$this->set('submenu', 'profile');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;
		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				$user = $this->Users->patchEntity($user, $data, [
					'associated' => ['UserDetails']
				]);						

				if ($this->Users->save($user)) {
					//print_r($user); exit;
					$this->Flash->success(__('<div class="alert alert-success" role="alert">Account details has been saved successfully.</div>'));
					return $this->redirect(['action' => 'profile']);
				}
				$this->Flash->error(__('<div class="alert alert-danger" role="alert">Account details could not been saved successfully. Please try again.</div>'));				
			}			
			$this->Flash->error(__('<div class="alert alert-danger" role="alert">Account details could not been saved successfully. Please try again.</div>'));
		}

		$this->set(compact('user'));
	}

	public function changeemail(){		
		$session = $this->request->getSession();	
		$this->set("pageTitle","Change Email");
		$this->set('menu', 'changeemail');
		$this->set('submenu', 'changeemail');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		$user = $this->Users->get($userID); 
		//print_r($user); exit;
		if ($this->request->is(['patch', 'post', 'put'])) {
			$flag=true;
			$msg='';
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {				
				$user = $this->Users->patchEntity($user, $data);
				if ($this->Users->save($user)) {					
					$msg = 'Email has been saved successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'changeemail']);
				}
				$msg = 'Email could not been saved successfully. Please try again.';
				$this->Message($msg,0);								
			}	
			$msg = 'Email could not been saved successfully. Please try again.';
			$this->Message($msg,1);	
		}

		$this->set(compact('user'));
	}

	public function changepassword(){		
		$session = $this->request->getSession();	
		$this->set("pageTitle","Change Password");
		$this->set('menu', 'changepassword');
		$this->set('submenu', 'changepassword');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		$user = $this->Users->get($userID); 
		//print_r($user); exit;
		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			$user = $this->Users->patchEntity($user, $data,['validate' => 'passwordChange']);
			if (!$user->getErrors()) {
				if ($this->Users->save($user)) {
					//print_r($user); exit;
					$msg = 'Password has been changed successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'profile']);
				}
			}else{
				//print_r($user->getErrors()); exit;
				$errorMsg = '';
				foreach ($user->getErrors() as $field => $validationErrors) {
					foreach ($validationErrors as $validationError) {
						$errorMsg .= h(Inflector::humanize($field) . ': ' . $validationError) . "<br>";
					}
				}
				$this->Message($errorMsg, 0);
			}
		}
		$this->set(compact('user'));
	}
    
	public function registerMember(){	
		$session = $this->request->getSession();	
		$this->set("pageTitle","Parichay Online Registration");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		
		//$this->loadModel('Users'); // load the model
		$user = $this->Users->newEmptyEntity();

		if($this->request->is('post')){
			//echo Time::now(); exit;
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				//print_r($data['members']); echo '<br>'; //exit;
				if (isset($data['members']) && !empty($data['members'])) {
					$member = [];
					foreach ($data['members'] as $val) {
						$decoded = json_decode($val, true);
						if (isset($decoded[0])) {
							$member[] = $decoded[0];
						} else {
							$member[] = $decoded; 
						}
					}
					$data['family_members'] = $member;
					unset($data['members']);
					//print_r($userData['family_members']); // flat array
					//exit;
				}
				
				if (!empty($data['user_detail']['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['user_detail']['dob']);
					if($dob){
						$data['user_detail']['dob'] = $dob->format('Y-m-d');
					}
				}
				//print_r($data); exit;
				$flag=true;
				$msg='';

				$user = $this->Users->patchEntity($user, $data, [
					'associated' => ['UserDetails', 'FamilyMembers']
				]);
				$user->type = 2;
				$user->is_admin = 0;
				$user->email_verified = 0;
				$user->is_active = 1;
				$user->is_deleted = 0;
				$user->password = $data['user_detail']['mobile'];
				//$user->created = Time::now();
				//$user->modified = Time::now();

				if ($this->Users->save($user)) {
					//print_r($user); exit;
					/* if (!empty($familyMembersData)) {
						//print_r($familyMembersData); exit;
						$dirTemp = WWW_ROOT.'uploads'.DS.'temp';
						$dirUsers = WWW_ROOT.'uploads'.DS.'users';
						if (!is_dir(dirname($dirUsers))) {
							mkdir(dirname($dirUsers), 0755, true);
						}
						foreach($familyMembersData as $member){
							$filename = $member['profile_picture'];
							$sourcePath = $dirTemp.DS.$filename ;
							$targetPath = $dirUsers.DS.$filename;
							if (file_exists($sourcePath)) {
								//mkdir($targetDir, 0775, true);
								if (copy($sourcePath, $targetPath)) {
									unlink($sourcePath); // Delete original
								} 
							}
						}					
					}*/
					//$session->delete('UserRegistrationData');
					//$session->delete('FamilyMembersData');					
					$session->write('User.unique_id', $user->unique_id);
					// Send Email Notification to Member and Admin
					try {
						
						$this->getMailer('User')->send('parichay', [$user]); 
						$this->getMailer('User')->send('parichaytoadmin', [$user]);           
						//$this->Flash->success(__('<div class="alert alert-success" role="alert">Email sent successfully!</div>'));
					} catch (\Exception $e) {
						//$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
					}

					$this->Flash->success(__('<div class="alert alert-success" role="alert">परिचय पत्र सफलतापूर्वक सहेजा गया है।.</div>'));
					return $this->redirect(['action' => 'thankyou']);
				}
				$this->Flash->error(__('<div class="alert alert-danger" role="alert">परिचय विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।</div>'));
				//$session = $this->request->getSession();
            	//$session->write('UserRegistrationData', $data);
				//$this->Flash->success(__('Parichay Details has been saved.'));
				//return $this->redirect(['action' => 'familyMembers']);
				//return $this->redirect(['action' => 'thankyou']);
			}			
			$this->Flash->error(__('<div class="alert alert-danger" role="alert">परिचय विवरण सहेजा नहीं जा सका। कृपया पुनः प्रयास करें।</div>'));
		}

		$this->set(compact('user'));	
		
	}

	public function familyMembers(){		
		$this->set("pageTitle","Family Members Parichay Online Registration");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');

		$session = $this->request->getSession();
        $userData = $session->read('UserRegistrationData');
		$familyMembersData = $session->read('FamilyMembersData');
        $this->set(compact('userData'));
		
		//$this->loadModel('Users'); // load the model
		$user = $this->Users->newEmptyEntity();

		$this->set(compact('user'));	
		
	}


	public function addFamilyMember(){	
		
		$session = $this->request->getSession();        		
		if ($this->request->is('post')) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data)) {
				$tempID=time();				
				// Read existing family members from session
				$familyMembers = $session->read('FamilyMembersData') ?? [];
				// Append new member
				$familyMembers[$tempID] = $data;
				// Write updated array back to session
				$session->write('FamilyMembersData', $familyMembers);
				$this->Flash->success(__('Family Member has been saved.'));
				return $this->redirect(['action' => 'familyMembers']);
			}			
			$this->Flash->error(__('Unable to save Family Member  Details. Please try again'));
		}		
	}

	public function editFamilyMember(){	
		
		$session = $this->request->getSession();        		
		if($this->request->is('post')) {
			$data = $this->request->getData();
			print_r($data); exit;
			if (!empty($data)) {
				$tempID=time();				
				// Read existing family members from session
				$familyMembers = $session->read('FamilyMembersData') ?? [];
				// Append new member
				$familyMembers[$tempID] = $data;
				// Write updated array back to session
				$session->write('FamilyMembersData', $familyMembers);
				$this->Flash->success(__('Family Member has been saved.'));
				return $this->redirect(['action' => 'familyMembers']);
			}			
			$this->Flash->error(__('Unable to save Family Member  Details. Please try again'));
		}
		
	}

	public function addFamilyMemberPhoto(){	
		
		$session = $this->request->getSession();  
		$familyMembers = $session->read('FamilyMembersData');      		
		if ($this->request->is('post')) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data)) {
				$addPhotoKey=$data['add_photo_key'];;
				// Handle file upload
				$uploadedFile = $data['profilepic'];
				if ($uploadedFile && !$uploadedFile->getError()) {
					$filename = time() . '_' . $uploadedFile->getClientFilename();
					$targetDir = WWW_ROOT . 'uploads' . DS . 'temp';
					if (!file_exists($targetDir)) {
						mkdir($targetDir, 0775, true);
					}
					$targetPath = $targetDir.DS.$filename;
					$uploadedFile->moveTo($targetPath);
					$familyMembers[$addPhotoKey]['profile_picture'] = $filename;					
					// Write updated array back to session
					$session->write('FamilyMembersData', $familyMembers);
					$this->Flash->success(__('Family Member Photo has been saved.'));
					return $this->redirect(['action' => 'familyMembers']);
				}else{
					$errorCode = $uploadedFile->getError();
					//print_r($errorCode); exit;
					switch ($errorCode) {
						case UPLOAD_ERR_INI_SIZE:
						case UPLOAD_ERR_FORM_SIZE:
							$error = "The uploaded file is too large.";
							break;
						case UPLOAD_ERR_PARTIAL:
							$error = "The file was only partially uploaded.";
							break;
						case UPLOAD_ERR_NO_FILE:
							$error = "No file was uploaded.";
							break;
						case UPLOAD_ERR_NO_TMP_DIR:
							$error = "Missing a temporary folder.";
							break;
						case UPLOAD_ERR_CANT_WRITE:
							$error = "Failed to write file to disk.";
							break;
						case UPLOAD_ERR_EXTENSION:
							$error = "File upload stopped by extension.";
							break;
						default:
							$error = "Unknown upload error.";
							break;
					}

					echo $error;
				}
				
			}			
			$this->Flash->error(__('Unable to save Family Member  Details. Please try again'));
		}
		
	}

	public function deleteFamilyMember($removeKey=null){	
		//echo $keyID; exit;
		$session = $this->request->getSession();
		$familyMembers = $session->read('FamilyMembersData');
		if(!empty($familyMembers)) {
			if(isset($familyMembers[$removeKey])) {
				unset($familyMembers[$removeKey]);
				$session->write('FamilyMembersData', $familyMembers);
				$this->Flash->success(__('Family Member has been deleted.'));
				return $this->redirect(['action' => 'familyMembers']);
			}					
			$this->Flash->error(__('Unable to delete Family Member  Details. Please try again'));
		}else{
			$this->Flash->error(__('Unable to delete Family Member  Details. Please try again'));
		}
		
	}

	public function removeAllFamilyMember(){	
		
		$session = $this->request->getSession();
		$familyMembers = $session->read('FamilyMembersData');
		if(!empty($familyMembers)){
			$session->delete('FamilyMembersData');
		}
		$this->Flash->success(__('All Family Member has been deleted.'));
		return $this->redirect(['action' => 'familyMembers']);
		
	}


	public function submitParichayPatra(){	
		//echo 'in submitParichayPatra'; exit;	
		$this->set("pageTitle","Submit Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');

		$session = $this->request->getSession();
        $userData = $session->read('UserRegistrationData');
		$familyMembersData = $session->read('FamilyMembersData');
		$user = $this->Users->newEmptyEntity();
		if (!empty($userData)) {
			//echo Time::now(); exit;	
			//print_r($userData);		
			//print_r($familyMembersData); exit;
			$userData['family_members'] = $familyMembersData;
			//print_r($userData); exit;
			$flag=true;
			$msg='';
			$user = $this->Users->patchEntity($user, $userData, [
				'associated' => ['UserDetails', 'FamilyMembers']
			]);
			$user->type = 2;
			$user->is_admin = 0;
			$user->email_verified = 0;
			$user->is_active = 1;
			$user->is_deleted = 0;
			$user->password = $userData['user_detail']['mobile'];
			//$user->created = Time::now();
			//$user->modified = Time::now();

			if ($this->Users->save($user)) {
				if (!empty($familyMembersData)) {
					//print_r($familyMembersData); exit;
					$dirTemp = WWW_ROOT.'uploads'.DS.'temp';
					$dirUsers = WWW_ROOT.'uploads'.DS.'users';
					if (!is_dir(dirname($dirUsers))) {
						mkdir(dirname($dirUsers), 0755, true);
					}
					foreach($familyMembersData as $member){
						$filename = $member['profile_picture'];
						$sourcePath = $dirTemp.DS.$filename ;
						$targetPath = $dirUsers.DS.$filename;
						if (file_exists($sourcePath)) {
							//mkdir($targetDir, 0775, true);
							if (copy($sourcePath, $targetPath)) {
								unlink($sourcePath); // Delete original
							} 
						}
					}					
				}
				$session->delete('UserRegistrationData');
				$session->delete('FamilyMembersData');
				$this->Flash->success(__('Parichaya Patra has been saved successfully.'));
				return $this->redirect(['action' => 'thankyou']);
			}
			$this->Flash->error(__('Unable to save Parichaya Patra.'));
		}else{

		}
		
		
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

	public function emptydir($dirname=null){	
		//echo 'in submitParichayPatra'; exit;		
		$dirTemp = WWW_ROOT.'uploads'.DS.$dirname;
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

	public function downloadparichaypatra($uniqueID=null){
		
		//Configure::write('debug', 2);
		$this->autoRender = false;
		//echo 'downloadparichaypatra'; exit; 
		$this->set("pageTitle","Download Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
        $userData = $session->read('User');
		if(isset($userData['unique_id']) && $userData['unique_id'] !=''){
			$uniqueID = $userData['unique_id'];
		}		
		$user = $this->Users->find()->where(['Users.unique_id' => $uniqueID])->contain(['UserDetails', 'FamilyMembers'])->first(); 
		//print_r($user); exit;
		$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
		// Include mpdf vendor for pdf generation
		require_once(ROOT.DS.'vendor'.DS.'mpdf'.DS.'mpdf'.DS.'src'.DS.'Mpdf.php');
		
		//$img_url =  Router::url($img,true); //echo $img_url; exit;
		$logo = WWW_ROOT.'/img/logo-main.png';
		$summary='<h2 style="font-family:notodev;" align="center">परिचय पत्र - <strong>'.$user->unique_id.' </strong></h2><br>';
		$dobUser = $user->user_detail->dob->format('l, d F Y');
		$summary .= '<table style=" width: 100%; margin-bottom: 20px; padding: 8px; background: #EEEEEE; border-left: 4px solid rgb(2, 39, 54); ">';
		$summary .= '<tr> 
		 	<td><b>परिवार के मुख्य व्यक्ती का नाम</b> - '.trim($user->user_detail->full_name).' </td>
			<td><b>ई-मेल</b> - '.trim($user->username).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>मोबाईल नंबर</b> - '.trim($user->user_detail->mobile).' </td>
			<td>'.trim($user->user_detail->gender).', <b>रक्त समूह</b> - '.trim($user->user_detail->blood_group).'</td> 
			</tr>';

		$summary .= '<tr> 
		 	<td><b>आयु</b> - '.trim($user->user_detail->age).' </td>
			<td><b>जन्म तिथि</b> - '.trim($dobUser).'</td> 
			</tr>';
			
		$summary .= '<tr> 		 	
			<td><b>गोत्र</b> - '.trim($user->user_detail->gotra).', <b>उपजाती </b> - '.trim($user->user_detail->upjati).' </td> 
			<td><b>राजस्थान  का  मूल गाव</b> - '.trim($user->user_detail->marwad_gaon).' </td>
			</tr>';
		$summary .= '<tr> 
		 	
			<td><b>राज्य</b> - '.trim($user->user_detail->state).', <b>जिला </b> - '.trim($user->user_detail->district).' </td> 
			<td><b>तहसील/तालुका/प्रखंड</b> - '.trim($user->user_detail->sub_district).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td><b>पिन कोड (डाक-कोड)</b> - '.trim($user->user_detail->pincode).' </td> 
			<td><b>पूर्ण डाक पता</b> - '.trim($user->user_detail->address).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td><b>शिक्षा</b> - '.trim($user->user_detail->education).' </td> 
			<td><b>रोज़गार / व्यवसाय विवरण</b> - '.trim($user->user_detail->employment).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td colspan="2"><b>व्यक्तित्व के बारे में </b> - '.trim($user->user_detail->aboutme).' </td> 			
			</tr>';

		$summary .= '<tr> 
		 	<td>&nbsp;</td> 
			<td>&nbsp;</td> 
			</tr>';
		$summary .= '</table>';

		$summary .='<h4 align="center">परिवार के सदस्य</h4><br>';

		if(isset($user->family_members) && !empty($user->family_members)){
			$summary .= '<table class="TFamilytable" style="">';
			$summary .= '<thead><tr> 
		 				<th width="10%">परिवार प्रमुख से संबंध</th>
						<th width="40%">नाम, अन्य जानकारी</th> 						
						<th width="10%">वैवाहिक स्थिति	</th> 
						<th width="40%">वैवाहिक विवरण</th> 
						
						</tr></thead>'; 
			$summary .= '<tbody>';
			foreach($user->family_members as $fmember){
				$relation = $fmember->reletion_with_family_head;
				$dob = $fmember->dob ? $fmember->dob->format('l, d F Y') : '';
				$summary .= '<tr>';
				$summary .= ' <td valign="top">'.trim($relation).'</td>';
				$summary .= '<td>
				<b>नाम</b> - '.trim($fmember->full_name).' <br>
				'.$fmember->gender.', <b>आयु</b> - '.$fmember->age.', <b>रक्त समूह</b> - '.trim($fmember->blood_group).'<br>
				<b>जन्म तिथि</b> - '.$dob.',<br>
				<b>उच्च शिक्षा</b> - '.trim($fmember->education).',<br>
				<b>रोज़गार/व्यवसाय</b> - '.trim($fmember->employment).' <br>
				<b>वर्तमान पता</b> - '.trim($fmember->present_address).' <br>
				<b>व्यक्तित्व के बारे में</b> - '.trim($fmember->aboutme).'
				</td>';
				$summary .='<td>'.trim($fmember->marital_status).' </td>';
				$summary .='<td>';
				if($fmember->marital_status=='विवाहित'){
					$title_1 = $marital_titles[$relation]['title_1'];
					$title_2 = $marital_titles[$relation]['title_2'];
					$summary .= '
					<b>'.$title_1.'</b> - '.trim($fmember->marital_full_name).' <br>
					<b>'.$title_2.'</b> - '.trim($fmember->marital_full_address).' <br>
					<b>गोत्र</b> - '.trim($fmember->marital_gotra).', <b>उपजाती</b> - '.trim($fmember->marital_upjati).' <br>
					<b>नगर/शहर</b> - '.trim($fmember->marital_city).' <br>
					<b>राज्य</b> - '.trim($fmember->marital_state).' <br>
					<b>मोबाईल नंबर</b> - '.trim($fmember->marital_mobile).' <br>
					
					';
				}

				if($fmember->marital_status=='अन्य(विधवा/विधुर)'){
					$summary .= '<b>स्वर्गवासी पती/पत्नी का नाम </b> <br> '.trim($fmember->late_husband_wife);
				}

				$summary .='</td>';

				$summary .= '</tr>';
			}
			$summary .= '</tbody>';
			$summary .= '</table>';
		}

		$summary .=' <p> आपका परिचय पत्र सफलतापूर्वक प्राप्त हो गया है। आपका सदस्य पहचान क्रमांक <strong>'.$user->unique_id.' </strong> है। कृपया इसे संभालकर रखें। हमारी टीम आपके द्वारा भेजी गई जानकारी की समीक्षा करेगी और शीघ्र ही आपसे संपर्क करेगी।.<br> यदि आपके कोई प्रश्न हों, तो कृपया हमसे संपर्क करने में संकोच न करें । </p> <p>परिचय पत्र की जानकारी में सुधार के लिए <strong>एडमिन से संपर्क करें</strong>।<br> संपर्क नंबर: <strong>'.Configure::read('ADMIN_CONTACT').'</strong> <br> संपर्क ई-मेल : <strong>'.Configure::read('SERVER_ADMIN').'</strong> </p> ';
		
		$html = '';
		$string = trim(file_get_contents(WWW_ROOT.'pdftemplates/parichay-patra.html'));
		//echo $string; exit;
		$needles = array('{logo}','{summary}');
		$replacements = array($logo,$summary);
		$html = str_replace($needles, $replacements, $string);
		
		$pdfFilename = 'Parichay-Patra-'.$uniqueID.'.pdf';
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
		$mpdf->SetTitle($user->user_detail->full_name);
		$mpdf->SetAuthor($user->user_detail->full_name);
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

	

	

    
}    




    
?>
