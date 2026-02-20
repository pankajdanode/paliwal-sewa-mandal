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

class FamilyHeadsController extends AppController
{
	use MailerAwareTrait;
	
	//protected \App\Model\Table\FamilyHeadsTable $FamilyHeads;
	protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	protected \App\Model\Table\NewsTable $News;

	public function initialize(): void
	{
		parent::initialize();		
		//$this->FamilyHeads = $this->fetchTable('FamilyHeads');
		$this->FamilyMembers = $this->fetchTable('FamilyMembers');
		//$this->viewBuilder()->setLayout('admin'); 
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['add','edit','addFamilyMember','editFamilyMember']);

	}

	

	public function index(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Parichay Patras");
		$this->set('menu', 'familyheads');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->FamilyHeads->find()
			->where(['FamilyHeads.is_deleted' => 0]) // join user_details
			//->contain(['FamilyMembers']) // join user_details
			->order(['FamilyHeads.created' => 'DESC']);

		if (!empty($search)) {
			$query->where([
				'OR' => [
					'FamilyHeads.full_name LIKE' => '%' . $search . '%',
					'FamilyHeads.email LIKE' => '%' . $search . '%',
					'FamilyHeads.mobile LIKE' => '%' . $search . '%',
					'FamilyHeads.gotra LIKE' => '%' . $search . '%',
					'FamilyHeads.upjati LIKE' => '%' . $search . '%',
					//'FamilyMembers.upjati LIKE' => '%' . $search . '%',

				]
			]);
		}

		$familyheads = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['FamilyHeads.id', 'FamilyHeads.unique_id', 'FamilyHeads.full_name', 'FamilyHeads.email', 'FamilyHeads.mobile', 'FamilyHeads.gotra', 'FamilyHeads.upjati', 'FamilyHeads.created', 'FamilyHeads.modified']
		]);

		$this->set(compact('familyheads', 'search'));

	}
	

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$familyhead = $this->FamilyHeads->newEmptyEntity();

		if($this->request->is('post')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['dob']);
					if($dob){
						$data['dob'] = $dob->format('Y-m-d');
					}
			}
			//print_r($data); exit;
			$flag=true;
			$msg='';

			$familyhead = $this->FamilyHeads->patchEntity($familyhead, $data);
			$familyhead->created_by_id = $userID;
			$familyhead->is_deleted = 0;

			if ($this->FamilyHeads->save($familyhead)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Head added successfully.'
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('familyhead'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		//$familyhead = $this->FamilyHeads->newEmptyEntity();
		$familyhead = $this->FamilyHeads->find()->where(['FamilyHeads.id' => $id])->contain(['FamilyMembers'])->first();

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['dob']);
					if($dob){
						$data['dob'] = $dob->format('Y-m-d');
					}
			}
			//print_r($data); exit;
			$flag=true;
			$msg='';

			$familyhead = $this->FamilyHeads->patchEntity($familyhead, $data);
			//$familyhead->created_by_id = $userID;
			//$familyhead->is_deleted = 0;

			if ($this->FamilyHeads->save($familyhead)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Head updated successfully.'
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('familyhead'));
	}

	

	public function view($headID=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Details");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$user = $this->Users->get($id);
		//$familyHead = $this->FamilyHeads->find()->where(['FamilyHeads.id' => $headID])->contain(['FamilyMembers'])->first();	
		$familyHead = $this->FamilyHeads
		->find()
		->where(['FamilyHeads.id' => $headID])
		->contain([
			'FamilyMembers' => function ($q) {
				return $q->where(['FamilyMembers.is_deleted' => 0]);
			}
		])
		->first();
		// IMPORTANT for modal		
		$this->set(compact('familyHead'));
	}

	public function delete($id){
		$this->request->allowMethod(['post', 'delete', 'ajax']);

		$this->autoRender = false; // VERY IMPORTANT

		try {

			$familyhead = $this->FamilyHeads->get($id);

			$familyhead->is_deleted = 1;

			if ($this->FamilyHeads->save($familyhead)) {

				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Family deleted successfully'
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


	/* Family Member Funcations START */ 

	public function addFamilyMember($familyHeadID=null){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$familyhead = $this->FamilyHeads->find()->where(['FamilyHeads.id' => $familyHeadID])->first();

		$familymember = $this->FamilyMembers->newEmptyEntity();

		if($this->request->is('post')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['dob']);
					if($dob){
						$data['dob'] = $dob->format('Y-m-d');
					}
			}
			//print_r($data); exit;
			$flag=true;
			$msg='';

			$familymember = $this->FamilyMembers->patchEntity($familymember, $data);
			$familymember->family_head_id = $familyHeadID;
			//$familymember->created_by_id = $userID;
			$familymember->is_deleted = 0;

			if ($this->FamilyMembers->save($familymember)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Member added successfully.'
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('familymember','familyhead'));
	}

	public function editFamilyMember($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');

		//$familyhead = $this->FamilyHeads->newEmptyEntity();
		$familymember = $this->FamilyMembers->find()->where(['FamilyMembers.id' => $id])->first();

		$familyhead = $this->FamilyHeads->find()->where(['FamilyHeads.id' => $familymember->family_head_id])->first();

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data['dob'])) {
					$dob = \DateTime::createFromFormat('d-m-Y', $data['dob']);
					if($dob){
						$data['dob'] = $dob->format('Y-m-d');
					}
			}
			//print_r($data); exit;
			$flag=true;
			$msg='';

			$familymember = $this->FamilyHeads->patchEntity($familymember, $data);
			//$familymember->created_by_id = $userID;
			//$familymember->is_deleted = 0;

			if ($this->FamilyMembers->save($familymember)) {
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Member updated successfully.'
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('familymember','familyhead'));
	}

	

	public function viewFamilyMember($id=null){
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Details");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$user = $this->Users->get($id);
		$FamilyMembers = $this->FamilyMembers->find()->where(['FamilyMembers.id' => $id])->first();	
		// IMPORTANT for modal		
		$this->set(compact('FamilyMembers'));
	}

	public function deleteFamilyMember($id){
		$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		try {
			$familyMember = $this->FamilyMembers->get($id);
			$familyMember->is_deleted = 1;
			if ($this->FamilyMembers->save($familyMember)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Family deleted successfully'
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

	/* Family Member Funcations END */ 
	

	public function export(string $format = 'csv'){
	
        $familyhead = $this->FamilyHeads->find()
            ->where(['FamilyHeads.is_deleted' => 0])
            ->order(['FamilyHeads.created' => 'DESC'])
            ->contain(['FamilyMembers'])
            ->enableHydration(false)
            ->enableBufferedResults(false);
        //print_r($familyhead); exit;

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

            foreach ($familyhead as $c) {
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
                    (string)($c['email'] ?? ''),
                    (string)($c['full_name'] ?? ''),
                    (string)($c['mobile'] ?? ''),
                    (string)($c['gender'] ?? ''),
                    (string)($c['dob'] ?? ''),
                    (string)($c['age'] ?? ''),
                    (string)($c['blood_group'] ?? ''),
                    (string)($c['gotra'] ?? ''),
                    (string)($c['upjati'] ?? ''),
                    (string)($c['marwad_gaon'] ?? ''),
                    (string)($c['state'] ?? ''),
                    (string)($c['district'] ?? ''),
                    (string)($c['sub_district'] ?? ''),
                    (string)($c['pincode'] ?? ''),
                    (string)($c['address'] ?? ''),
                    (string)($c['education'] ?? ''),
                    (string)($c['employment'] ?? ''),
                    (string)($c['aboutme'] ?? ''),                  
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

	

}





?>