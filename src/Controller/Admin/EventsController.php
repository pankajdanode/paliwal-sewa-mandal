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

use App\Service\WhatsAppService;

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

	/* public function sendMessage(){
        // Gupshup API Key
		$appName = "PaliwalSewaMandal";
		$apiKey = "cdawnelcw52gjwkipioy09ns5nrfdbbl"; // Main Account
		//$apiKey = "sk_b8dddf9b88454b17a79b29fc798cd45e"; // PSM
		// WhatsApp sender number from Gupshup
		$sourceNumber = "918668929280";
		// List of recipients (India numbers, with country code)
		$recipients = [
			"919766138456",
			//"919767737812",
			//"919011004108"
			// ... Add all your numbers here (up to 10K+)
		];
		// Message to send
		$message = "🇮🇳 Happy Independence Day! 🎉\n Join us for the celebration event on 15th August.";

		// Loop through each number and send the message
		foreach ($recipients as $phone) {
			$data = [
				"channel" => "whatsapp",
				"source" => $sourceNumber,
				"destination" => $phone,
				"message" => json_encode([
					"type" => "text",
					"text" => $message
				]),
				"src.name" => $appName
			];

			$ch = curl_init("https://api.gupshup.io/sm/api/v1/msg");
			curl_setopt($ch, CURLOPT_HTTPHEADER, [
				"apikey: $apiKey",
				"Content-Type: application/x-www-form-urlencoded"
			]);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			
			$response = curl_exec($ch);
			curl_close($ch);

			echo "Sent to $phone: $response\n";

			// Optional delay to avoid hitting API rate limits
			usleep(200000); // 0.2 sec
		}

		exit;
    }

	public function sendIndependenceDayMessages(){
        $whatsapp = new WhatsAppService();
        // Example numbers (fetch from DB in real use)
        $members = [
            "919766138456",
			//"919767737812",
			//"919011004108"            
        ];

        $message = "Happy Independence Day! Join us on 15th August for celebrations at our community hall.";

        $result = $whatsapp->sendBulk($members, $message);

        $this->set([
            'success' => true,
            'result' => $result,
            '_serialize' => ['success', 'result']
        ]);
    }

	public function sendIndependenceDayMessages(){
        $whatsapp = new WhatsAppService();
        // Example numbers (fetch from DB in real use)
        $members = [
            "919766138456",
			//"919767737812",
			//"919011004108"            
        ];

        $message = "Happy Independence Day! Join us on 15th August for celebrations at our community hall.";

        $result = $whatsapp->sendBulk($members, $message);

        $this->set([
            'success' => true,
            'result' => $result,
            '_serialize' => ['success', 'result']
        ]);
    } */

	public function sendultra(){
        $whatsapp = new WhatsAppService();
        // Example numbers (fetch from DB in real use)
        $numbers = [
            "919766138456",
			"919767737812",
			"919011004108"            
        ];

        $message = "Happy Independence Day! Join us on 15th August for celebrations at our community hall. \n From Paliwal Sewa Mandal.";
		$whatsapp->ultramsg($numbers, $message);

        //$result = $whatsapp->ultramsg($numbers, $message);
        //$this->set(['success' => true, 'result' => $result, '_serialize' => ['success', 'result']]);
    }


	/* public function sendultramessage(){
		$instanceId = "instance139096";
		$token = "79xlwe7lel6bic75";

		$numbers = ["919766138456", "919767737812", "919011004108"];
		$message = "Hello! This is a test message from Paliwal Sewa Mandal.";

		foreach ($numbers as $number) {
			$data = [
				"to" => $number,
				"body" => $message
			];

			$url = "https://api.ultramsg.com/$instanceId/messages/chat?token=$token";

			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/x-www-form-urlencoded"]);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
			$response = curl_exec($ch);
			curl_close($ch);

			echo "Sent to $number: $response\n";
		}
		exit;
	} */


	

	

	

    
}    




    
?>
