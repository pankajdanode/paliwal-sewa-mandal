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

//use App\Model\Table\DesignationsTable;


class DesignationsController extends AppController {

    //protected DesignationsTable $designations;
   

    public function initialize(): void
	{
		parent::initialize();
		
		//$this->Designations = $this->fetchTable('Designations');
       
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

    public function index()
    {
		$session = $this->request->getSession();
		$this->set("pageTitle", "Designations");
		$this->set('menu', 'masters');
		$this->set('submenu', 'designations');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->Designations->find();

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'Designations.title LIKE' => '%' . trim($search) . '%',
					'Designations.description LIKE' => '%' . trim($search) . '%',		
				]
			]);
		}

		$designations = $this->paginate($query, [
			'limit' => 50,
			'order' => ['created_at' => 'DESC'], // default order here
			'sortableFields' => ['id', 'name', 'description', 'created_at']
		]);

		$this->set(compact('designations', 'search'));

	}

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'Designations');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$designations = $this->Designations->newEmptyEntity();

		if($this->request->is('post')){			
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';	
				//print_r($data); exit;
				$designations = $this->Designations->patchEntity($designations, $data);							
				//$designations->is_active = 1;	
				if ($this->Designations->save($designations)) {
					//print_r($designations); exit;	
					$msg = 'Designations has been created successfully.';
					$this->Message($msg);
					if ($this->request->is('ajax')) {
						return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'Designations has been added successfully.'
							]));
					}
				}
				$this->response = $this->response->withStatus(422);
							
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('designations'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "Designations Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'Designations');

		$designations = $this->Designations->get($id);

    	$userID = $this->Authentication->getIdentity()->get('id');

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;			
			$flag=true;
			$msg='';

        	$designations = $this->Designations->patchEntity($designations, $data);

        	if ($this->Designations->save($designations)) {
				

				$msg = 'Designations has been updated successfully.';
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
		$this->set(compact('designations'));
	}

	

	public function view($id=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "View Designations");
		$this->set('menu', 'manage');
		$this->set('submenu', 'Designations');
		//$user = $this->Users->get($id);
		$designations = $this->Designations
		->find()
		->where(['Designations.id' => $id])				
		->first();
		// IMPORTANT for modal		
		$this->set(compact('designations'));
	}

	public function delete($id=null){
		
		//$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		$minio = new MinioService();

		try {
			$designations = $this->Designations->find()->where(['Designations.id' => $id])->first(); 
			if ($this->Designations->delete($designations)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Designations deleted successfully'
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


