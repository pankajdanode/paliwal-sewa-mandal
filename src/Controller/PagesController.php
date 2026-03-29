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
namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;
use Cake\Event\EventInterface;
use Cake\ORM\TableRegistry;
use Cake\Mailer\MailerAwareTrait;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 */
class PagesController extends AppController
{
	use MailerAwareTrait;
	//Declare properties explicitly
	//protected \App\Model\Table\UsersTable $Users;

	public function initialize(): void{
		parent::initialize();
		//$this->Users = $this->fetchTable('Users');
		
	}

	public function beforeFilter(EventInterface $event): void {
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['launch', 'index', 'aboutus', 'aboutmaharaja', 'gotras', 'aarti', 'disinguishedpaliwaal', 'headoffice', 'advisorycommittee', 'allpresidents', 'varshikahwal', 'sanvidhan', 'blockmembers', 'ourcoordinators', 'aboutparichaysammelan', 'parichaysammelangallery', 'photos', 'videos', 'medianews', 'newsgallery', 'medianews_new', 'portfolio', 'team', 'howitworks', 'terms', 'faq', 'pricing', 'privacy', 'contactus', 'thankyou', 'allinone', 'phpinfo']);

	}


	public function launch()
	{
		$this->viewBuilder()->setLayout('launch');
		$this->set('pageTitle', 'Lanuching of Paliwal Sewa Mandal');
		return $this->render();

	}

	public function index()
	{
		//$this->request->getSession()->write('Auth.user.name', 'Pankaj');
		//$this->set('pageTitle', 'Home');
		$this->set('menu', 'home');
		return $this->render();

	}

	public function aboutus()
	{
		$this->set("pageTitle", "About Us");
		$this->set('menu', 'about');

	}

	public function aboutmaharaja()
	{
		$this->set("pageTitle", "About Maharaja Paliwaal");
		$this->set('menu', 'about');
		$this->set('submenu', 'maharaja-paliwaal');

	}

	public function gotras()
	{
		$this->set("pageTitle", "Gotras Details");
		$this->set('menu', 'about');
		$this->set('submenu', 'gotras');

	}
	public function aarti()
	{
		$this->set("pageTitle", "Aarti Paliwal Ji Ki");
		$this->set('menu', 'about');
		$this->set('submenu', 'aarti');

	}

	public function disinguishedpaliwaal()
	{
		$this->set("pageTitle", "Disinguished Paliwaal");
		$this->set('menu', 'about');
		$this->set('submenu', 'disinguished-paliwaal');

	}

	public function headoffice(){
		$this->set("pageTitle","Head Office");
		$this->set('menu', 'office-bearers');	
		$this->set('submenu', 'head-office');	
		/* $karyakarini = TableRegistry::getTableLocator()->get('Karyakarini');
		$reports = $karyakarini
			->find()
			->contain(['Uploads'])
			->order(['id' => 'DESC'])
			->toArray();	
		$this->set(compact('reports')); */
		
	}


	public function headoffice_new()
	{
		$this->set("pageTitle", "Head Office");
		$this->set('menu', 'office-bearers');
		$this->set('submenu', 'head-office');

		$Karyakarini = TableRegistry::getTableLocator()->get('Karyakarini');

		$today = date('Y-m-d');

		$list = $Karyakarini->find()
			->where([
				'designation !=' => 'Sadasya', // exclude साधारण सदस्य
				'OR' => [
					'valid_till IS' => null,
					'valid_till' => '',
					'valid_till >=' => $today
				]
			])
			->order(['id' => 'DESC'])
			->toArray();

		// 2️⃣ Sadasya list (only साधारण सदस्य with valid date)
		$sadasyaList = $Karyakarini->find()
			->where([
				'designation' => 'Sadasya',
				'OR' => [
					'valid_till IS' => null,
					'valid_till' => '',
					'valid_till >=' => $today
				]
			])
			->order(['id' => 'DESC'])
			->toArray();

		$this->set(compact('list', 'sadasyaList'));

	}

	public function advisorycommittee(){
		$this->set("pageTitle","Advisory Committee");
		$this->set('menu', 'office-bearers');	
		$this->set('submenu', 'advisory-committee');	
		/* $karyakarini = TableRegistry::getTableLocator()->get('Karyakarini');
		$reports = $karyakarini
			->find()
			->contain(['Uploads'])
			->order(['id' => 'DESC'])
			->toArray();	
		$this->set(compact('reports')); */
		
	}

	public function advisorycommittee_new()
	{
		$this->set("pageTitle", "Advisory Committee");
		$this->set('menu', 'office-bearers');
		$this->set('submenu', 'advisory-committee');

		$Karyakarini = $this->fetchTable('Karyakarini');
		$today = date('Y-m-d');

		$list = $Karyakarini->find()
			->where([
				'is_permanent_member' => 1, // आजीवन सदस्य

			])
			->order(['id' => 'DESC'])
			->toArray();

		$this->set(compact('list'));

	}

	public function allpresidents(){
		$this->set("pageTitle","All Presidents");
		$this->set('menu', 'office-bearers');	
		$this->set('submenu', 'all-presidents');	
		/* $karyakarini = TableRegistry::getTableLocator()->get('Karyakarini');
		$reports = $karyakarini
			->find()
			->contain(['Uploads'])
			->order(['id' => 'DESC'])
			->toArray();	
		$this->set(compact('reports')); */
		
	}

	public function allpresidents_new()
	{
		$this->set("pageTitle", "All Presidents");
		$this->set('menu', 'office-bearers');
		$this->set('submenu', 'all-presidents');

		$Karyakarini = $this->fetchTable('Karyakarini');

		// सभी कार्यकारिणी groups लाना
		$query = $Karyakarini->find()
			->order(['karyakarini' => 'ASC', 'id' => 'ASC'])
			->toArray();

		// Grouping by karyakarini_id
		$grouped = [];
		foreach ($query as $row) {
			$grouped[$row->karyakarini]['members'][] = $row;

			$fromDate = $row->created_at; // Already Cake\I18n\FrozenTime
			$toDate = $row->valid_till; // Already Cake\I18n\FrozenTime or Date

			if (!isset($grouped[$row->karyakarini]['min_date']) || ($fromDate && $fromDate < $grouped[$row->karyakarini]['min_date'])) {
				$grouped[$row->karyakarini]['min_date'] = $fromDate;
			}
			if (!isset($grouped[$row->karyakarini]['max_date']) || ($toDate && $toDate > $grouped[$row->karyakarini]['max_date'])) {
				$grouped[$row->karyakarini]['max_date'] = $toDate;
			}
		}


		$this->set(compact('grouped'));

	}

	public function varshikahwal(){
		$this->set("pageTitle","Varshik Ahwal");
		$this->set('menu', 'varshikahwal');	
		$this->set('submenu', 'varshikahwal');
		/* $annualReports = TableRegistry::getTableLocator()->get('AnnualReports');
		$reports = $annualReports
			->find()
			->contain(['Uploads'])
			->order(['fin_year' => 'DESC'])
			->toArray();	
		$this->set(compact('reports'));	 */
	}


	public function varshikahwal_new()
	{
		$this->set("pageTitle", "Varshik Ahwal");
		$this->set('menu', 'varshikahwal');
		$this->set('submenu', 'varshikahwal');


		// ✅ Use TableRegistry since loadModel() is unavailable
		$AnnualReports = TableRegistry::getTableLocator()->get('AnnualReports');

		$reports = $AnnualReports
			->find()
			->order(['fin_year' => 'DESC'])
			->toArray();

		$this->set(compact('reports'));

	}

	public function sanvidhan(){
		$this->set("pageTitle","Sanvidhan");
		$this->set('menu', 'sanvidhan');	
		$this->set('submenu', 'sanvidhan');	
		/* $savidhan = TableRegistry::getTableLocator()->get('Savidhan');
		$reports = $savidhan
			->find()
			->contain(['Uploads'])
			->order(['fin_year' => 'DESC'])
			->toArray();
		$this->set(compact('reports')); */
		
	}


	public function sanvidhan_new()
	{
		$this->set("pageTitle", "Sanvidhan");
		$this->set('menu', 'sanvidhan');
		$this->set('submenu', 'sanvidhan');

		// Load model
		$Savidhan = TableRegistry::getTableLocator()->get('Savidhan');

		// Fetch all saved records
		$list = $Savidhan->find()
			->order(['id' => 'DESC'])
			->toArray();

		$this->set(compact('list'));

	}

	public function blockmembers()
	{
		$this->set("pageTitle", "Block Members");
		$this->set('menu', 'office-bearers');
		$this->set('submenu', 'block-members');

	}

	public function ourcoordinators()
	{
		$this->set("pageTitle", "Our Coordinators");
		$this->set('menu', 'office-bearers');
		$this->set('submenu', 'our-coordinators');

	}

	public function aboutparichaysammelan()
	{
		$this->set("pageTitle", "About Parichay Sammelan");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'about-parichay-sammelan');

	}

	public function parichaysammelangallery()
	{
		$this->set("pageTitle", "Our Coordinators");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-sammelan-photo-gallery');

	}

	public function photos()
	{
		$this->set("pageTitle", "Photos");
		$this->set('menu', 'gallery');
		$this->set('submenu', 'photos');

	}

	public function videos()
	{
		$this->set("pageTitle", "Videos");
		$this->set('menu', 'gallery');
		$this->set('submenu', 'videos');

	}

	public function medianews(){
		$this->set("pageTitle","Media News");
		$this->set('menu', 'media-news');	
		//$this->set('submenu', 'medianews');	
		// Load News table		
		// Fetch all news ordered by latest
		//$news = TableRegistry::getTableLocator()->get('News')->find()->order(['id' => 'DESC'])->toArray();

		$search = $this->request->getQuery('search');

		$query = TableRegistry::getTableLocator()->get('News')->find()			
			->where(['News.deleted_at IS' => null])
			->contain([
				'NewsImages' => function ($q) {
					return $q->where(['is_main' => 1]);
				}
			])
			->order(['News.event_date' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'News.title LIKE' => '%' . trim($search) . '%',
					'News.description LIKE' => '%' . trim($search) . '%',		
				]
			]);
		}
		$news = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['News.id', 'News.title', 'News.image_url', 'News.created', 'NewsImages.id','NewsImages.news_id','NewsImages.is_main','NewsImages.file_name']
		]);

		$this->set(compact('news'));		
	}

	public function newsgallery($newsID=null){
		$this->set("pageTitle", "Media News Gallery");
		$this->set('menu', 'media-news');
		//$this->set('submenu', 'medianews');	
		// Load News table
		$news = TableRegistry::getTableLocator()->get('News');
		$newsImages = TableRegistry::getTableLocator()->get('NewsImages');
		// Fetch all news ordered by latest
		$news = $news->get($newsID);
		$newsImages = $newsImages->find()->where(['news_id'=>$newsID])->order(['is_main' => 'DESC'])->toArray();
		
		$this->set(compact('news','newsImages'));
	}

	public function portfolio()
	{
		$this->set("pageTitle", "Portfolio");
		$this->set('menu', 'portfolio');
		//$this->set('submenu', 'portfolio');	

	}

	public function team()
	{
		$this->set("pageTitle", "Team");
		$this->set('menu', 'team');
		//$this->set('submenu', 'team');	

	}

	public function howitworks()
	{
		$this->set("pageTitle", "How It Works");
		$this->set('menu', 'how-it-works');


	}

	public function terms()
	{
		//$this->disAllowSubdomain();
		$this->set("pageTitle", "Terms and Conditions");
		$this->set('menu', 'terms');
	}

	public function faq()
	{
		$this->set("pageTitle", "Frequently Asked Questions");
		$this->set('menu', 'faq');
	}

	public function pricing()
	{
		$this->set("pageTitle", "Pricing");
		$this->set('menu', 'pricing');
	}

	public function privacy()
	{
		$this->set("pageTitle", "Privacy Policy");
		$this->set('menu', 'privacy');
	}

	public function contactus()
	{
		//Configure::write('debug', 2);
		//$this->disAllowSubdomain();
		$this->set("pageTitle", "Contact Us");
		$this->set('menu', 'contactus');

		/* $this->loadModel('Enquiries');
		$enquiry = $this->Enquiries->newEntity();
		if ($this->request->is('post')) {
			//print_r($this->request->data); exit;
			$enquiry = $this->Enquiries->patchEntity($enquiry, $this->request->data, ['validate' => true]);			
			$enquiry->isDeleted = 0;
			$enquiry->created = Time::now();
			$enquiry->modified = Time::now();
			if($this->Enquiries->save($enquiry)) {
				$from= SERVER_ADMIN;
				$to= $this->request->data['email'];
				$email = new Email();
				//$email->transport('gmail');
				$userArray = array('name' => $this->request->data['name'],'email' => $to);
				$toUser = $email->template('enquiry', 'general')
				->from([$from => SITENAME])
				->emailFormat('html')
				->to($to)
				->viewVars($userArray)
				->subject('Enquiry')
				->send();


				$adminEmail = 'info@eventpremi.com';
				//$adminEmail = $from;
				$adminArray = array('name' => $this->request->data['name'],'email' => $to,'phone' => $this->request->data['phone'],'desc' => $this->request->data['message']);
				$toAdmin = $email->template('enquirytoadmin', 'general')
				->from([$from => SITENAME])
				->emailFormat('html')
				->to($adminEmail)
				->viewVars($adminArray)
				->subject('New Enquiry received from '.trim($this->request->data['name']))
				->send();
				//$toUser==true &&
				if($toUser==true && $toAdmin==true){
					$this->Message('Your enquiry details has been successfully submited. We will contact you shortly.');
				}else{
					$this->Message('Your enquiry could not been submitted. Please, try again.');
				}
				return $this->redirect(['action' => 'contactus']);

			} else {
				$this->Message('Date could not been saved. Please, try again.',0);
			}
		}
		$this->set(compact('enquiry')); */
	}


	public function thankyou()
	{
		$this->set("pageTitle", "Thank You");
		$this->set('menu', 'thankyou');
	}

	public function memberList()
	{
		// $this->viewBuilder()->disableAutoLayout();
		// This will render templates/Pages/member_list.php automatically.
	}

	// The Complete Landing page contnts as the theme
	public function allinone()
	{
		//$this->request->getSession()->write('Auth.user.name', 'Pankaj');
		//$this->set('pageTitle', 'Home');
		$this->set('menu', 'home');
		return $this->render();

	}

	public function phpinfo()
	{
		echo phpinfo();
		exit;
	}


}





?>