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

use App\Service\MinioService;

use PhpOffice\PhpSpreadsheet\RichText\RichText;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

use Cake\Log\Log;

class UsersController extends AppController
{
	use MailerAwareTrait;
	//Declare properties explicitly
	protected \App\Model\Table\UserDetailsTable $UserDetails;
	protected \App\Model\Table\FamilyHeadsTable $FamilyHeads;
	protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	protected \App\Model\Table\ScholarshipsTable $Scholarships;
	protected \App\Model\Table\NewsTable $News;

	public function initialize(): void
	{
		parent::initialize();
		// Users is automatically available in UsersController
		$this->UserDetails = $this->fetchTable('UserDetails');
		$this->FamilyHeads = $this->fetchTable('FamilyHeads');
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
		$countFamilyHeads = $this->FamilyHeads->find()->where(['FamilyHeads.is_deleted' => 0])->count();
		//print_r($user); exit;
		$this->set(compact('countMembers','countScholarships', 'countNews','countFamilyHeads'));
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

	/* public function families()
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Families - Parichay Patra List");
		$this->set('menu', 'families');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->FamilyHeads->find()
			->where(['FamilyHeads.is_deleted' => 0]) // join user_details
			//->contain(['UserDetails']) // join user_details
			->order(['FamilyHeads.id' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'FamilyHeads.full_name LIKE' => '%' . $search . '%',
					'FamilyHeads.email LIKE' => '%' . $search . '%',
					//'FamilyHeads.full_name LIKE' => '%' . $search . '%',
					//'FamilyHeads.gotra LIKE' => '%' . $search . '%',
					//'FamilyHeads.upjati LIKE' => '%' . $search . '%',

				]
			]);
		}

		$familyheads = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['FamilyHeads.id', 'FamilyHeads.unique_id', 'FamilyHeads.email', 'FamilyHeads.mobile', 'FamilyHeads.full_name',  'FamilyHeads.created']
		]);

		$this->set(compact('familyheads', 'search'));

	}
	*/
	

	/*public function addFamilyHead()
	{
		$this->request->allowMethod(['post']);
		$this->autoRender = false;

		//Log::debug($this->request->getData()); //exit; // 🔍 log POST
		//print_r($this->request->getData()); exit;

		$data = $this->request->getData();
    	//$data['user_id'] = 0;
		$data['is_deleted'] = 0;

		$familyHead = $this->FamilyHeads->newEmptyEntity();
		$familyHead = $this->FamilyHeads->patchEntity($familyHead, $data);

		if ($this->FamilyHeads->save($familyHead)) {
			return $this->response->withType('application/json')
				->withStringBody(json_encode(['status'=>1,'message'=>'Family head has been saved successfully.']));
		}

		//Log::error($familyHead->getErrors()); // 🔥 log errors

		return $this->response->withStatus(422)->withType('application/json')
			->withStringBody(json_encode([
				'status'=>0,
				'message'=>'Validation failed',
				'errors'=>$familyHead->getErrors()
			]));
	}*/




	public function view_family_members($id = null)
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Falimy Head View");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$user = $this->Users->get($id);

	}
	

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		//$user = $this->Users->get($id);
		$user = $this->Users->find()->where(['Users.id' => $userID])->contain(['UserDetails', 'FamilyMembers'])->first();

