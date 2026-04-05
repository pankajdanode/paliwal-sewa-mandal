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

use App\Model\Table\HistoricalRecordsTable;


class HistoricalRecordsController extends AppController {

    protected HistoricalRecordsTable $HistoricalRecords;
    

    public function initialize(): void
	{
		parent::initialize();
		
		$this->HistoricalRecords = $this->fetchTable('HistoricalRecords');
        $this->Uploads = $this->fetchTable('Uploads');
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

    public function index()
    {
		$session = $this->request->getSession();
		$this->set("pageTitle", "HistoricalRecords");
		$this->set('menu', 'masters');
		$this->set('submenu', 'historical_records');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->HistoricalRecords->find();

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'HistoricalRecords.name LIKE' => '%' . trim($search) . '%',
					'HistoricalRecords.description LIKE' => '%' . trim($search) . '%',		
				]
			]);
		}

		$historicalRecords = $this->paginate($query, [
			'limit' => 50,
			'order' => ['created_at' => 'DESC'], // default order here
			'sortableFields' => ['id', 'name', 'description', 'created_at']
		]);

		$this->set(compact('historicalRecords', 'search'));

	}

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'HistoricalRecords');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$historicalRecords = $this->HistoricalRecords->newEmptyEntity();

		if($this->request->is('post')){
			
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				//print_r($data); exit;
				$historicalRecords = $this->HistoricalRecords->patchEntity($historicalRecords, $data);							
				//$historicalRecords->is_active = 1;	
				if ($this->HistoricalRecords->save($historicalRecords)) {
					//print_r($historicalRecords); exit;
                    

					$msg = 'Historical Records has been created successfully.';
					$this->Message($msg);
					if ($this->request->is('ajax')) {
						return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'Historical Records has been added successfully.'
							]));
					}
				}
				$this->response = $this->response->withStatus(422);
				//$msg = 'HistoricalRecords could not been created successfully. Please try again.';
				//$this->Message($msg,0);			
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('historicalRecords'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "HistoricalRecords Edit");
		$this->set('menu', 'manage');
		$this->set('submenu', 'HistoricalRecords');

		$historicalRecords = $this->HistoricalRecords->get($id);

    	$userID = $this->Authentication->getIdentity()->get('id');

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;			
			$flag=true;
			$msg='';

        	$historicalRecords = $this->HistoricalRecords->patchEntity($historicalRecords, $data);

        	if ($this->HistoricalRecords->save($historicalRecords)) {				

				$msg = 'Historical Records has been updated successfully.';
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
		$this->set(compact('historicalRecords'));
	}

	

	public function view($id=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "View Historical Records");
		$this->set('menu', 'manage');
		$this->set('submenu', 'HistoricalRecords');
		//$user = $this->Users->get($id);
		$historicalRecords = $this->HistoricalRecords
		->find()
		->where(['HistoricalRecords.id' => $id])
		->first();
		// IMPORTANT for modal		
		$this->set(compact('historicalRecords'));
	}

	public function delete($id=null){		
		//$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT	

		try {
			$historicalRecords = $this->HistoricalRecords->find()->where(['HistoricalRecords.id' => $id])->first(); 
			
			if ($this->HistoricalRecords->delete($historicalRecords)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Historical Records deleted successfully'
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


