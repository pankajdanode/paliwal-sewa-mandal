<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Http\Exception\NotFoundException;

class KaryakariniController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Render API responses as JSON by default
        $this->viewBuilder()->setClassName('Json');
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

    // GET /members/{id}
    public function view($id = null)
    {
        $member = $this->Members->get($id);
        $this->set(compact('member'));
        $this->viewBuilder()->setOption('serialize', ['member']);
    }

    // POST /members  (multipart/form-data with fields: name, designation, image)
    public function add()
    {
        $member = $this->Members->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // file upload handling: input name => image
            $file = $this->request->getData('image');
            if ($file && $file->getSize() > 0) {
                // validate file type
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $orig = $file->getClientFilename();
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) {
                    $this->response = $this->response->withStatus(422);
                    $this->set(['error' => 'Invalid image type. Allowed: jpg,jpeg,png,gif']);
                    $this->viewBuilder()->setOption('serialize', ['error']);
                    return;
                }

                $uploadPath = WWW_ROOT . 'img' . DS . 'members' . DS;
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $orig);
                $file->moveTo($uploadPath . $filename);

                // Save relative URL (you can prepend full base URL if you like)
                $data['image_url'] = '/img/members/' . $filename;
            }

            $member = $this->Members->patchEntity($member, $data);
            if ($this->Members->save($member)) {
                $this->set(['message' => 'Saved', 'member' => $member]);
                $this->viewBuilder()->setOption('serialize', ['message', 'member']);
                return;
            } else {
                $this->response = $this->response->withStatus(422);
                $this->set(['errors' => $member->getErrors()]);
                $this->viewBuilder()->setOption('serialize', ['errors']);
                return;
            }
        }

        // default response for non-POST
        $this->set(compact('member'));
        $this->viewBuilder()->setOption('serialize', ['member']);
    }

    // PUT/PATCH/POST (with _method=PUT) /members/{id}
    public function edit($id = null)
    {
        $member = $this->Members->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            $file = $this->request->getData('image');
            if ($file && $file->getSize() > 0) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $orig = $file->getClientFilename();
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
                if (!in_array($ext, $allowed)) {
                    $this->response = $this->response->withStatus(422);
                    $this->set(['error' => 'Invalid image type.']);
                    $this->viewBuilder()->setOption('serialize', ['error']);
                    return;
                }
                $uploadPath = WWW_ROOT . 'img' . DS . 'members' . DS;
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $orig);
                $file->moveTo($uploadPath . $filename);
                $data['image_url'] = '/img/members/' . $filename;
            }

            $member = $this->Members->patchEntity($member, $data);
            if ($this->Members->save($member)) {
                $this->set(['message' => 'Updated', 'member' => $member]);
                $this->viewBuilder()->setOption('serialize', ['message', 'member']);
                return;
            } else {
                $this->response = $this->response->withStatus(422);
                $this->set(['errors' => $member->getErrors()]);
                $this->viewBuilder()->setOption('serialize', ['errors']);
                return;
            }
        }

        $this->set(compact('member'));
        $this->viewBuilder()->setOption('serialize', ['member']);
    }

    // DELETE /members/{id} (or POST with _method=DELETE)
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $member = $this->Members->get($id);
        if ($this->Members->delete($member)) {
            $this->set(['message' => 'Deleted']);
        } else {
            $this->response = $this->response->withStatus(422);
            $this->set(['message' => 'Could not delete']);
        }
        $this->viewBuilder()->setOption('serialize', ['message']);
    }

    public function current()
    {
        $this->request->allowMethod(['get']);

        $members = $this->Members->find()
            ->where([
                'OR' => [
                    'valid_till IS' => null,
                    'valid_till >=' => date('Y-m-d')
                ]
            ])
            ->order(['name' => 'ASC'])
            ->toArray();

        $this->set([
            'success' => true,
            'data' => $members
        ]);
        $this->viewBuilder()->setOption('serialize', ['success', 'data']);


    }

    /**
     * Permanent Members API
     * GET /members/permanent
     */
    public function permanent()
    {
        $this->request->allowMethod(['get']);

        $members = $this->Members->find()
            ->where(['is_permanent_menber' => 1])
            ->order(['name' => 'ASC'])
            ->toArray();

        $this->set([
            'success' => true,
            'data' => $members
        ]);
        $this->viewBuilder()->setOption('serialize', ['success', 'data']);
    }

    /**
     * Past Members API (Grouped by karyakarini)
     * GET /members/past
     */
    public function past()
    {
        $this->request->allowMethod(['get']);

        $members = $this->Members->find()
            ->where(['valid_till <' => date('Y-m-d')])
            ->order(['karyakarini' => 'ASC', 'name' => 'ASC'])
            ->toArray();

        // Group by karyakarini
        $grouped = [];
        foreach ($members as $m) {
            $grouped[$m->karyakarini][] = $m;
        }

         $this->set([
            'success' => true,
            'data' => $members
        ]);
        $this->viewBuilder()->setOption('serialize', ['success', 'data']);
    }
}
