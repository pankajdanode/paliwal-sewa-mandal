<?php
namespace App\Controller\Admin;

use App\Controller\AppController;

class SavidhanController extends AppController
{
    public function initialize(): void
    {
       parent::initialize();
        $this->viewBuilder()->setClassName('Json');
    }

    // GET /admin/savidhan.json
    public function index()
    {
        $data = $this->Savidhan->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('data'));
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    // GET /admin/savidhan/view/1.json
    public function view($id = null)
    {
        $record = $this->Savidhan->get($id);
        $this->set(compact('record'));
        $this->viewBuilder()->setOption('serialize', ['record']);
    }

    // POST /admin/savidhan/add.json
  public function add()
{
    $entity = $this->Savidhan->newEmptyEntity();
    $data = $this->request->getData();

    // Handle file upload
    if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
        $filename = time() . "_" . $data['file']->getClientFilename();
        $targetPath = WWW_ROOT . 'img/savidhan/' . $filename;
        $data['file']->moveTo($targetPath);
        $data['file_url'] = '/img/savidhan/' . $filename; // save relative URL
    }

    $entity = $this->Savidhan->patchEntity($entity, $data);

    if ($this->Savidhan->save($entity)) {
        $message = "Saved successfully";
    } else {
        $message = "Error saving";
    }

    $this->set(compact('entity', 'message'));
    $this->viewBuilder()->setOption('serialize', ['entity', 'message']);
}


    // PUT /admin/savidhan/edit/1.json
   public function edit($id = null)
{
    $entity = $this->Savidhan->get($id);
    $data = $this->request->getData();

    // Handle file upload
    if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
        $filename = time() . "_" . $data['file']->getClientFilename();
        $targetPath = WWW_ROOT . 'img/savidhan/' . $filename;
        $data['file']->moveTo($targetPath);
        $data['file_url'] = '/img/savidhan/' . $filename;
    }

    $entity = $this->Savidhan->patchEntity($entity, $data);

    if ($this->Savidhan->save($entity)) {
        $message = "Updated successfully";
    } else {
        $message = "Error updating";
    }

    $this->set(compact('entity', 'message'));
    $this->viewBuilder()->setOption('serialize', ['entity', 'message']);
}

    // DELETE /admin/savidhan/delete/1.json
    public function delete($id = null)
    {
        $this->request->allowMethod(['delete']);
        $entity = $this->Savidhan->get($id);

        if ($this->Savidhan->delete($entity)) {
            $message = "Deleted successfully";
        } else {
            $message = "Error deleting";
        }

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }
}
