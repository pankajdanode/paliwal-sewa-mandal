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

use App\Model\Table\AnnualReportsTable;
use App\Model\Table\UploadsTable;

use App\Service\MinioService;
use App\Service\FileUploadService;
use App\Service\UploadSaveService;

class AnnualReportsController extends AppController {

    protected AnnualReportsTable $AnnualReports;
    protected UploadsTable $Uploads;

    public function initialize(): void
	{
		parent::initialize();
		
		$this->AnnualReports = $this->fetchTable('AnnualReports');
        $this->Uploads = $this->fetchTable('Uploads');
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

    public function index()
    {
		$session = $this->request->getSession();
		$this->set("pageTitle", "AnnualReports");
		$this->set('menu', 'manage');
		$this->set('submenu', 'AnnualReports');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->AnnualReports->find()			
			->contain([
				'Uploads' => function ($q) {
					return $q
						->where([
							'Uploads.is_main' => 0
						])
						->order(['Uploads.id' => 'DESC']);
				}
			])
			->order(['AnnualReports.created_at' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'AnnualReports.title LIKE' => '%' . trim($search) . '%',
					'AnnualReports.description LIKE' => '%' . trim($search) . '%',		
				]
			]);
		}

		$annualReports = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['AnnualReports.id', 'AnnualReports.title', 'AnnualReports.fin_year', 'AnnualReports.description']
		]);

		$this->set(compact('annualReports', 'search'));

	}

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$annualReports = $this->AnnualReports->newEmptyEntity();

		if($this->request->is('post')){
			$minio = new MinioService();
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';				
				
				// Upload File START. Upload files (single OR multiple)
            	$fileUploadService = new FileUploadService();
            	$filesInput = $data['files'] ?? $data['file'] ?? null;
            	$savedFiles = $fileUploadService->upload($filesInput);
            	// Remove file field before saving main data
            	unset($data['files'], $data['file']);
                // Upload File END

				//print_r($data); exit;
				$annualReports = $this->AnnualReports->patchEntity($annualReports, $data);							
				//$AnnualReports->is_active = 1;	
				if ($this->AnnualReports->save($annualReports)) {
					//print_r($AnnualReports); exit;	
                    $foreignKey = $annualReports->id;
					// Save uploads in DB
					if (!empty($savedFiles)) {
						$uploadSaveService = new UploadSaveService();
						$uploadSaveService->saveFiles(
							$savedFiles,
							'AnnualReport',
							$foreignKey,
							$userID,
							[
								'category' => 'AnnualReport'
							]
						);
					}

					$msg = 'AnnualReports has been created successfully.';
					$this->Message($msg);
					if ($this->request->is('ajax')) {
						return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'Annual Reports has been added successfully.'
							]));
					}
				}
				$this->response = $this->response->withStatus(422);
				//$msg = 'AnnualReports could not been created successfully. Please try again.';
				//$this->Message($msg,0);			
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('annualReports'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "AnnualReports Edit");
		$this->set('menu', 'AnnualReports');
		$this->set('submenu', 'AnnualReports');

		$annualReport = $this->AnnualReports->get($id, [
        'contain' => ['Uploads']
    	]);

    	$userID = $this->Authentication->getIdentity()->get('id');

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;			
			$flag=true;
			$msg='';

			$fileUploadService = new FileUploadService();
        	$uploadSaveService = new UploadSaveService();
			$minio = new MinioService();

        	// Upload new files
        	$filesInput = $data['files'] ?? $data['file'] ?? null;
        	$savedFiles = $fileUploadService->upload($filesInput);

        	unset($data['files'], $data['file']);

        	$annualReport = $this->AnnualReports->patchEntity($annualReport, $data);

        	if ($this->AnnualReports->save($annualReport)) {
				// Replace all files
				if(isset($savedFiles) && !empty($savedFiles)){
					print_r($savedFiles); exit;
					
					// Delete Old file and upload new
					$path = 'Uploads/'.$annualReport->uploads[0]->file_name; 
					if($minio->exists('paliwal', $path)) {
						$minio->delete('paliwal', $path);
					}
					$uploadSaveService->updateFiles(
						$savedFiles,
						'AnnualReport',
						$id,
						$userID,
						['category' => 'AnnualReport'],
						true // replace old files
					);
				}

				$msg = 'Annual Report has been updated successfully.';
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
		$this->set(compact('annualReport'));
	}

	

	public function view($id=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "View Annual Reports");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$user = $this->Users->get($id);
		$annualReport = $this->AnnualReports
		->find()
		->where(['AnnualReports.id' => $id])
		->contain([
			'Uploads' => function ($q) {
				return $q->order(['Uploads.is_main' => 'DESC']);
			}
    	])		
		->first();
		// IMPORTANT for modal		
		$this->set(compact('annualReport'));
	}

	public function delete($id=null){
		
		//$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		$minio = new MinioService();

		try {
			$annualReport = $this->AnnualReports->find()->where(['AnnualReports.id' => $id])->first(); 
			$upload = $this->Uploads->find()->where(['Uploads.model' => 'AnnualReport', 'Uploads.foreign_key' => $annualReport->id])->first();
			$uploadService = new UploadSaveService();
			$path = 'Uploads/'.$upload->file_name; 
            if($minio->exists('paliwal', $path)) {
                $minio->delete('paliwal', $path);
            }

			if ($this->AnnualReports->delete($annualReport)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Annual Reports deleted successfully'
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


