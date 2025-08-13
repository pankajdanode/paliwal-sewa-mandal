<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;
use Cake\I18n\Time;
use Cake\Mailer\MailerAwareTrait;
use Cake\Event\EventInterface;

//use App\Model\Table\ScholarshipDocumentsTable;

class SamplesController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    //protected \App\Model\Table\ScholarshipDocuments $ScholarshipDocuments;
	//protected ScholarshipDocumentsTable $ScholarshipDocuments;
	
	public function initialize(): void
    {
        parent::initialize();
		// Users is automatically available in UsersController
		//$this->ScholarshipDocuments = $this->fetchTable('ScholarshipDocuments');
        
    }
	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['checkemail','checkemailparichay']);
	}

	public function checkemail(){
        $data = ['email' => 'pankajdanode13@gmail.com', 'name' => 'Pankaj'];
        try {
            $this->getMailer('User')->send('checkemail', [$data]);
			$this->Flash->success(__('<div class="alert alert-success" role="alert">Email sent successfully!</div>'));
        } catch (\Exception $e) {
			$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
        }
        return $this->redirect(['action' => 'thankyou']);
    }
    
	public function checkemailparichay(){
       
		$user = $this->Users->find()->where(['Users.id' => 1])->contain(['UserDetails', 'FamilyMembers'])->first(); //print_r($user); exit;
        try {
            $this->getMailer('User')->send('parichay', [$user]); 
			$this->getMailer('User')->send('parichaytoadmin', [$user]);           
			$this->Flash->success(__('<div class="alert alert-success" role="alert">Email sent successfully!</div>'));
        } catch (\Exception $e) {
			$this->Flash->success(__('<div class="alert alert-error" role="alert">Email could not be sent: ' . $e->getMessage().'</div>'));
        }

        return $this->redirect(['action' => 'thankyou']);
    }


	

	
    
}    




    
?>