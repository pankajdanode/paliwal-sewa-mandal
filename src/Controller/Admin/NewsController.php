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
use Cake\I18n\Date;
//use Cake\I18n\FrozenDate;
use Cake\Http\Client;
use Cake\I18n\FrozenTime;

use App\Model\Table\NewsImagesTable;

class NewsController extends AppController
{

    protected NewsImagesTable $NewsImages;

    public function initialize(): void
	{
		parent::initialize();
		
		$this->NewsImages = $this->fetchTable('NewsImages');
	}

	public function beforeFilter(EventInterface $event): void
	{
		parent::beforeFilter($event);

	}

    public function index()
    {
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members");
		$this->set('menu', 'manage');
		$this->set('submenu', 'newsmedia');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

		$query = $this->News->find()			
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

		$this->set(compact('news', 'search'));

	}

	public function add(){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$news = $this->News->newEmptyEntity();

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
				
				// Picture upload START
               	$uploadedFiles = $data['files'];
                //print_r($uploadedFiles); exit; //echo '<br>';
                $dirTemp = WWW_ROOT.'uploads'.DS.'temp';
                if(!is_dir(dirname($dirTemp))) {
                    mkdir(dirname($dirTemp), 0755, true);
                }
                $dirNews = WWW_ROOT.'uploads'.DS.'news';
                if(!is_dir(dirname($dirNews))) {
                    mkdir(dirname($dirNews), 0755, true);
                }
                $savedFiles = [];
				//$markasmain = $data['markasmain']; //echo $markasmain.' </br> ';
				$markasmain = isset($data['markasmain']) && !empty($data['markasmain']) ? $data['markasmain'] : 1;
				//$markasmain = 1;
					
                foreach ($uploadedFiles as $index => $file) {
                    //print_r($file);
					//echo $index.' - '; //exit;
					$isMain=0;
					if($markasmain==$index){
						$isMain=1;							
					}
					//echo $isMain.'</br>';
                    if($file && !$file->getError()) {
                        $microTime = microtime(true);
                        $microTimeFormatted = sprintf('%.6f', $microTime); // e.g., 1721208811.123456
                        $timestamp = str_replace('.', '', $microTimeFormatted); // e.g., 1721208811123456
                        $originalName = $file->getClientFilename();
                        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                        $filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
                        $fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
                        $fileType = $file->getClientMediaType();
                        $fileSize = $file->getSize();
                        $file->moveTo($dirTemp.DS.$filename);			
                        $savedFiles[] = ['public_url'=>$originalName,'original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize, 'is_main'=>$isMain];	
                    }
                        
                }

				
                //print_r($savedFiles); exit;
                // Picture upload END

				//print_r($data); exit;
				$news = $this->News->patchEntity($news, $data);				
				$news->is_active = 1;	
				if ($this->News->save($news)) {
					//print_r($news); exit;	
                    $newsID = $news->id;
                    if(!empty($savedFiles)) {
						//print_r($savedFiles); exit;						
						foreach($savedFiles as $savedFile){
							$filename = $savedFile['file_name'];
							$sourcePath = $dirTemp.DS.$filename ;
							$targetPath = $dirNews.DS.$filename;
							if(file_exists($sourcePath)){
								//mkdir($targetDir, 0775, true);
								if(copy($sourcePath, $targetPath)) {
									$newsimages = $this->NewsImages->newEmptyEntity(); // adjust for your model association
									$newsimages->news_id = $newsID; // If applicable
									$newsimages->public_url = $savedFile['original_file_name'];
									$newsimages->original_file_name = $savedFile['original_file_name'];
									$newsimages->file_name = $savedFile['file_name'];
									$newsimages->file_type = $savedFile['file_type'];
									$newsimages->file_title = $savedFile['file_title'];
									$newsimages->file_size = $savedFile['file_size'];
									$newsimages->is_main = $savedFile['is_main'];
								
									$this->NewsImages->save($newsimages);
									unlink($sourcePath); // Delete original
								}
								
							}
						}					
					}

					$msg = 'News has been created successfully.';
					$this->Message($msg);
					if ($this->request->is('ajax')) {
						return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'News has been added successfully.'
							]));
					}
				}
				$this->response = $this->response->withStatus(422);
				//$msg = 'News could not been created successfully. Please try again.';
				//$this->Message($msg,0);			
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('news'));
	}

	public function edit($id=null){		
		$session = $this->request->getSession();
		$this->set("pageTitle", "News Edit");
		$this->set('menu', 'news');
		$this->set('submenu', 'news');

		//$news = $this->News->newEmptyEntity();
		$news = $this->News->find()->where(['News.id' => $id])->contain(['NewsImages'])->first();

		if ($this->request->is(['patch', 'post', 'put'])) {
			$data = $this->request->getData();
			//print_r($data); exit;
			if (!empty($data['event_date'])) {
					$event_date = \DateTime::createFromFormat('d-m-Y', $data['event_date']);
					if ($event_date) {
						// Convert to CakePHP FrozenDate
						$data['event_date'] = new Date($event_date->format('Y-m-d'));
						//$data['event_date'] = new FrozenDate($event_date->format('Y-m-d'));
					}
			}
			//print_r($data); exit;
			$flag=true;
			$msg='';

			$news = $this->News->patchEntity($news, $data);
			//$news->created_by_id = $userID;
			//$news->is_deleted = 0;

			if ($this->News->save($news)) {
				$msg = 'News has been updated successfully.';
				$this->Message($msg);
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
						->withStringBody(json_encode([
							'status' => 'success',
							'message' => 'News updated successfully.'
						]));
				}
			}

			$this->response = $this->response->withStatus(422);
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('news'));
	}

	

	public function view($newsID=null){	
		$this->viewBuilder()->setLayout('ajax');
		$session = $this->request->getSession();
		$this->set("pageTitle", "Family Head Details");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		//$user = $this->Users->get($id);
		//$news = $this->News->find()->where(['News.id' => $newsID])->contain(['NewsImages'])->first();	
		$news = $this->News
		->find()
		->where(['News.id' => $newsID])
		->contain(['NewsImages'])
		->first();
		// IMPORTANT for modal		
		$this->set(compact('news'));
	}

	public function delete($id){
		$this->request->allowMethod(['post', 'delete', 'ajax']);

		$this->autoRender = false; // VERY IMPORTANT

		try {

			$news = $this->News->get($id);
			$news->deleted_at = FrozenTime::now();

			if ($this->News->save($news)) {
				//$msg = 'News has been updated successfully.';
				//$this->Message($msg);

				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'News deleted successfully'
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


	/* Add News Images START */ 

	public function addImages($newsID=null){
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members Edit");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;

		$news = $this->News->newEmptyEntity();

		if($this->request->is('post')){
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';				
				
				// Picture upload START
               	$uploadedFiles = $data['files'];
                //print_r($uploadedFiles); exit; //echo '<br>';
                $dirTemp = WWW_ROOT.'uploads'.DS.'temp';
                if(!is_dir(dirname($dirTemp))) {
                    mkdir(dirname($dirTemp), 0755, true);
                }
                $dirNews = WWW_ROOT.'uploads'.DS.'news';
                if(!is_dir(dirname($dirNews))) {
                    mkdir(dirname($dirNews), 0755, true);
                }
                $savedFiles = [];
				//$markasmain = $data['markasmain']; //echo $markasmain.' </br> ';
				$markasmain = isset($data['markasmain']) && !empty($data['markasmain']) ? $data['markasmain'] : 1;
				//$markasmain = 1;
					
                foreach ($uploadedFiles as $index => $file) {
                    //print_r($file);
					//echo $index.' - '; //exit;
					$isMain=0;
					if($markasmain==$index){
						$isMain=1;							
					}
					//echo $isMain.'</br>';
                    if($file && !$file->getError()) {
                        $microTime = microtime(true);
                        $microTimeFormatted = sprintf('%.6f', $microTime); // e.g., 1721208811.123456
                        $timestamp = str_replace('.', '', $microTimeFormatted); // e.g., 1721208811123456
                        $originalName = $file->getClientFilename();
                        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                        $filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
                        $fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
                        $fileType = $file->getClientMediaType();
                        $fileSize = $file->getSize();
                        $file->moveTo($dirTemp.DS.$filename);			
                        $savedFiles[] = ['public_url'=>$originalName,'original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize, 'is_main'=>$isMain];	
                    }
                        
                }

				
                //print_r($savedFiles); exit;
               
                if(!empty($savedFiles)) {
					//print_r($savedFiles); exit;						
					foreach($savedFiles as $savedFile){
						$filename = $savedFile['file_name'];
						$sourcePath = $dirTemp.DS.$filename ;
						$targetPath = $dirNews.DS.$filename;
						if(file_exists($sourcePath)){
							//mkdir($targetDir, 0775, true);
							if(copy($sourcePath, $targetPath)) {
								$newsimages = $this->NewsImages->newEmptyEntity(); // adjust for your model association
								$newsimages->news_id = $newsID; // If applicable
								$newsimages->public_url = $savedFile['original_file_name'];
								$newsimages->original_file_name = $savedFile['original_file_name'];
								$newsimages->file_name = $savedFile['file_name'];
								$newsimages->file_type = $savedFile['file_type'];
								$newsimages->file_title = $savedFile['file_title'];
								$newsimages->file_size = $savedFile['file_size'];
								$newsimages->is_main = $savedFile['is_main'];
								
								$this->NewsImages->save($newsimages);
								unlink($sourcePath); // Delete original
							}
								
						}
					}					
				}

				$msg = 'News Images been added successfully.';
				$this->Message($msg);
				if ($this->request->is('ajax')) {
					return $this->response->withType('application/json')
							->withStringBody(json_encode([
								'status' => 'success',
								'message' => 'News Images been added successfully.'
							]));
				}
				
				$this->response = $this->response->withStatus(422);
				//$msg = 'News could not been created successfully. Please try again.';
				//$this->Message($msg,0);			
			}			
		}

		// IMPORTANT for modal
		$this->viewBuilder()->setLayout('ajax');
		$this->set(compact('news'));
	}


	public function deleteFamilyMember($id){
		$this->request->allowMethod(['post', 'delete', 'ajax']);
		$this->autoRender = false; // VERY IMPORTANT
		try {
			$newsImages = $this->News->get($id);
			$newsImages->is_deleted = 1;
			if ($this->News->save($newsImages)) {
				return $this->response
					->withType('application/json')
					->withStringBody(json_encode([
						'status' => 'success',
						'message' => 'News deleted successfully'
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

	/* public function view($newsid = null){
		if (!$newsid) {
            throw new NotFoundException('Invalid News ID');
        }
		$session = $this->request->getSession();
		$this->set("pageTitle", "Members");
		$this->set('menu', 'manage');
		$this->set('submenu', 'newsmedia');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$news = $this->News->get($newsid,['contain' => ['NewsImages']]); 
		$news = $this->News->get($newsid, contain: ['NewsImages']);
		//print_r($news); exit;
		$this->set(compact('news'));

	}

     public function add(){
		$session = $this->request->getSession();	
		$this->set("pageTitle","Events");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		
		//$this->loadModel('Users'); // load the model
		$news = $this->News->newEmptyEntity();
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
				
				// Picture upload START
                $uploadedFiles = $data['files'];
                //print_r($uploadedFiles); exit; //echo '<br>';
                $dirTemp = WWW_ROOT.'uploads'.DS.'temp';
                if(!is_dir(dirname($dirTemp))) {
                    mkdir(dirname($dirTemp), 0755, true);
                }
                $dirNews = WWW_ROOT.'uploads'.DS.'news';
                if(!is_dir(dirname($dirNews))) {
                    mkdir(dirname($dirNews), 0755, true);
                }
                $savedFiles = [];
				$markasmain = $data['markasmain']; //echo $markasmain.' </br> ';
					
                foreach ($uploadedFiles as $index => $file) {
                    //print_r($file);
					//echo $index.' - '; //exit;
					$isMain=0;
					if($markasmain==$index){
						$isMain=1;							
					}
					//echo $isMain.'</br>';
                    if($file && !$file->getError()) {
                        $microTime = microtime(true);
                        $microTimeFormatted = sprintf('%.6f', $microTime); // e.g., 1721208811.123456
                        $timestamp = str_replace('.', '', $microTimeFormatted); // e.g., 1721208811123456
                        $originalName = $file->getClientFilename();
                        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                        $filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
                        $fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
                        $fileType = $file->getClientMediaType();
                        $fileSize = $file->getSize();
                        $file->moveTo($dirTemp.DS.$filename);			
                        $savedFiles[] = ['original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize, 'is_main'=>$isMain];	
                    }
                        
                }
                //print_r($savedFiles); exit;

                // Picture upload END

				//print_r($data); exit;
				$news = $this->News->patchEntity($news, $data);				
				$news->is_active = 1;	
				if ($this->News->save($news)) {
					//print_r($news); exit;	
                    $newsID = $news->id;
                    if(!empty($savedFiles)) {
						//print_r($savedFiles); exit;						
						foreach($savedFiles as $savedFile){
							$filename = $savedFile['file_name'];
							$sourcePath = $dirTemp.DS.$filename ;
							$targetPath = $dirNews.DS.$filename;
							if(file_exists($sourcePath)){
								//mkdir($targetDir, 0775, true);
								if(copy($sourcePath, $targetPath)) {
									$newsimages = $this->NewsImages->newEmptyEntity(); // adjust for your model association
									$newsimages->news_id = $newsID; // If applicable
									$newsimages->original_file_name = $savedFile['original_file_name'];
									$newsimages->file_name = $savedFile['file_name'];
									$newsimages->file_type = $savedFile['file_type'];
									$newsimages->file_title = $savedFile['file_title'];
									$newsimages->file_size = $savedFile['file_size'];
									$newsimages->is_main = $savedFile['is_main'];
								
									$this->NewsImages->save($newsimages);
									unlink($sourcePath); // Delete original
								}
								
							}
						}					
					}

					$msg = 'News has been created successfully.';
					$this->Message($msg);
					return $this->redirect(['action' => 'index']);
				}
				$msg = 'News could not been created successfully. Please try again.';
				$this->Message($msg,0);			
			}
			$msg = 'News could not been created successfully. Please try again.';
			$this->Message($msg,0);
		}
		$this->set(compact('news'));
	} 


    public function edit($id = null){
        $news = $this->News->get($id);
		if($this->request->is('put')){
			$data = $this->request->getData();
			$event_date = \DateTime::createFromFormat('d-m-Y', $data['event_date']);
			if($event_date) {
				// Convert to CakePHP FrozenDate
				$data['event_date'] = new Date($event_date->format('Y-m-d'));
				//$data['event_date'] = new FrozenDate($event_date->format('Y-m-d'));
			}
			$news = $this->News->patchEntity($news, $data);
			if ($this->News->save($news)) {
				$this->Message('News has been updated successfully.');
			} else {
				$this->Message('News could not been updated successfully.',0);
			}
			return $this->redirect(['action' => 'index', $id]);
		}
        $this->set(compact('news')); 
		  
    }

    
    public function delete($id = null){        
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
    }

	// News Images START
	public function addimages($newsID=null){
		//echo $newsID; exit;
		$session = $this->request->getSession();	
		$this->set("pageTitle","Events");
		$this->set('menu', 'events');
		$this->set('submenu', 'events');
		
		//$this->loadModel('Users'); // load the model
		$news = $this->News->get($newsID);
		if($this->request->is('put')){
			//echo 'In Post'; exit;
			$data = $this->request->getData();
			//print_r($data); exit;
			if(!empty($data)) {
				$flag=true;
				$msg='';
				// Picture upload START
                $uploadedFiles = $data['files'];
                //print_r($uploadedFiles); exit; //echo '<br>';
                $dirTemp = WWW_ROOT.'uploads'.DS.'temp';
                if(!is_dir(dirname($dirTemp))) {
                    mkdir(dirname($dirTemp), 0755, true);
                }
                $dirNews = WWW_ROOT.'uploads'.DS.'news';
                if(!is_dir(dirname($dirNews))) {
                    mkdir(dirname($dirNews), 0755, true);
                }
                $savedFiles = [];
					
                foreach ($uploadedFiles as $index => $file) {
                    //print_r($file);		
					
                    if($file && !$file->getError()) {
                        $microTime = microtime(true);
                        $microTimeFormatted = sprintf('%.6f', $microTime); // e.g., 1721208811.123456
                        $timestamp = str_replace('.', '', $microTimeFormatted); // e.g., 1721208811123456
                        $originalName = $file->getClientFilename();
                        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $originalName);
                        $filename = $timestamp . '_' . uniqid() . '_' . $safeName;						
                        $fileTitle = pathinfo($originalName, PATHINFO_FILENAME);
                        $fileType = $file->getClientMediaType();
                        $fileSize = $file->getSize();
                        $file->moveTo($dirTemp.DS.$filename);			
                        $savedFiles[] = ['original_file_name'=>$originalName,'file_name'=>$filename,'file_type'=>$fileType,'file_title'=>$fileTitle,'file_size'=>$fileSize];	
                    }
                        
                }
                //print_r($savedFiles); exit;

                // Picture upload END				
				
                    
				if(!empty($savedFiles)) {
					//print_r($savedFiles); exit;						
					foreach($savedFiles as $savedFile){
						$filename = $savedFile['file_name'];
						$sourcePath = $dirTemp.DS.$filename ;
						$targetPath = $dirNews.DS.$filename;
						if(file_exists($sourcePath)){
							//mkdir($targetDir, 0775, true);
							if(copy($sourcePath, $targetPath)) {
								$newsimages = $this->NewsImages->newEmptyEntity(); // adjust for your model association
								$newsimages->news_id = $newsID; // If applicable
								$newsimages->original_file_name = $savedFile['original_file_name'];
								$newsimages->file_name = $savedFile['file_name'];
								$newsimages->file_type = $savedFile['file_type'];
								$newsimages->file_title = $savedFile['file_title'];
								$newsimages->file_size = $savedFile['file_size'];
								$newsimages->is_main = 0;
								
								$this->NewsImages->save($newsimages);
								unlink($sourcePath); // Delete original
							}
								
						}
					}					
				}

				$msg = 'News Images has been saved successfully.';
				$this->Message($msg);
				return $this->redirect(['action' => 'view', $newsID]);
					
			}
			$msg = 'News Images not been created successfully. Please try again.';
			$this->Message($msg,0);
		}
		$this->set(compact('news'));
	}

	public function markasmain($id = null){
        $image = $this->NewsImages->get($id);
		if($image){
			//print_r($image); exit;
			$this->NewsImages->updateAll(
				['is_main' => 0],
				['news_id' => $image->news_id]
			);
			$image->is_main = 1;
			if($this->NewsImages->save($image)){
				$this->Message('Image has been marekd as main successfully.');				
			}else{
				$this->Message('Image could not been marekd as main successfully. Please try again.',0);
			}
		}else{			
			$this->Message('Image Could not be found',0);
		}

		return $this->redirect(['action' => 'view', $image->news_id]);
    }

	public function deleteimage($id = null){        
        $image = $this->NewsImages->get($id);
		if($image){
			//print_r($image); exit;
			$imageFile = WWW_ROOT.'uploads'.DS.'news'.DS.$image->file_name;			
			if (!empty($image->file_name) && file_exists($imageFile)) {
				unlink($imageFile);
			}
			if($this->NewsImages->delete($image)){
				$this->Message('Image has been deleted successfully.');				
			}else{
				$this->Message('Image could not been deleted successfully. Please try again.',0);
			}
		}else{			
			$this->Message('Image Could not be found',0);
		}

		return $this->redirect(['action' => 'view', $image->news_id]);

        
    } */

	// News Images END


    
    

}

