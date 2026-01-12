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

class UsersController extends AppController
{
	use MailerAwareTrait;
	//Declare properties explicitly
	protected \App\Model\Table\UserDetailsTable $UserDetails;
	protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	protected \App\Model\Table\ScholarshipsTable $Scholarships;
	protected \App\Model\Table\NewsTable $News;

	public function initialize(): void
	{
		parent::initialize();
		// Users is automatically available in UsersController
		$this->UserDetails = $this->fetchTable('UserDetails');
		$this->FamilyMembers = $this->fetchTable('FamilyMembers');
		//$this->viewBuilder()->setLayout('admin');       
		$this->Scholarships = $this->fetchTable('Scholarships');
		$this->News = $this->fetchTable('News');
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

	public function dashboard()
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Dashboard");
		$this->set('menu', 'dashboard');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		$user = $this->Users->get($userID, contain: ['UserDetails']);
		$countMembers = $this->Users->find()->where(['Users.type' => 2])->count();
		$countScholarships = $this->Scholarships->find()->where(['Scholarships.is_deleted' => 0])->count();
		$countNews = $this->News->find()->where(['News.deleted_at IS' => null])->count();
		//print_r($user); exit;
		$this->set(compact('countMembers','countScholarships', 'countNews'));
	}

	public function members()
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->Users->find()
			->where(['Users.type' => 2]) // join user_details
			->contain(['UserDetails']) // join user_details
			->order(['Users.id' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'Users.username LIKE' => '%' . $search . '%',
					//'Users.email LIKE' => '%' . $search . '%',
					'UserDetails.full_name LIKE' => '%' . $search . '%',
					//'UserDetails.gotra LIKE' => '%' . $search . '%',
					//'UserDetails.upjati LIKE' => '%' . $search . '%',

				]
			]);
		}

		$users = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['Users.id', 'Users.unique_id', 'Users.username', 'Users.created', 'UserDetails.full_name']
		]);

		$this->set(compact('users', 'search'));

	}

	public function view($id = null)
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members View");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$user = $this->Users->get($id);

	}

	public function edit($id = null)
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		$user = $this->Users->get($id);
	}

	/* public function delete($id = null){        
        $entity = $this->News->get($id);	
		if($entity){
			//print_r($entity); exit;
			$entity->deleted_at = FrozenTime::now();
        	if($this->News->save($entity)) {
				$this->Message('News has been deleted successfully.');
			} else {
				$this->Message('News could not been deleted successfully.',0);
			}
		}else{
			$this->Message('News could not been found.',0);
		}
		return $this->redirect(['action' => 'index', $id]);
    }*/

	public function delete($id = null)
	{
		
		$user = $this->Users->get($id);
		if ($this->Users->delete($user)) {
			
			$this->Message('User has been deleted successfully.');
		} else {
			
			$this->Message('User could not been deleted successfully.',0);
		}
		return $this->redirect(['action' => 'members']);
	}

	// GET /members
	public function index()
	{
		$members = $this->Members->find()
			->order(['Members.id' => 'DESC'])
			->toArray();

		$this->set(compact('members'));
		$this->viewBuilder()->setOption('serialize', ['members']);
	}

	// public function Karyakarini()
	// {
	// 	$this->set('menu', 'karyakarini');

	// 	$this->viewBuilder()
	// 		->setTemplatePath('Admin/Karyakarini')
	// 		->setTemplate('index');
	// }

	public function karyakarini()
	{
		$this->set('menu', 'karyakarini');

		$this->viewBuilder()
			->setTemplatePath('Admin/Karyakarini')
			->setTemplate('index');
	}





	public function annualReport()
	{
		// sets the active menu variable you already use in header
		$this->set('menu', 'annual_report');

		// Force load template from templates/Admin/Savidhan/index.php
		$this->viewBuilder()
			->setTemplatePath('Admin/AnnualReport')
			->setTemplate('index');
	}

	public function savidhan()
	{
		$this->set('menu', 'savidhan');

		// Force load template from templates/Admin/Savidhan/index.php
		$this->viewBuilder()
			->setTemplatePath('Admin/Savidhan')
			->setTemplate('index');
	}

	/* public function news()
	{
		$this->set('menu', 'news');
		$this->viewBuilder()
			->setTemplatePath('Admin/News')
			->setTemplate('index');
	}

	public function newsadd()
	{
		// disable JSON view for this action
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/News');
		$this->render('add');
	}

	public function newsedit()
	{
		// disable JSON view for this action
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/News');
		$this->render('edit');
	}

	*/

	public function annualReportAdd()
	{
		$this->viewBuilder()->setTemplatePath('Admin/AnnualReport');
		$this->render('add');
	}

	public function annualReportEdit()
	{
		$this->viewBuilder()->setTemplatePath('Admin/AnnualReport');
		$this->render('edit');
	}

	public function savidhanadd()
	{
		// disable JSON view for this action
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/Savidhan');
		$this->render('add');
	}

	public function savidhanedit()
	{
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/Savidhan');
		$this->render('edit');
	}
	

	public function karyakariniadd()
	{
		// disable JSON view for this action
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/Karyakarini');
		$this->render('add');
	}

	public function karyakariniedit()
	{
		// disable JSON view for this action
		$this->viewBuilder()->setClassName('View');
		$this->viewBuilder()->setTemplatePath('Admin/Karyakarini');
		$this->render('edit');
	}

}





?>