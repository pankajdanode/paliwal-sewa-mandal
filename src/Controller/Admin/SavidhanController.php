<?php
declare(strict_types=1);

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
use Cake\I18n\Date;
//use Cake\I18n\FrozenDate;
use Cake\Http\Client;
use Cake\I18n\FrozenTime;

use App\Model\Table\SavidhanTable;
use App\Model\Table\UploadsTable;

use App\Service\MinioService;
use App\Service\FileUploadService;
use App\Service\UploadSaveService;

class SavidhanController extends AppController {

    protected SavidhanTable $Savidhan;
    protected UploadsTable $Uploads;

    public function initialize(): void
	{
		parent::initialize();
		
		$this->Savidhan = $this->fetchTable('Savidhan');
        $this->Uploads = $this->fetchTable('Uploads');
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

    public function index()
    {
		$session = $this->request->getSession();
		$this->set("pageTitle", "Savidhan");
		$this->set('menu', 'manage');
		$this->set('submenu', 'savidhan');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->Savidhan->find()			
			->contain([
				'Uploads' => function ($q) {
					return $q
						->where([
							'Uploads.is_main' => 0
						])
						->order(['Uploads.id' => 'DESC']);
				}
			])
			->order(['Savidhan.created_at' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'Savidhan.title LIKE' => '%' . trim($search) . '%',
					'Savidhan.description LIKE' => '%' . trim($search) . '%',		
				]
			]);
		}

		$savidhan = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['Savidhan.id', 'Savidhan.title', 'Savidhan.description']
		]);

		$this->set(compact('savidhan', 'search'));

	}

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'savidhan');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$savidhan = $this->Savidhan->newEmptyEntity();

		if($this->request->is('post')){
			$minio = new MinioService();
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';				
				
				// Upload File START. Upload files (single OR multiple)
				$file = $data['file'];
				if ($file && $file->getError() === UPLOAD_ERR_OK) {
					//File uploaded successfully				 
					$fileUploadService = new FileUploadService();
					$filesInput = $file;
					$savedFile = $fileUploadService->upload($filesInput);
					// Remove file field before saving main data
					unset($data['file']);
				}
                // Upload File END


				//print_r($data); exit;
				$savidhan = $this->Savidhan->patchEntity($savidhan, $data);							
				//$Savidhan->is_active = 1;	
				if ($this->Savidhan->save($savidhan)) {
					//print_r($Savidhan); exit;	
                    $foreignKey = $savidhan->id;
					// Save uploads in DB
					if (isset($savedFile) && !empty($savedFile)) {
						$uploadSaveService = new UploadSaveService();
						$uploadSaveService->saveFiles(
							$savedFile,
							'Savidhan',
							$foreignKey,
							$userID,
							[
								'category' => 'Savidhan'
							]
						);
					}

					$msg = 'Savidhan has been created successfully.';
					$this->Message($msg);
					if ($this->request->is('ajax')) {
						return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'Savidhan has been added successfully.'
							]));
					}
				}
				$this->response = $this->response->withStatus(422);
				//$msg = 'Savidhan could not been created successfully. Please try again.';
				//$this->Message($msg,0);			
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('savidhan'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "Savidhan Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'savidhan');

		$savidhan = $this->Savidhan->get($id, [
        'contain' => ['Uploads']
    	]);

    	$userID = $this->Authentication->getIdentity()->get('id');

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;			
			$flag=true;
			$msg='';

			$file = $data['file'];
			if ($file && $file->getError() === UPLOAD_ERR_OK) {
				$fileUploadService = new FileUploadService();
				$uploadSaveService = new UploadSaveService();
				$minio = new MinioService();
				// Upload new files
				$filesInput = $data['file'];
				$savedFile = $fileUploadService->upload($filesInput);
				unset($data['file']);
			}

        	$savidhan = $this->Savidhan->patchEntity($savidhan, $data);

        	if ($this->Savidhan->save($savidhan)) {
				// Replace all files
				if(isset($savedFile) && !empty($savedFile)){
					$uploadID = $savidhan->upload->id;
					//print_r($savedFile); exit;
					$uploadSaveService->updateFile(
						$uploadID,
						$savedFile,
						'Savidhan',
						$savidhan->id,
						$userID,
						['category' => 'Savidhan'],
						true // replace old files
					);
				}

				$msg = 'Savidhan has been updated successfully.';
				$this->Message($msg);
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => $msg
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('savidhan'));
	}

	

	public function view($id=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "View Savidhan");
		$this->set('menu', 'manage');
		$this->set('submenu', 'savidhan');
		//$user = $this->Users->get($id);
		$savidhan = $this->Savidhan
		->find()
		->where(['Savidhan.id' => $id])
		->contain([
			'Uploads' => function ($q) {
				return $q->order(['Uploads.is_main' => 'DESC']);
			}
    	])		
		->first();
		// IMPORTANT for modal		
		$this->set(compact('savidhan'));
	}

	public function delete($id=null){
		
		//$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		$minio = new MinioService();

		try {
			$savidhan = $this->Savidhan->find()->where(['Savidhan.id' => $id])->first(); 
			$upload = $this->Uploads->find()->where(['Uploads.model' => 'Savidhan', 'Uploads.foreign_key' => $savidhan->id])->first();
			$uploadService = new UploadSaveService();
			$uploadService->deleteFile($upload->id);
			if ($this->Savidhan->delete($savidhan)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Savidhan deleted successfully'
					]));
			}

			throw new \Exception('Unable to delete record');

		} catch (\Exception $e) {

			return $this->response
				->withType('application/json')
				->withStatus(400)
				->withStringBody(json_encode([
					'status' => 'error',
					'message' => $e->getMessage()
				]));
		}
	}

}


