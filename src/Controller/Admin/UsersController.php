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

class UsersController extends AppController
{
	use MailerAwareTrait;
	//Declare properties explicitly
	protected \App\Model\Table\UserDetailsTable $UserDetails;
	protected \App\Model\Table\FamilyMembersTable $FamilyMembers;

	public function initialize(): void
	{
		parent::initialize();
		// Users is automatically available in UsersController
		$this->UserDetails = $this->fetchTable('UserDetails');
		$this->FamilyMembers = $this->fetchTable('FamilyMembers');
		//$this->viewBuilder()->setLayout('admin');       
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
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		$user = $this->Users->get($userID, contain: ['UserDetails']);
		//print_r($user); exit;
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

	public function delete($id = null)
	{
		$this->request->allowMethod(['post', 'delete']);
		$user = $this->Users->get($id);
		if ($this->Users->delete($user)) {
			$this->Flash->success(__('The user has been deleted.'));
		} else {
			$this->Flash->error(__('The user could not be deleted. Please, try again.'));
		}
		return $this->redirect(['action' => 'index']);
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

	public function news()
	{
		$this->set('menu', 'news');
		$this->viewBuilder()
			->setTemplatePath('Admin/News')
			->setTemplate('index');
	}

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