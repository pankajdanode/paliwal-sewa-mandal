<?php
namespace App\Controller\Admin;

use App\Controller\AppController;
use Cake\Filesystem\Folder;
use Cake\Http\Exception\BadRequestException;

class AnnualReportsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setClassName('Json');
    }

    // GET /admin/annual-reports.json
    public function index()
    {
        $this->request->allowMethod(['get']);
        $reports = $this->AnnualReports->find()->order(['id' => 'DESC'])->toArray();
        $this->set(compact('reports'));
        $this->viewBuilder()->setOption('serialize', ['reports']);
    }

    // GET /admin/annual-reports/{id}.json
    public function view($id = null)
    {
        $report = $this->AnnualReports->get($id);
        $this->set(compact('report'));
        $this->viewBuilder()->setOption('serialize', ['report']);
    }

    // POST /admin/annual-reports.json
    public function add()
    {
        $annualReport = $this->fetchTable('AnnualReports')->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Handle uploaded file
            $file = $this->request->getData('file');
            if ($file && $file->getSize() > 0) {
                $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];
                $orig = $file->getClientFilename();
                $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

                if (!in_array($ext, $allowed)) {
                    $this->response = $this->response->withStatus(422);
                    $this->set(['error' => 'Invalid file type. Allowed: pdf,doc,docx,xls,xlsx']);
                    $this->viewBuilder()->setOption('serialize', ['error']);
                    return;
                }

                // ✅ Save inside webroot/uploads/annual_reports/
                $uploadPath = WWW_ROOT . 'uploads' . DS . 'annual_reports' . DS;
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, 0755, true);
                }

                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $orig);
                $file->moveTo($uploadPath . $filename);

                // ✅ Public URL
                $data['file_url'] = '/uploads/annual_reports/' . $filename;
            }

            $annualReport = $this->fetchTable('AnnualReports')->patchEntity($annualReport, $data);

            if ($this->fetchTable('AnnualReports')->save($annualReport)) {
                $this->set([
                    'message' => 'Saved',
                    'annualReport' => $annualReport,
                ]);
                $this->viewBuilder()->setOption('serialize', ['message', 'annualReport']);
                return;
            } else {
                $this->response = $this->response->withStatus(422);
                $this->set(['errors' => $annualReport->getErrors()]);
                $this->viewBuilder()->setOption('serialize', ['errors']);
                return;
            }
        }

        $this->set(compact('annualReport'));
        $this->viewBuilder()->setOption('serialize', ['annualReport']);
    }

    // PATCH/PUT /admin/annual-reports/{id}.json
    public function edit($id = null)
    {
        $this->request->allowMethod(['patch', 'post', 'put']);
        $report = $this->AnnualReports->get($id);
        $data = $this->request->getData();

        // Handle uploaded file (optional)
        $upload = $this->request->getData('file');
        if ($upload && $upload->getSize() > 0) {
            $allowed = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip'];
            $orig = $upload->getClientFilename();
            $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                $this->response = $this->response->withStatus(422);
                $this->set(['error' => 'Invalid file type']);
                $this->viewBuilder()->setOption('serialize', ['error']);
                return;
            }

            // ✅ Save inside webroot/uploads/annual_reports/
            $uploadPath = WWW_ROOT . 'uploads' . DS . 'annual_reports' . DS;
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '', $orig);
            $upload->moveTo($uploadPath . $filename);

            // ✅ Public URL
            $data['file_url'] = '/uploads/annual_reports/' . $filename;
        }

        $report = $this->AnnualReports->patchEntity($report, $data);

        if ($this->AnnualReports->save($report)) {
            $this->set([
                'message' => 'Updated',
                'report' => $report
            ]);
            $this->viewBuilder()->setOption('serialize', ['message', 'report']);
        } else {
            $this->response = $this->response->withStatus(422);
            $this->set([
                'message' => 'Error',
                'errors' => $report->getErrors()
            ]);
            $this->viewBuilder()->setOption('serialize', ['message', 'errors']);
        }
    }

    // DELETE /admin/annual-reports/{id}.json
    // DELETE /admin/annual-reports/{id}.json
    public function delete($id = null)
    {
        $this->request->allowMethod(['delete', 'post']);

        $report = $this->AnnualReports->get($id);

        // Get file path before deleting the record
        if (!empty($report->file_url)) {
            $filePath = WWW_ROOT . ltrim($report->file_url, '/');

            // Delete file if exists
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        // Delete the record from database
        $success = (bool) $this->AnnualReports->delete($report);
        $message = $success ? 'Deleted Successfully' : 'Error deleting record';

        $this->set(compact('message'));
        $this->viewBuilder()->setOption('serialize', ['message']);
    }

    // Show Add Report Page
// src/Controller/Admin/AnnualReportsController.php

    public function addPage()
    {

        // Use View for HTML page rendering
        $this->viewBuilder()->setClassName('View');

        // Render the template at: templates/Admin/AnnualReport/add.php
        return $this->render('/Admin/AnnualReport/add');
    }

}
