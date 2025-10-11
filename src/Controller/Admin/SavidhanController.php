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

    public function manage()
    {
        $data = $this->Savidhan->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('data'));
        $this->viewBuilder()->setOption('serialize', ['data']);
    }


    // GET /admin/savidhan.json
    public function index()
    {
        $data = $this->Savidhan->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('data'));
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    // GET /admin/savidhan/view/13.json
    public function view($id = null)
    {
        $savidhan = $this->Savidhan->get($id); // fetch by primary key
        $this->set(compact('savidhan'));
        $this->viewBuilder()->setOption('serialize', ['savidhan']);
    }


    // POST /admin/savidhan/add.json
    public function add()
    {
        $entity = $this->Savidhan->newEmptyEntity();
        $data = $this->request->getData();

        // Handle file upload
        if (!empty($data['file']) && $data['file']->getError() === UPLOAD_ERR_OK) {
            $uploadPath = WWW_ROOT . 'uploads' . DS . 'savidhan' . DS;

            // Ensure directory exists
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $filename = time() . "_" . $data['file']->getClientFilename();
            $data['file']->moveTo($uploadPath . $filename);

            // Save relative URL (public access)
            $data['file_url'] = '/uploads/savidhan/' . $filename;
        }

        $entity = $this->Savidhan->patchEntity($entity, $data);

        $message = $this->Savidhan->save($entity) ? "Saved successfully" : "Error saving";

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
            $uploadPath = WWW_ROOT . 'uploads' . DS . 'savidhan' . DS;

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $filename = time() . "_" . $data['file']->getClientFilename();
            $data['file']->moveTo($uploadPath . $filename);

            $data['file_url'] = '/uploads/savidhan/' . $filename;
        }

        $entity = $this->Savidhan->patchEntity($entity, $data);

        $message = $this->Savidhan->save($entity) ? "Updated successfully" : "Error updating";

        $this->set(compact('entity', 'message'));
        $this->viewBuilder()->setOption('serialize', ['entity', 'message']);
    }

    // DELETE /admin/savidhan/delete/1.json
    // DELETE /admin/savidhan/delete/1.json
    public function delete($id = null)
    {
        $this->request->allowMethod(['delete']);
        $entity = $this->Savidhan->get($id);

        // ✅ Delete associated file if exists
        if (!empty($entity->file_url)) {
            $filePath = WWW_ROOT . ltrim($entity->file_url, '/');
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        // ✅ Delete record from database
        $message = $this->Savidhan->delete($entity)
            ? "Deleted successfully"
            : "Error deleting";

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }

    public function savidhanadd()
    {
        // disable JSON view for this action
        $this->viewBuilder()->setClassName('View');
        $this->viewBuilder()->setTemplatePath('Admin/Savidhan');
        $this->render('add');
    }


}
