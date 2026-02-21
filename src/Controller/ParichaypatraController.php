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
use Authentication\IdentityInterface;
use Cake\Event\EventInterface;
use Cake\Utility\Inflector;


class ParichaypatraController extends AppController{
	use MailerAwareTrait;
	//Declare properties explicitly
	protected \App\Model\Table\UsersTable $Users;
    protected \App\Model\Table\UserDetailsTable $UserDetails;
	protected \App\Model\Table\FamilyHeadsTable $FamilyHeads;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;

	public function initialize(): void{
		parent::initialize();
		$this->Users = $this->fetchTable('Users');
		$this->UserDetails = $this->fetchTable('UserDetails');
		$this->FamilyHeads = $this->fetchTable('FamilyHeads');
		$this->FamilyMembers = $this->fetchTable('FamilyMembers');
	}

	public function beforeFilter(EventInterface $event): void {
		parent::beforeFilter($event);
		$this->Authentication->addUnauthenticatedActions(['index','addEditFamilyHead','addEditFamilyMember','deleteFamilyMember', 'submit', 'clear','thankyou','download']);

	}

	public function index(){	
		$session = $this->request->getSession();	
		$this->set("pageTitle","Parichay Online Registration");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');				
		$familyHeadData = $session->read('FamilyHead');
		$familyMembersData = $session->read('FamilyMembers');
	}

