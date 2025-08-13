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
use Cake\I18n\Date;
//use Cake\I18n\FrozenDate;
use Cake\Http\Client;

class EventsController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    protected \App\Model\Table\UserDetailsTable $UserDetails;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	
	public function initialize(): void{
        parent::initialize();
		// Users is automatically available in UsersController
        //$this->UserDetails = $this->fetchTable('UserDetails');
        //$this->FamilyMembers = $this->fetchTable('FamilyMembers'); 
		//$this->viewBuilder()->setLayout('admin');       
    }

	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		
	}

	public function index(){
        $session = $this->request->getSession();	
		$this->set("pageTitle","Events");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;		
		$search = $this->request->getQuery('search');

        $query = $this->Events->find()
			->where(['Events.is_active' => 1]) // join user_details
            //->contain(['UserDetails']) // join user_details
            ->order(['Events.event_date' => 'DESC']);

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Events.title LIKE' => '%' . $search . '%',
                    'Events.description LIKE' => '%' . $search . '%',
                    //'Events.full_name LIKE' => '%' . $search . '%',
                    //'Events LIKE' => '%' . $search . '%',
					//'Events LIKE' => '%' . $search . '%',
					
                ]
            ]);
        }

        $events = $this->paginate($query, [
            'limit' => 50,
			'sortableFields' => ['Events.id','Events.title','Events.description','Events.event_date', 'Events.created']
        ]);

        $this->set(compact('events', 'search'));
		
    }

	public function add(){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Events");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		
		//$this->loadModel('Users'); // load the model
		$event = $this->Events->newEmptyEntity();
		if($this->request->is('post')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				if (!empty($data['event_date'])) {
					$event_date = \DateTime::createFromFormat('d-m-Y', $data['event_date']);
					if ($event_date) {
						// Convert to CakePHP FrozenDate
						$data['event_date'] = new Date($event_date->format('Y-m-d'));
						//$data['event_date'] = new FrozenDate($event_date->format('Y-m-d'));
					}
				}				
				//print_r($data); exit;
				$event = $this->Events->patchEntity($event, $data);				
				$event->is_active = 1;	
				if ($this->Events->save($event)) {
					//print_r($events); exit;					
					$msg = 'Event has been created successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'index']);
				}
				$msg = 'Event could not been created successfully. Please try again.';
				$this->Message($msg,0);			
			}
			$msg = 'Event could not been created successfully. Please try again.';
			$this->Message($msg,0);
		}
		$this->set(compact('event'));
	}

	public function edit($id = null){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Events Edit");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		
		$event = $this->Events->get($id);
		if($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				if (!empty($data['event_date'])) {
					$event_date = \DateTime::createFromFormat('d-m-Y', $data['event_date']);
					if ($event_date) {
						// Convert to CakePHP FrozenDate
						$data['event_date'] = new Date($event_date->format('Y-m-d'));
					}
				}				
				//print_r($data); exit;
				$event = $this->Events->patchEntity($event, $data);				
				$event->is_active = 1;	
				if ($this->Events->save($event)) {
					//print_r($events); exit;					
					$msg = 'Event has been saved successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'index']);
				}
				$msg = 'Event could not been saved. Please try again.';
				$this->Message($msg,0);			
			}
			$msg = 'Event could not been saved. Please try again.';
			$this->Message($msg,0);
		}
		$this->set(compact('event'));		
	}

	public function view($id = null){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Events View");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		$user = $this->Events->get($id);
		
	}

	public function delete($id = null){
		$this->request->allowMethod(['post', 'delete']);
		$user = $this->Events->get($id);
		if ($this->Events->delete($user)) {
			$this->Flash->success(__('The user has been deleted.'));
		} else {
			$this->Flash->error(__('The user could not be deleted. Please, try again.'));
		}
		return $this->redirect(['action' => 'index']);
	}

	public function sendMessage(){
        $accessToken = 'YOUR_LONG_LIVED_ACCESS_TOKEN';
        $phoneNumberId = '603436089528703';
        $recipientNumber = '9766138456'; // in international format

        $http = new Client();
        $response = $http->post(
            "https://graph.facebook.com/v19.0/{$phoneNumberId}/messages",
            [
                'messaging_product' => 'whatsapp',
                'to' => $recipientNumber,
                'type' => 'text',
                'text' => [
                    'body' => 'Hello! This is a test message from CakePHP 5 WhatsApp API. Paliwa Sewa Mandal.'
                ]
            ],
            [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json'
                ],
                'type' => 'json'
            ]
        );

        $this->set('response', $response->getJson());
        $this->viewBuilder()->setOption('serialize', ['response']);
		exit;
    }

	

	

	

    
}    




    
?>