		if ($this->request->is(['patch', 'post', 'put'])) {
			$user = $this->Users->patchEntity($user, $this->request->getData());

			if ($this->Users->save($user)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Head added successfully.'
						]));
				}
			}
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('user'));
	}

	public function edit($userID=null){
		//$this->request->allowMethod(['get','patch', 'post', 'put']);

		
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		//$user = $this->Users->get($id);
		$user = $this->Users->find()->where(['Users.id' => $userID])->contain(['UserDetails', 'FamilyMembers'])->first();

		if ($this->request->is(['patch', 'post', 'put'])) {
			$user = $this->Users->patchEntity($user, $this->request->getData());

			if ($this->Users->save($user)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'User added successfully'
						]));
				}
			}
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('user'));
	}

	/*public function edit($id = null)
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		//$user = $this->Users->get($id);
		$user = $this->Users->find()->where(['Users.id' => $id])->contain(['UserDetails', 'FamilyMembers'])->first(); 

		if ($this->request->is(['patch', 'post', 'put'])) {
			$flag=true;
			$msg='';
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {				
				//$user = $this->Users->patchEntity($user, $data);
				if (!empty($data['user_detail']['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['user_detail']['dob']);
					if($dob){
						$data['user_detail']['dob'] = $dob->format('Y-m-d');
					}
				}
				$user = $this->Users->patchEntity($user, $data, [
					'associated' => ['UserDetails']
				]);
				if ($this->Users->save($user)) {					
					$msg = 'Parichay Patra has been saved successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'members']);
				}
				$msg = 'Email could not been saved successfully. Please try again.';
				$this->Message($msg,0);								
			}	
			$msg = 'Parichay Patra could not been saved successfully. Please try again.';
			$this->Message($msg,1);	
		}

		$this->set(compact('user'));
	}*/

	public function view($userID=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$user = $this->Users->get($id);
		$user = $this->Users->find()->where(['Users.id' => $userID])->contain(['UserDetails', 'FamilyMembers'])->first();	
		// IMPORTANT for modal		
		$this->set(compact('user'));
	}

	/*public function view($uniqueID = null)
	{
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members View");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$user = $this->Users->find()->where(['Users.unique_id' => $uniqueID])->contain(['UserDetails', 'FamilyMembers'])->first(); 
		//$user = $this->Users->get($id);
		$this->set(compact('user'));

	} */

	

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

	public function export(string $format = 'csv'){
	
        $users = $this->Users->find()
            ->where(['Users.type' => 2])
            ->order(['Users.created' => 'DESC'])
            ->contain(['UserDetails', 'FamilyMembers'])
            ->enableHydration(false)
            ->enableBufferedResults(false);
        //print_r($users); exit;

        $headers = ['unique_id','email','full_name','mobile','gender','dob','age','blood_group','gotra','upjati','marwad_gaon','state','district','sub_district','pincode','address','education','employment','aboutme','Family Members'];

        if (strtolower($format) === 'xlsx') {
            if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
                $this->Message('XLSX export requires phpoffice/phpspreadsheet. Falling back to CSV.', 1);
                $format = 'csv';
            }
        }  
        
        // XLSX path
        if (strtolower($format) === 'xlsx') {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $col = 1; $row = 1;
            $sheet->getStyle('A:Z')->getAlignment()->setWrapText(true);
            foreach (range('A', 'Z') as $columnID) {
                $sheet->getColumnDimension($columnID)->setAutoSize(true);
            }

            $sheet->getStyle('A1:Z1')->getFont()->setBold(true);
            $sheet->freezePane('A2');

            foreach ($headers as $h) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, $h);
                $col++;
            }

            //$sheet->getColumnDimension('U')->setWidth(60);   // your education column
            //$sheet->getColumnDimension('V')->setWidth(60);   // your documents column
            //$sheet->getColumnDimension('W')->setWidth(60);   // your recomendations column  
            //$sheet->getStyle('U')->getAlignment()->setWrapText(true);    
            //$sheet->getStyle('V')->getAlignment()->setWrapText(true);
            //$sheet->getStyle('W')->getAlignment()->setWrapText(true);      

            foreach ($users as $c) {
                $row++; $col = 1;
                //print_r($c); exit;                  
                $familymembers ='';                 

                if (!empty($c['family_members'])) {
                    $i = 1;
                    $lines = [];
                    foreach ($c['family_members'] as $fm) {

                        $lines[] =
                            $i . ") " .
                            ($fm['full_name'] ?? '').', '.
                            ($fm['reletion_with_family_head'] ?? '').', '.
                            ($fm['age'] ?? '').', '.
                            ($fm['education'] ?? '').', '.
                            ($fm['employment'] ?? '').', '.
                            ($fm['marital_full_name'] ?? '').'%, '.
                            ($fm['marital_gotra'] ?? '').', '.
                            ($fm['marital_upjati'] ?? '').', '.
							($fm['marital_full_address'] ?? '').', '.
							($fm['marital_city'] ?? '').', '.
							($fm['marital_state'] ?? '').', '.
							($fm['marital_mobile'] ?? '').', '.
							($fm['late_husband_wife'] ?? '').', '.
							($fm['blood_group'] ?? '').', '.
							($fm['present_address'] ?? '').', '.
							($fm['mobile'] ?? '').', '.
                            ($fm['phone_number'] ?? '');

                        $i++;
                    }

                    $familymembers = implode("\n", $lines);   // ✅ pure multiline text
                }
                
				
                foreach ([
                    (string)($c['unique_id'] ?? ''),
                    (string)($c['username'] ?? ''),
                    (string)($c['user_detail']['full_name'] ?? ''),
                    (string)($c['user_detail']['mobile'] ?? ''),
                    (string)($c['user_detail']['gender'] ?? ''),
                    (string)($c['user_detail']['dob'] ?? ''),
                    (string)($c['user_detail']['age'] ?? ''),
                    (string)($c['user_detail']['blood_group'] ?? ''),
                    (string)($c['user_detail']['gotra'] ?? ''),
                    (string)($c['user_detail']['upjati'] ?? ''),
                    (string)($c['user_detail']['marwad_gaon'] ?? ''),
                    (string)($c['user_detail']['state'] ?? ''),
                    (string)($c['user_detail']['district'] ?? ''),
                    (string)($c['user_detail']['sub_district'] ?? ''),
                    (string)($c['user_detail']['pincode'] ?? ''),
                    (string)($c['user_detail']['address'] ?? ''),
                    (string)($c['user_detail']['education'] ?? ''),
                    (string)($c['user_detail']['employment'] ?? ''),
                    (string)($c['user_detail']['aboutme'] ?? ''),                  
                    $familymembers,                 
                    
                ] as $val) {
                    //$sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, (string)$val);
                    $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row;

                    $sheet->setCellValue($cell, $val);
                    $sheet->getRowDimension($row)->setRowHeight(-1);    
                    $siteURL = Configure::read('SITEURL');
                    
                    /*if ($col == 1 && !empty($c['unique_id'])) {
                        $downloadurl = $siteURL.'scholarships/download/'.$c['unique_id'];
                        $sheet->getCell($cell)
                            ->getHyperlink()
                            ->setUrl($downloadurl);

                        // Optional blue link style
                        $sheet->getStyle($cell)->applyFromArray([
                            'font' => [
                                'color' => ['rgb' => '0000FF'],
                                'underline' => true,
                            ],
                        ]);
                    }*/
                    $col++;
                }
            }

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            ob_start();
            $writer->save('php://output');
            $xlsxData = ob_get_clean();
            $filename = 'parichaya_patra_' . date('Ymd_His') . '.xlsx';
            return $this->response
                ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
                ->withDownload($filename)
                ->withStringBody($xlsxData);
        }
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