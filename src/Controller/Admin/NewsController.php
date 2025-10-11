<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class NewsController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();
        // Force JSON API responses
        $this->viewBuilder()->setClassName('Json');
    }

    public function index()
    {
        $data = $this->News->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('data'));
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    // POST /admin/news/add.json
    public function add()
    {
        $session = $this->request->getSession();
        $this->set("pageTitle", "News");
        $this->set('menu', 'news');
        $this->set('submenu', 'news');

        $news = $this->News->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $msg = '';

            if (!empty($data)) {
                // ✅ Handle file upload
                if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
                    $filename = time() . "_" . $data['file']->getClientFilename();
                    $targetPath = WWW_ROOT . '/uploads/news/' . $filename;
                    $data['file']->moveTo($targetPath);
                    $data['image_url'] = '/uploads/news/' . $filename;
                }

                unset($data['file']); // remove file object from entity patch

                // ✅ Patch entity
                $news = $this->News->patchEntity($news, $data);

                // ✅ Save
                if ($this->News->save($news)) {
                    $msg = 'News has been created successfully.';
                    $this->Message($msg); // your flash/message method
                    return $this->redirect(['action' => 'index']);
                } else {
                    $msg = 'News could not be created. Please try again.';
                    $this->Message($msg, 0);
                }
            } else {
                $msg = 'Invalid data. Please try again.';
                $this->Message($msg, 0);
            }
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

    // DELETE /admin/news/1.json
    // DELETE /admin/news/1.json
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


    // GET /admin/news/view/1.json
    public function view($id = null)
    {
        if (!$id) {
            throw new NotFoundException('Invalid News ID');
        }

        $news = $this->News->get($id);

        $this->set(compact('news'));
        $this->viewBuilder()->setOption('serialize', ['news']);
    }

}

