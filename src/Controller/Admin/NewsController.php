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
    $entity = $this->News->newEmptyEntity();
    $data = $this->request->getData();

    // Handle file upload
    if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
        $filename = time() . "_" . $data['file']->getClientFilename();
        $targetPath = WWW_ROOT . 'img/news/' . $filename;

        $data['file']->moveTo($targetPath);

        // 👇 set correct db field
        $data['image_url'] = '/img/news/' . $filename;
    }

    // Remove "file" key so Cake doesn’t try to save it
    unset($data['file']);

    $entity = $this->News->patchEntity($entity, $data);

    if ($this->News->save($entity)) {
        $message = "Saved successfully";
    } else {
        $message = "Error saving";
    }

    $this->set([
        'success' => (bool)$this->News->save($entity),
        'data' => $entity,
        'message' => $message,
        '_serialize' => ['success', 'data', 'message']
    ]);
}


    // POST /admin/news/edit/1.json
    public function edit($id = null)
    {
        $entity = $this->News->get($id);
        $data = $this->request->getData();

        // Handle file upload
        if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
            $filename = time() . "_" . $data['file']->getClientFilename();
            $targetPath = WWW_ROOT . 'img/news/' . $filename;
            $data['file']->moveTo($targetPath);
            $data['image_url'] = '/img/news/' . $filename;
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
    public function delete($id = null)
    {
        $entity = $this->News->get($id);
        $message = "Deleted";

        if (!$this->News->delete($entity)) {
            $message = "Error deleting";
        }

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }
}
