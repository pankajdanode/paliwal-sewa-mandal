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

	public function sendWhatsAppNotifications($id = null)
    {
        $this->set('pageTitle', 'Send WhatsApp Notifications');
        $this->set('menu', 'events');
        $this->set('submenu', 'events');

        $event = $this->Events->get((int)$id);

        // Build recipient list from Contacts
        /** @var \App\Model\Table\ContactsTable $Contacts */
        $Contacts = $this->fetchTable('Contacts');
        $contactsQ = $Contacts->find()
            ->select(['country_code','phone'])
            ->where([
                'Contacts.is_active' => 1,
                'Contacts.phone IS NOT' => null,
            ])
            ->enableHydration(false);

        $numbers = [];
        foreach ($contactsQ as $row) {
            $cc = isset($row['country_code']) ? preg_replace('/\D+/', '', (string)$row['country_code']) : '';
            $ph = isset($row['phone']) ? preg_replace('/\D+/', '', (string)$row['phone']) : '';
            if ($cc === '' || $ph === '' || strlen($ph) < 8) { continue; }
            $numbers[] = $cc . $ph; // e.g. 91 + 9876543210 => 919876543210
        }
        $recipientsTotal = count($numbers);

        // Load previous logs
        $Logs = $this->fetchTable('WhatsappBulkLogs');
        $logs = $Logs->find()
            ->where(['event_id' => (int)$id])
            ->order(['created' => 'DESC'])
            ->limit(50)
            ->all();

        // Load templates list from Meta (approved)
        $service = new WhatsAppService();
        $templateOptions = [];
        try {
            $tplResp = $service->metaListTemplates(200, null, 'APPROVED');
            if (is_array($tplResp) && isset($tplResp['data']) && is_array($tplResp['data'])) {
                foreach ($tplResp['data'] as $tpl) {
                    $name = (string)($tpl['name'] ?? '');
                    $lang = (string)($tpl['language'] ?? '');
                    if ($name !== '' && $lang !== '') {
                        $label = $name . ' (' . $lang . ')';
                        $templateOptions[$name . '|' . $lang] = $label;
                    }
                }
            }
        } catch (\Throwable $e) {
            // Surface error in flash to help diagnose config issues
            $this->Message('Template fetch failed: ' . $e->getMessage(), 0);
        }

        // Supported languages (limited as requested)
        $languageOptions = [
            'en_US' => 'English (US)',
            'hi'    => 'Hindi',
            'mr'    => 'Marathi',
            'gu'    => 'Gujarati',
            'pa'    => 'Punjabi',
        ];

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $messageType = $data['message_type'] ?? 'text';
            $waText = trim((string)($data['wa_text_message'] ?? ''));
            if ($waText === '') {
                // Fallback to event description if text is not provided
                $waText = trim((string)($event->description ?? ''));
            }
            $waTemplateName = trim((string)($data['wa_template_name'] ?? $event->wa_template_name ?? ''));
            $waLanguage = trim((string)($data['wa_language'] ?? $event->wa_language ?? 'en_US'));

            // If a dropdown selection provided, override name+language
            $selected = (string)($data['template_select'] ?? '');
            if ($messageType === 'template' && $selected !== '' && str_contains($selected, '|')) {
                [$waTemplateName, $waLanguage] = explode('|', $selected, 2);
                $waTemplateName = trim((string)$waTemplateName);
                $waLanguage = trim((string)$waLanguage);
            }

            if ($recipientsTotal === 0) {
                $this->Message('No active contacts found to send messages.', 0);
                return $this->redirect(['action' => 'sendWhatsAppNotifications', $id]);
            }

            $results = [];
            if ($messageType === 'template') {
                if ($waTemplateName === '' || $waLanguage === '') {
                    $this->Message('Template name and language are required for template messages.', 0);
                    return $this->redirect(['action' => 'sendWhatsAppNotifications', $id]);
                }
                // No components by default; can be extended to accept parameters
                $results = $service->metaSendBulkTemplate($numbers, $waTemplateName, $waLanguage, []);
            } else {
                if ($waText === '') {
                    $this->Message('Please provide a text message to send.', 0);
                    return $this->redirect(['action' => 'sendWhatsAppNotifications', $id]);
                }
                $results = $service->metaSendBulkText($numbers, $waText);
            }

            $successCount = 0; $failedCount = 0;
            foreach ($results as $num => $res) {
                // Meta success usually contains 'messages' array with an 'id'
                if (is_array($res) && !isset($res['error']) && (isset($res['messages']) || (isset($res['messaging_product']) && $res['messaging_product'] === 'whatsapp'))) {
                    $successCount++;
                } else {
                    $failedCount++;
                }
            }

            // Save log
            $logEntity = $Logs->newEmptyEntity();
            $logEntity = $Logs->patchEntity($logEntity, [
                'event_id' => (int)$id,
                'message_type' => $messageType,
                'template_name' => $messageType === 'template' ? $waTemplateName : null,
                'language_code' => $messageType === 'template' ? $waLanguage : null,
                'text_message' => $messageType === 'text' ? $waText : null,
                'recipients_total' => $recipientsTotal,
                'success_count' => $successCount,
                'failed_count' => $failedCount,
                'meta' => json_encode(array_slice($results, 0, 10), JSON_UNESCAPED_UNICODE),
            ]);
            $Logs->save($logEntity);

            $this->Message("WhatsApp send complete. Total: {$recipientsTotal}, Success: {$successCount}, Failed: {$failedCount}.");
            return $this->redirect(['action' => 'sendWhatsAppNotifications', $id]);
        }

        $this->set(compact('event', 'recipientsTotal', 'logs', 'templateOptions', 'languageOptions'));
    }

    public function templates()
    {
        $this->set('pageTitle', 'WhatsApp Templates');
        $this->set('menu', 'events');
        $this->set('submenu', 'events');

        $service = new WhatsAppService();
        $createResult = null; $error = null; $templates = [];

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $name = trim((string)($data['name'] ?? ''));
            $language = trim((string)($data['language'] ?? ''));
            $category = trim((string)($data['category'] ?? 'UTILITY'));
            $body = trim((string)($data['body'] ?? ''));
            if ($name === '' || $language === '' || $category === '' || $body === '') {
                $this->Message('All fields are required to create a template.', 0);
                return $this->redirect(['action' => 'templates']);
            }
            // Enforce WhatsApp naming rule: only lowercase letters, digits, underscores
            $nameSan = strtolower($name);
            $nameSan = preg_replace('/[^a-z0-9_]+/', '_', $nameSan ?? '');
            $nameSan = preg_replace('/_{2,}/', '_', $nameSan ?? '');
            $nameSan = trim($nameSan ?? '', '_');
            if ($nameSan === '' || !preg_match('/^[a-z0-9_]+$/', $nameSan)) {
                $this->Message('Template name must use only lowercase letters, digits, and underscores.', 0);
                return $this->redirect(['action' => 'templates']);
            }
            try {
                $createResult = $service->metaCreateTemplate($nameSan, $language, $category, $body);
                // Inspect response and surface errors if any
                if (is_array($createResult) && isset($createResult['success']) && $createResult['success'] === false) {
                    $details = is_string($createResult['body'] ?? '') ? (string)$createResult['body'] : json_encode($createResult);
                    $this->Message('Template creation failed: ' . mb_strimwidth($details, 0, 500, '...'), 0);
                } elseif (is_array($createResult) && isset($createResult['error'])) {
                    $details = is_array($createResult['error']) ? json_encode($createResult['error']) : (string)$createResult['error'];
                    $this->Message('Template creation failed: ' . mb_strimwidth($details, 0, 500, '...'), 0);
                } else {
                    $this->Message('Template creation requested. Check status in list below.');
                }
                return $this->redirect(['action' => 'templates']);
            } catch (\Throwable $e) {
                $error = $e->getMessage();
                $this->Message('Template creation failed: ' . $error, 0);
            }
        }

        // Supported languages (limited as requested)
        $languageOptions = [
            'en_US' => 'English (US)',
            'hi'    => 'Hindi',
            'mr'    => 'Marathi',
            'gu'    => 'Gujarati',
            'pa'    => 'Punjabi',
        ];

        try {
            $resp = $service->metaListTemplates(200, null, null);
            if (is_array($resp) && isset($resp['success']) && $resp['success'] === false) {
                $details = is_string($resp['body'] ?? '') ? (string)$resp['body'] : json_encode($resp);
                $this->Message('Failed to load templates: ' . mb_strimwidth($details, 0, 500, '...'), 0);
            } elseif (is_array($resp) && isset($resp['data'])) {
                $templates = $resp['data'];
            } else {
                // Unexpected shape
                if (!empty($resp)) {
                    $this->Message('Failed to load templates: unexpected response.', 0);
                }
            }
        } catch (\Throwable $e) {
            $this->Message('Failed to load templates: ' . $e->getMessage(), 0);
        }

        $this->set(compact('templates', 'createResult', 'error', 'languageOptions'));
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