	public function addEditFamilyHead($id=null){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Add Edit Family Head");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$getAuth = $this->Authentication->getIdentity();
		//$userID = $getAuth->get('id'); //echo $userID; exit;

		$familyhead = $this->FamilyHeads->newEmptyEntity();

		if($this->request->is('post','put')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data)) {
				$tempID=time();				
				// Read existing family head from session
				if ($session->check('FamilyHead')) {
					$session->delete('FamilyHead');
				}
				// Write updated array back to session
				$session->write('FamilyHead', $data);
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

	public function addEditFamilyMember($id=null){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Add Edit Family Head");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$getAuth = $this->Authentication->getIdentity();
		//$userID = $getAuth->get('id'); //echo $userID; exit;

		$familymember = $this->FamilyMembers->newEmptyEntity();

		if($this->request->is('post','put')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data)) {
				// Read existing members
				$familyMembers = $session->read('FamilyMembers') ?? [];
				/* EDIT MEMBER */
				if (!empty($id)){
					// if member exists → replace it
					if ($session->check("FamilyMembers.$id")) {
						$familyMembers[$id] = $data;
					}
				}
				/* ADD NEW MEMBER */
				else {
					// temp unique id (better than time())
					$tempID = uniqid();
					$familyMembers[$tempID] = $data;
				}

				// save back
				$session->write('FamilyMembers', $familyMembers);
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'Family Head saved successfully.'
						]));
				}
			}
			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('familymember','id'));
	}

	public function deleteFamilyMember($id){		
		$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		$session = $this->request->getSession();
		try {
			// Read existing members
			$familyMembers = $session->read('FamilyMembers') ?? [];			
			if (!empty($id)){
				// if member exists → delete it from session
				if ($session->check("FamilyMembers.$id")) {
					$session->delete("FamilyMembers.$id");
					return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'Family Member deleted successfully'
					]));
				}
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


	public function submit(){	
		//Configure::write('debug', 2);
		$this->set("pageTitle","Submit Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
		$familyHeadData    = $session->read('FamilyHead');
		$familyMembersData = $session->read('FamilyMembers');

		if (!empty($familyHeadData) && !empty($familyMembersData)) {
			// create empty entity FIRST
			$familyHead = $this->FamilyHeads->newEmptyEntity();
			// merge members into main data
			$familyHeadData['family_members'] = array_values($familyMembersData);
			// now patch array INTO entity
			$familyHead = $this->FamilyHeads->patchEntity(
				$familyHead,
				$familyHeadData,
				['associated' => ['FamilyMembers']]
			);
			$familyHead->is_deleted = 0;
			if ($this->FamilyHeads->save($familyHead)) {
				$session->delete('FamilyHead');
				$session->delete('FamilyMembers');
				$session->write('Parichay.unique_id', $familyHead->unique_id);
				// Send Email Notification to Member and Admin
				try {
					$this->getMailer('User')->send('parichay', [$familyHead]); 
					$this->getMailer('User')->send('parichaytoadmin', [$familyHead]);
				} catch (\Exception $e) {					
					//$this->Message('आपका परिचय पत्र सफलतापूर्वक सहेजा नही जा सका है. कृपया फिर से कोशिश किजीये.', 0);
				}
				$msg = 'आपका परिचय पत्र सफलतापूर्वक प्राप्त हो गया है.';
				$this->Message($msg);
				return $this->redirect(['action' => 'thankyou']);
			} else {
				$this->Message('आपका परिचय पत्र सफलतापूर्वक सहेजा नही जा सका है. कृपया फिर से कोशिश किजीये.', 0);
			}
		} else {
			$this->Message('आपका परिचय पत्र सफलतापूर्वक सहेजा नही जा सका है. कृपया फिर से कोशिश किजीये.', 0);
		}
		
	}

	public function clear(){	
		$this->set("pageTitle","Submit Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
        $session->delete('FamilyHead');
		$session->delete('FamilyMembers');
		$session->delete('Parichay');
		$this->Message('परिचय पत्र सफलतापूर्वक साफ़ (हटाया) कर दिया गया है।');		
		return $this->redirect(['action' => 'index']);			
	}

	public function thankyou(){
		$this->set("pageTitle","Thank You");
		$this->set('menu', 'thankyou');
	}

	public function download($uniqueID=null){
		
		//Configure::write('debug', 2);
		$this->autoRender = false;
		//echo 'downloadparichaypatra'; exit; 
		$this->set("pageTitle","Download Parichay Patra");
		$this->set('menu', 'parichay');
		$this->set('submenu', 'parichay-online-registration');
		$session = $this->request->getSession();
        $userData = $session->read('Parichay');
		if(isset($userData['unique_id']) && $userData['unique_id'] !=''){
			$uniqueID = $userData['unique_id'];
		}		
		$user = $this->FamilyHeads->find()->where(['FamilyHeads.unique_id' => $uniqueID])->contain(['FamilyMembers'])->first(); 
		//print_r($user); exit;
		$marital_titles = Configure::read('marital_titles'); //print_r($marital_titles);
		// Include mpdf vendor for pdf generation
		require_once(ROOT.DS.'vendor'.DS.'mpdf'.DS.'mpdf'.DS.'src'.DS.'Mpdf.php');
		
		//$img_url =  Router::url($img,true); //echo $img_url; exit;
		$logo = WWW_ROOT.'/img/logo-main.png';
		$summary='<h2 style="font-family:notodev;" align="center">परिचय पत्र - <strong>'.$user->unique_id.' </strong></h2><br>';
		$dobUser = $user->dob->format('l, d F Y');
		$summary .= '<table style=" width: 100%; margin-bottom: 20px; padding: 8px; background: #EEEEEE; border-left: 4px solid rgb(2, 39, 54); ">';
		$summary .= '<tr> 
		 	<td><b>परिवार के मुख्य व्यक्ती का नाम</b> - '.trim($user->full_name).' </td>
			<td><b>ई-मेल</b> - '.trim($user->email).'</td> 
			</tr>';
		$summary .= '<tr> 
		 	<td><b>मोबाईल नंबर</b> - '.trim($user->mobile).' </td>
			<td>'.trim($user->gender).', <b>रक्त समूह</b> - '.trim($user->blood_group).'</td> 
			</tr>';

		$summary .= '<tr> 
		 	<td><b>आयु</b> - '.trim($user->age).' </td>
			<td><b>जन्म तिथि</b> - '.trim($dobUser).'</td> 
			</tr>';
			
		$summary .= '<tr> 		 	
			<td><b>गोत्र</b> - '.trim($user->gotra).', <b>उपजाती </b> - '.trim($user->upjati).' </td> 
			<td><b>राजस्थान  का  मूल गाव</b> - '.trim($user->marwad_gaon).' </td>
			</tr>';
		$summary .= '<tr> 
		 	
			<td><b>राज्य</b> - '.trim($user->state).', <b>जिला </b> - '.trim($user->district).' </td> 
			<td><b>तहसील/तालुका/प्रखंड</b> - '.trim($user->sub_district).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td><b>पिन कोड (डाक-कोड)</b> - '.trim($user->pincode).' </td> 
			<td><b>पूर्ण डाक पता</b> - '.trim($user->address).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td><b>शिक्षा</b> - '.trim($user->education).' </td> 
			<td><b>रोज़गार / व्यवसाय विवरण</b> - '.trim($user->employment).' </td>
			</tr>';
		$summary .= '<tr> 		 	
			<td colspan="2"><b>व्यक्तित्व के बारे में </b> - '.trim($user->aboutme).' </td> 			
			</tr>';

		$summary .= '<tr> 
		 	<td>&nbsp;</td> 
			<td>&nbsp;</td> 
			</tr>';
		$summary .= '</table>';

		$summary .='<h4 align="center">परिवार के सदस्य</h4><br>';

		if(isset($user->family_members) && !empty($user->family_members)){
			$summary .= '<table class="TFamilytable" style="">';
			$summary .= '<thead><tr> 
		 				<th width="10%">परिवार प्रमुख से संबंध</th>
						<th width="40%">नाम, अन्य जानकारी</th> 						
						<th width="10%">वैवाहिक स्थिति	</th> 
						<th width="40%">वैवाहिक विवरण</th> 
						
						</tr></thead>'; 
			$summary .= '<tbody>';
			foreach($user->family_members as $fmember){
				$relation = $fmember->reletion_with_family_head;
				$dob = $fmember->dob ? $fmember->dob->format('l, d F Y') : '';
				$summary .= '<tr>';
				$summary .= ' <td valign="top">'.trim($relation).'</td>';
				$summary .= '<td>
				<b>नाम</b> - '.trim($fmember->full_name).' <br>
				'.$fmember->gender.', <b>आयु</b> - '.$fmember->age.', <b>रक्त समूह</b> - '.trim($fmember->blood_group).'<br>
				<b>जन्म तिथि</b> - '.$dob.',<br>
				<b>उच्च शिक्षा</b> - '.trim($fmember->education).',<br>
				<b>रोज़गार/व्यवसाय</b> - '.trim($fmember->employment).' <br>
				<b>वर्तमान पता</b> - '.trim($fmember->present_address).' <br>
				<b>व्यक्तित्व के बारे में</b> - '.trim($fmember->aboutme).'
				</td>';
				$summary .='<td>'.trim($fmember->marital_status).' </td>';
				$summary .='<td>';
				if($fmember->marital_status=='विवाहित'){
					$title_1 = $marital_titles[$relation]['title_1'];
					$title_2 = $marital_titles[$relation]['title_2'];
					$summary .= '
					<b>'.$title_1.'</b> - '.trim($fmember->marital_full_name).' <br>
					<b>'.$title_2.'</b> - '.trim($fmember->marital_full_address).' <br>
					<b>गोत्र</b> - '.trim($fmember->marital_gotra).', <b>उपजाती</b> - '.trim($fmember->marital_upjati).' <br>
					<b>नगर/शहर</b> - '.trim($fmember->marital_city).' <br>
					<b>राज्य</b> - '.trim($fmember->marital_state).' <br>
					<b>मोबाईल नंबर</b> - '.trim($fmember->marital_mobile).' <br>
					
					';
				}

				if($fmember->marital_status=='अन्य(विधवा/विधुर)'){
					$summary .= '<b>स्वर्गवासी पती/पत्नी का नाम </b> <br> '.trim($fmember->late_husband_wife);
				}

				$summary .='</td>';

				$summary .= '</tr>';
			}
			$summary .= '</tbody>';
			$summary .= '</table>';
		}

		$summary .=' <p> आपका परिचय पत्र सफलतापूर्वक प्राप्त हो गया है। आपका सदस्य पहचान क्रमांक <strong>'.$user->unique_id.' </strong> है। कृपया इसे संभालकर रखें। हमारी टीम आपके द्वारा भेजी गई जानकारी की समीक्षा करेगी और शीघ्र ही आपसे संपर्क करेगी।.<br> यदि आपके कोई प्रश्न हों, तो कृपया हमसे संपर्क करने में संकोच न करें । </p> <p>परिचय पत्र की जानकारी में सुधार के लिए <strong>एडमिन से संपर्क करें</strong>।<br> संपर्क नंबर: <strong>'.Configure::read('ADMIN_CONTACT').'</strong> <br> संपर्क ई-मेल : <strong>'.Configure::read('SERVER_ADMIN').'</strong> </p> ';
		
		$html = '';
		$string = trim(file_get_contents(WWW_ROOT.'pdftemplates/parichay-patra.html'));
		//echo $string; exit;
		$needles = array('{logo}','{summary}');
		$replacements = array($logo,$summary);
		$html = str_replace($needles, $replacements, $string);
		
		$pdfFilename = 'Parichay-Patra-'.$uniqueID.'.pdf';
		//$mpdf = new \Mpdf\Mpdf();
		//$mpdf = new \Mpdf\Mpdf(['c','A4','','' ,'margin_left' => 10, 'margin_right' => 10, 'margin_top' => 5, 'margin_bottom' => 20, 'margin_header' => 5, 'margin_footer' => 10]);
		$defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
		$fontDirs = $defaultConfig['fontDir'];

		$defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
		$fontData = $defaultFontConfig['fontdata'];
		
		$mpdf = new \Mpdf\Mpdf([
			'mode' => 'utf-8', 
			'format' => 'A4',
			'margin_left' => 10,
			'margin_right' => 10,
			'margin_top' => 5,
			'margin_bottom' => 20,
			'margin_header' => 5,
			'margin_footer' => 10,
			'tempDir' => TMP . 'mpdf',  // Use CakePHP's writable tmp folder
			'fontDir' => array_merge($fontDirs, [WWW_ROOT.'font/Noto_Sans_Devanagari/static/']),
			'fontdata' => $fontData + [
				'notodev' => [
					'R' => 'NotoSansDevanagari-Regular.ttf',
					'B' => 'NotoSansDevanagari-Bold.ttf',
					// You can add 'B', 'I', 'BI' if needed
				]
			],
			'default_font' => 'notodev' // Use it as the default font
		]);
		$mpdf->SetProtection(array('print'));
		$mpdf->SetTitle($user->full_name);
		$mpdf->SetAuthor($user->full_name);
		$mpdf->SetWatermarkText("पालीवाल सेवा मंडल");
		$mpdf->showWatermarkText = true;
		//$mpdf->watermark_font = 'DejaVuSansCondensed';
		$mpdf->watermark_font = 'notodev';
		$mpdf->watermarkTextAlpha = 0.05;
		$mpdf->SetDisplayMode('fullpage');
		$mpdf->autoScriptToLang = true;
		$mpdf->autoLangToFont = true;
		$mpdf->WriteHTML($html);
		
		$mpdf->Output($pdfFilename,'D');
			
		
	}
	


}



?>