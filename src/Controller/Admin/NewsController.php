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
			->order(['News.created' => 'DESC']);

		if (!empty($search)) {
			/* $query->where([
				'OR' => [
					'News.username LIKE' => '%' . $search . '%',
					//'Users.email LIKE' => '%' . $search . '%',
					'UserDetails.full_name LIKE' => '%' . $search . '%',
					//'UserDetails.gotra LIKE' => '%' . $search . '%',
					//'UserDetails.upjati LIKE' => '%' . $search . '%',

				]
			]); */
		}

		$news = $this->paginate($query, [
			'limit' => 50,
			'sortableFields' => ['News.id', 'News.title', 'News.image_url', 'News.created']
		]);

		$this->set(compact('news', 'search'));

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
                    foreach ($uploadedFiles as $file) {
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
				}				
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



    // POST /admin/news/edit/1.json
    public function edit($id = null)
    {
        $entity = $this->News->get($id);
        $data = $this->request->getData();

        // Handle file upload
        if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
            $filename = time() . "_" . $data['file']->getClientFilename();
            $targetPath = WWW_ROOT . '/uploads/news/' . $filename;
            $data['file']->moveTo($targetPath);
            $data['image_url'] = '/uploads/news/' . $filename;
        }

        $entity = $this->News->patchEntity($entity, $data);

        if ($this->News->save($entity)) {
            $message = "Updated successfully";
        } else {
            $message = "Error updating";
        }

        $this->set(compact('entity', 'message'));
        $this->viewBuilder()->setOption('serialize', ['entity', 'message']);
    }

    
    public function delete($id = null)
    {
        $this->request->allowMethod(['delete']);

        $entity = $this->News->get($id);

        // ✅ Delete associated image file if exists
        if (!empty($entity->image_url)) {
            $filePath = WWW_ROOT . ltrim($entity->image_url, '/');
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        // ✅ Delete the record from database
        $message = $this->News->delete($entity)
            ? "Deleted successfully"
            : "Error deleting";

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }


    
    public function view($id = null){
        if (!$id) {
            throw new NotFoundException('Invalid News ID');
        }
        $news = $this->News->get($id);
        $this->set(compact('news'));
        $this->viewBuilder()->setOption('serialize', ['news']);
    }

}

