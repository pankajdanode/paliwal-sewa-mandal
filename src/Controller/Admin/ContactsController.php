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

        $query = $this->Contacts->find()->where(['Contacts.is_active' => 1])->order(['Contacts.created' => 'DESC']);

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Contacts.name LIKE' => '%' . $search . '%',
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
            if ($contact->is_active === null) {
                $contact->is_active = 1;
            }

            if ($this->Contacts->save($contact)) {
                $this->Message('Contact has been created successfully.');
                return $this->redirect(['action' => 'index']);
            }

            $this->Message('Contact could not be created. Please try again.', 0);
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

            $this->Message('Contact could not be saved. Please try again.', 0);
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
}
