<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class KaryakarinisController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setClassName('Json'); // Always return JSON
    }

    // GET /admin/karyakarini.json
//    public function index()
//     {
//         $data = $this->Karyakarini->find()->order(['id' => 'DESC'])->toArray();

    //         // Tell JsonView what to serialize
//         $this->set([
//             'success' => true,
//             'data' => $data,
//             '_serialize' => ['success', 'data']
//         ]);
//     }
    public function index()
    {
        $data = $this->Karyakarini->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('data'));
        $this->viewBuilder()->setOption('serialize', ['data']);
    }

    // POST /admin/karyakarini.json
    public function add()
    {
        $member = $this->Karyakarini->newEmptyEntity();
        $data = $this->request->getData();

        // Handle file upload
        if (!empty($data['image']) && $data['image']->getError() === UPLOAD_ERR_OK) {
            $filename = time() . "_" . $data['image']->getClientFilename();
            $targetPath = WWW_ROOT . 'uploads' . DS . 'karyakarini' . DS . $filename;
            $data['image']->moveTo($targetPath);
            $data['image_url'] = '/uploads/karyakarini/' . $filename;
        }

        $member = $this->Karyakarini->patchEntity($member, $data);

        if ($this->Karyakarini->save($member)) {
            $this->set(compact('member'));
            $this->set('message', 'Member added successfully');
            $this->viewBuilder()->setOption('serialize', ['message', 'member']);
        } else {
            $this->set('error', 'Failed to save member');
            $this->set('errors', $member->getErrors());
            $this->viewBuilder()->setOption('serialize', ['error', 'errors']);
        }
    }


    // GET /admin/karyakarini/{id}.json
    // public function view($id = null)
    // {
    //     $member = $this->Karyakarini->get($id);
    //     $this->set(['member' => $member, '_serialize' => ['member']]);
    // }
    public function view($id = null)
    {
        $this->viewBuilder()->setOption('serialize', ['success', 'data', 'error', 'message']);

        try {
            $member = $this->Karyakarini->get($id);
            $this->set([
                'success' => true,
                'data' => $member
            ]);
        } catch (\Exception $e) {
            $this->response = $this->response->withStatus(404);
            $this->set([
                'success' => false,
                'error' => 'Member not found or error fetching data',
                'message' => $e->getMessage()
            ]);
        }
    }



    // PUT /admin/karyakarini/{id}.json
    // PUT /admin/karyakarini/{id}.json
    // public function edit($id = null)
    // {
    //     $this->request->allowMethod(['put', 'post']); // allow PUT and POST for flexibility

    //     $member = $this->Karyakarini->get($id);
    //     $data = $this->request->getData();

    //     // Handle new file upload (optional update image)
    //     if (!empty($data['image']) && $data['image']->getError() === UPLOAD_ERR_OK) {
    //         $filename = time() . "_" . $data['image']->getClientFilename();
    //         $targetPath = WWW_ROOT . 'uploads' . DS . 'karyakarini' . DS . $filename;
    //         $data['image']->moveTo($targetPath);
    //         $data['image_url'] = '/uploads/karyakarini/' . $filename;
    //     } else {
    //         // if image not updated, keep old one
    //         unset($data['image']);
    //     }

    //     $member = $this->Karyakarini->patchEntity($member, $data);

    //     if ($this->Karyakarini->save($member)) {
    //         $this->set(compact('member'));
    //         $this->set('success', true);
    //         $this->set('message', 'Member updated successfully');
    //         $this->viewBuilder()->setOption('serialize', ['success', 'message', 'member']);
    //     } else {
    //         $this->set('success', false);
    //         $this->set('message', 'Failed to update member');
    //         $this->set('errors', $member->getErrors()); // 👈 show why
    //         $this->viewBuilder()->setOption('serialize', ['success', 'message', 'errors']);
    //     }

    // }
    public function edit($id = null)
    {
        $entity = $this->Karyakarini->get($id);
        $data = $this->request->getData();

        if (!empty($data['image']) && $data['image']->getError() === UPLOAD_ERR_OK) {
            $uploadPath = WWW_ROOT . 'uploads' . DS . 'karyakarini' . DS;

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $filename = time() . "_" . $data['image']->getClientFilename();
            $data['image']->moveTo($uploadPath . $filename);

            $data['image_url'] = '/uploads/karyakarini/' . $filename;
        } else {
            unset($data['image']);
        }


        $entity = $this->Karyakarini->patchEntity($entity, $data);

        $message = $this->Karyakarini->save($entity) ? "Updated successfully" : "Error updating";

        $this->set(compact('entity', 'message'));
        $this->viewBuilder()->setOption('serialize', ['entity', 'message']);
    }




    public function delete($id = null)
    {
        $this->request->allowMethod(['delete']);

        $entity = $this->Karyakarini->get($id);

        // ✅ Delete associated image file if exists
        if (!empty($entity->image_url)) {
            $filePath = WWW_ROOT . ltrim($entity->image_url, '/');
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        // ✅ Delete record from database
        $message = $this->Karyakarini->delete($entity)
            ? "Deleted successfully"
            : "Error deleting";

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }

}
