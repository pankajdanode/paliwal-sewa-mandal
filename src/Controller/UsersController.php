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

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 */
class UsersController extends AppController
{
    // ✅ Declare properties explicitly
    protected \App\Model\Table\UserDetailsTable $UserDetails;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	
	public function initialize(): void
    {
        parent::initialize();
		// Users is automatically available in UsersController
        $this->UserDetails = $this->fetchTable('UserDetails');
        $this->FamilyMembers = $this->fetchTable('FamilyMembers');
        
    }
    
	public function registerMember(){		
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

	

    
}    




    
?>