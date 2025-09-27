<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Event\EventInterface;
use Cake\I18n\Time;

class ContactsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
    }

    public function index()
    {
        $this->set('pageTitle', 'Contacts');
        $this->set('menu', 'contacts');
        $this->set('submenu', 'contacts');

        $search = $this->request->getQuery('search');

        $query = $this->Contacts->find()->order(['Contacts.created' => 'DESC']);

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Contacts.name LIKE' => '%' . $search . '%',
                    'Contacts.country_code LIKE' => '%' . $search . '%',
                    'Contacts.phone LIKE' => '%' . $search . '%',
                    'Contacts.phone2 LIKE' => '%' . $search . '%',
                    'Contacts.email LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $contacts = $this->paginate($query, [
            'limit' => 50,
            'sortableFields' => ['Contacts.id', 'Contacts.name', 'Contacts.phone', 'Contacts.phone2', 'Contacts.email', 'Contacts.created']
        ]);

        $this->set(compact('contacts', 'search'));
    }

    public function add()
    {
        $this->set('pageTitle', 'Contacts - Create New');
        $this->set('menu', 'contacts');
        $this->set('submenu', 'contacts');

        $contact = $this->Contacts->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $contact = $this->Contacts->patchEntity($contact, $data);

            if ($this->Contacts->save($contact)) {
                $this->Message('Contact has been created successfully.');
                return $this->redirect(['action' => 'index']);
            }
            // Build a readable error message from validation/rule errors
            $errs = $contact->getErrors();
            $flat = [];
            foreach ($errs as $field => $messages) {
                foreach ((array)$messages as $msg) { if (is_string($msg)) { $flat[] = $msg; } }
            }
            $msg = !empty($flat) ? implode(' ', array_unique($flat)) : 'Contact could not be created. Please try again.';
            $this->Message($msg, 0);
        }

        $this->set(compact('contact'));
    }

    public function edit($id = null)
    {
        $this->set('pageTitle', 'Contacts - Edit');
        $this->set('menu', 'contacts');
        $this->set('submenu', 'contacts');

        $contact = $this->Contacts->get((int)$id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $contact = $this->Contacts->patchEntity($contact, $data);

            if ($this->Contacts->save($contact)) {
                $this->Message('Contact has been saved successfully.');
                return $this->redirect(['action' => 'index']);
            }
            $errs = $contact->getErrors();
            $flat = [];
            foreach ($errs as $field => $messages) {
                foreach ((array)$messages as $msg) { if (is_string($msg)) { $flat[] = $msg; } }
            }
            $msg = !empty($flat) ? implode(' ', array_unique($flat)) : 'Contact could not be saved. Please try again.';
            $this->Message($msg, 0);
        }

        $this->set(compact('contact'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contact = $this->Contacts->get((int)$id);

        if ($this->Contacts->delete($contact)) {
            $this->Message('The contact has been deleted.');
        } else {
            $this->Message('The contact could not be deleted. Please try again.', 0);
        }

        return $this->redirect(['action' => 'index']);
    }

    public function import()
    {
        $this->set('pageTitle', 'Contacts - Import');
        $this->set('menu', 'contacts');
        $this->set('submenu', 'contacts');
        if (!$this->request->is('post')) {
            return $this->redirect(['action' => 'index']);
        }
        if ($this->request->is('post')) {
            $uploaded = $this->request->getData('file');
            if (!$uploaded || $uploaded->getError() !== UPLOAD_ERR_OK) {
                $this->Message('Please choose a CSV or XLSX file to upload.', 0);
                return $this->redirect(['action' => 'index']);
            }

            $filename = $uploaded->getClientFilename();
            $ext = strtolower(pathinfo((string)$filename, PATHINFO_EXTENSION));
            
            $expected = ['name','country_code','phone','phone2','email','contact_information'];
            $success = 0; $failed = 0; $dupePhone = 0; $dupeEmail = 0;
            \set_time_limit(0);

            if ($ext === 'csv') {
                $stream = $uploaded->getStream();
                $stream->rewind();
                $content = $stream->getContents();
                $lines = preg_split("/(\r\n|\n|\r)/", $content, -1, PREG_SPLIT_NO_EMPTY);
                if (!$lines) {
                    $this->Message('Uploaded CSV seems to be empty.', 0);
                    return $this->redirect(['action' => 'index']);
                }
                $header = str_getcsv(array_shift($lines), ',', '"', '\\');
                $map = [];
                foreach ($header as $i => $h) {
                    $key = strtolower(trim($h));
                    $key = str_replace([' ', '-'], '_', $key);
                    $map[$i] = $key;
                }
                foreach ($lines as $line) {
                    if (trim($line) === '') { continue; }
                    $cols = str_getcsv($line, ',', '"', '\\');
                    $row = [];
                    foreach ($cols as $i => $val) {
                        $field = $map[$i] ?? 'col_' . $i;
                        $row[$field] = trim($val);
                    }
                    $data = [];
                    foreach ($expected as $field) { $data[$field] = $row[$field] ?? null; }
                    if (empty($data['country_code'])) { $data['country_code'] = '+91'; }
                    $entity = $this->Contacts->newEmptyEntity();
                    $entity = $this->Contacts->patchEntity($entity, $data);
                    try {
                        if ($this->Contacts->save($entity)) { $success++; } else {
                            $errors = $entity->getErrors();
                            $isPhoneDup = false; $isEmailDup = false;
                            if (!empty($errors['phone'])) {
                                foreach ($errors['phone'] as $k => $m) {
                                    $msg = is_string($m) ? strtolower($m) : '';
                                    if ($k === '_isUnique' || $k === 'unique' || $k === 'uniquePhone' || str_contains($msg, 'exist')) { $isPhoneDup = true; break; }
                                }
                            }
                            if (!$isPhoneDup && !empty($errors['email'])) {
                                foreach ($errors['email'] as $k => $m) {
                                    $msg = is_string($m) ? strtolower($m) : '';
                                    if ($k === '_isUnique' || $k === 'unique' || $k === 'uniqueEmail' || str_contains($msg, 'exist')) { $isEmailDup = true; break; }
                                }
                            }
                            if ($isPhoneDup) { $dupePhone++; }
                            elseif ($isEmailDup) { $dupeEmail++; }
                            else { $failed++; }
                        }
                    } catch (\Throwable $e) {
                        $emsg = strtolower($e->getMessage());
                        if (str_contains($emsg, 'unq_contacts_phone') || (str_contains($emsg, 'duplicate') && str_contains($emsg, 'phone')) || str_contains($emsg, 'unique') && str_contains($emsg, 'phone')) {
                            $dupePhone++;
                        } elseif (str_contains($emsg, 'unq_contacts_email') || (str_contains($emsg, 'duplicate') && str_contains($emsg, 'email')) || str_contains($emsg, 'unique') && str_contains($emsg, 'email')) {
                            $dupeEmail++;
                        } else {
                            $failed++;
                        }
                    }
                }
                
            } elseif ($ext === 'xlsx') {
                if (!class_exists('PhpOffice\\PhpSpreadsheet\\IOFactory')) {
                    $this->Message('XLSX import requires phpoffice/phpspreadsheet. Run: composer require phpoffice/phpspreadsheet', 0);
                    return $this->redirect(['action' => 'index']);
                }
                // XLSX path via temp file
                $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . uniqid('xlsx_', true) . '.xlsx';
                $uploaded->moveTo($tmpPath);
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
                $spreadsheet = $reader->load($tmpPath);
                $sheet = $spreadsheet->getActiveSheet();
                $header = [];
                foreach ($sheet->getRowIterator() as $rowIndex => $rowObj) {
                    $cellIterator = $rowObj->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false);
                    $cells = [];
                    foreach ($cellIterator as $cell) {
                        $cells[] = (string)$cell->getValue();
                    }
                    if ($rowIndex === 1) {
                        foreach ($cells as $i => $h) {
                            $key = strtolower(trim($h));
                            $key = str_replace([' ', '-'], '_', $key);
                            $header[$i] = $key;
                        }
                        continue;
                    }
                    $row = [];
                    foreach ($cells as $i => $val) {
                        $field = $header[$i] ?? 'col_' . $i;
                        $row[$field] = trim((string)$val);
                    }
                    if (!array_filter($row)) { continue; }
                    $data = [];
                    foreach ($expected as $field) { $data[$field] = $row[$field] ?? null; }
                    if (empty($data['country_code'])) { $data['country_code'] = '+91'; }
                    $entity = $this->Contacts->newEmptyEntity();
                    $entity = $this->Contacts->patchEntity($entity, $data);
                    try {
                        if ($this->Contacts->save($entity)) { $success++; } else {
                            $errors = $entity->getErrors();
                            $isPhoneDup = false; $isEmailDup = false;
                            if (!empty($errors['phone'])) {
                                foreach ($errors['phone'] as $k => $m) {
                                    $msg = is_string($m) ? strtolower($m) : '';
                                    if ($k === '_isUnique' || $k === 'unique' || $k === 'uniquePhone' || str_contains($msg, 'exist')) { $isPhoneDup = true; break; }
                                }
                            }
                            if (!$isPhoneDup && !empty($errors['email'])) {
                                foreach ($errors['email'] as $k => $m) {
                                    $msg = is_string($m) ? strtolower($m) : '';
                                    if ($k === '_isUnique' || $k === 'unique' || $k === 'uniqueEmail' || str_contains($msg, 'exist')) { $isEmailDup = true; break; }
                                }
                            }
                            if ($isPhoneDup) { $dupePhone++; }
                            elseif ($isEmailDup) { $dupeEmail++; }
                            else { $failed++; }
                        }
                    } catch (\Throwable $e) {
                        $emsg = strtolower($e->getMessage());
                        if (str_contains($emsg, 'unq_contacts_phone') || (str_contains($emsg, 'duplicate') && str_contains($emsg, 'phone')) || str_contains($emsg, 'unique') && str_contains($emsg, 'phone')) {
                            $dupePhone++;
                        } elseif (str_contains($emsg, 'unq_contacts_email') || (str_contains($emsg, 'duplicate') && str_contains($emsg, 'email')) || str_contains($emsg, 'unique') && str_contains($emsg, 'email')) {
                            $dupeEmail++;
                        } else {
                            $failed++;
                        }
                    }
                }
                @unlink($tmpPath);
            } else {
                $this->Message('Unsupported file type. Please upload CSV or XLSX.', 0);
                return $this->redirect(['action' => 'index']);
            }
            $this->Message("Import completed. Success: {$success}, Duplicates(phone): {$dupePhone}, Duplicates(email): {$dupeEmail}, Failed: {$failed}.");
            return $this->redirect(['action' => 'index']);
        }
    }

    public function export(string $format = 'csv')
    {
        $headers = ['name','country_code','phone','phone2','email','contact_information'];
        $contactsQ = $this->Contacts->find()
            ->select(['name','country_code','phone','phone2','email','contact_information'])
            ->order(['Contacts.created' => 'DESC'])
            ->enableHydration(false)
            ->enableBufferedResults(false);

        if (strtolower($format) === 'xlsx') {
            if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
                $this->Message('XLSX export requires phpoffice/phpspreadsheet. Falling back to CSV.', 1);
                $format = 'csv';
            }
        }

        if ($format === 'csv') {
            $out = fopen('php://temp', 'r+');
            fputcsv($out, $headers, ',', '"', '\\');
            foreach ($contactsQ as $c) {
                fputcsv($out, [
                    $c['name'] ?? '',
                    $c['country_code'] ?? '',
                    $c['phone'] ?? '',
                    $c['phone2'] ?? '',
                    $c['email'] ?? '',
                    $c['contact_information'] ?? '',
                ], ',', '"', '\\');
            }
            rewind($out);
            $csv = stream_get_contents($out);
            fclose($out);
            $filename = 'contacts_' . date('Ymd_His') . '.csv';
            return $this->response
                ->withType('csv')
                ->withDownload($filename)
                ->withStringBody($csv);
        }

        // XLSX path
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $col = 1; $row = 1;
        foreach ($headers as $h) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, $h);
            $col++;
        }
        foreach ($contactsQ as $c) {
            $row++; $col = 1;
            foreach ([
                (string)($c['name'] ?? ''),
                (string)($c['country_code'] ?? ''),
                (string)($c['phone'] ?? ''),
                (string)($c['phone2'] ?? ''),
                (string)($c['email'] ?? ''),
                (string)($c['contact_information'] ?? ''),
            ] as $val) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, (string)$val);
                $col++;
            }
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $xlsxData = ob_get_clean();
        $filename = 'contacts_' . date('Ymd_His') . '.xlsx';
        return $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withDownload($filename)
            ->withStringBody($xlsxData);
    }

    public function sample(string $format = 'csv')
    {
        $headers = ['name','country_code','phone','phone2','email','contact_information'];
        $sampleRows = [
            ['John Doe', '+91', '9876543210', '', 'john@example.com', 'Notes about John'],
            ['Jane Roe', '+91', '9123456789', '9988776655', 'jane@example.com', 'VIP Contact'],
        ];

        if (strtolower($format) === 'xlsx') {
            if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
                $this->Message('XLSX sample requires phpoffice/phpspreadsheet. Showing CSV sample instead.', 1);
                $format = 'csv';
            }
        }

        if ($format === 'csv') {
            $out = fopen('php://temp', 'r+');
            fputcsv($out, $headers, ',', '"', '\\');
            foreach ($sampleRows as $r) { fputcsv($out, $r, ',', '"', '\\'); }
            rewind($out);
            $csv = stream_get_contents($out);
            fclose($out);
            return $this->response
                ->withType('csv')
                ->withDownload('contacts_sample.csv')
                ->withStringBody($csv);
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $col = 1; $row = 1;
        foreach ($headers as $h) {
            $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, $h);
            $col++;
        }
        foreach ($sampleRows as $data) {
            $row++; $col = 1; foreach ($data as $val) {
                $sheet->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col) . $row, $val);
                $col++;
            }
        }
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $xlsxData = ob_get_clean();
        return $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withDownload('contacts_sample.xlsx')
            ->withStringBody($xlsxData);
    }
}
