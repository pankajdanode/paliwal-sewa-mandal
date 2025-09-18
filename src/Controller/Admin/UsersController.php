<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */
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

class UsersController extends AppController
{
    use MailerAwareTrait;
	//Declare properties explicitly
    protected \App\Model\Table\UserDetailsTable $UserDetails;
    protected \App\Model\Table\FamilyMembersTable $FamilyMembers;
	
	public function initialize(): void{
        parent::initialize();
		// Users is automatically available in UsersController
        $this->UserDetails = $this->fetchTable('UserDetails');
        $this->FamilyMembers = $this->fetchTable('FamilyMembers'); 
		//$this->viewBuilder()->setLayout('admin');       
    }

	public function beforeFilter(EventInterface $event): void{
		parent::beforeFilter($event);
		
	}

	public function dashboard(){
        $session = $this->request->getSession();	
		$this->set("pageTitle","Dashboard");
		$this->set('menu', 'dashboard');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		$user = $this->Users->get($userID, contain: ['UserDetails']);
		//print_r($user); exit;
    }

	public function members(){
        $session = $this->request->getSession();	
		$this->set("pageTitle","Members");
		$this->set('menu', 'members');
		$this->set('submenu', '');
		$getAuth = $this->Authentication->getIdentity();
		$userID = $getAuth->get('id'); //echo $userID; exit;
		//$user = $this->Users->get($userID,['contain' => ['UserDetails']]); 
		//print_r($user); exit;

		$search = $this->request->getQuery('search');

        $query = $this->Users->find()
			->where(['Users.type' => 2]) // join user_details
            ->contain(['UserDetails']) // join user_details
            ->order(['Users.id' => 'DESC']);

        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Users.username LIKE' => '%' . $search . '%',
                    //'Users.email LIKE' => '%' . $search . '%',
                    'UserDetails.full_name LIKE' => '%' . $search . '%',
                    //'UserDetails.gotra LIKE' => '%' . $search . '%',
					//'UserDetails.upjati LIKE' => '%' . $search . '%',
					
                ]
            ]);
        }

        $users = $this->paginate($query, [
            'limit' => 50,
			'sortableFields' => ['Users.id','Users.unique_id','Users.username', 'Users.created', 'UserDetails.full_name']
        ]);

        $this->set(compact('users', 'search'));
		
    }

	public function view($id = null){
        $session = $this->request->getSession(); 
        $this->set("pageTitle","Members View");
        $this->set('menu', 'members');
        $this->set('submenu', '');
        $user = $this->Users->get($id, contain: ['UserDetails', 'FamilyMembers']);
        $this->set(compact('user'));
        
    }

	public function edit($id = null){
        $session = $this->request->getSession(); 
        $this->set("pageTitle","Members Edit");
        $this->set('menu', 'members');
        $this->set('submenu', '');
        
        $user = $this->Users->get($id, contain: ['UserDetails', 'FamilyMembers']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            $user = $this->Users->patchEntity($user, $data, [
                'associated' => ['UserDetails']
            ]);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The member has been updated.'));
                return $this->redirect(['action' => 'members']);
            }
            $this->Flash->error(__('The member could not be updated. Please, try again.'));
        }
        $this->set(compact('user'));
    }

	public function delete($id = null){
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'members']);
    }

    public function addFamilyMember($userId)
    {
        $this->request->allowMethod(['post']);
        $userId = (int)$userId;
        $user = $this->Users->find()->select(['id'])->where(['id' => $userId])->first();
        if (!$user) {
            throw new NotFoundException('User not found');
        }
        $fm = $this->FamilyMembers->newEmptyEntity();
        $data = $this->request->getData();
        $data['user_id'] = $userId;
        $fm = $this->FamilyMembers->patchEntity($fm, $data);
        if ($this->FamilyMembers->save($fm)) {
            $this->Flash->success(__('Family member has been added.'));
        } else {
            $this->Flash->error(__('Family member could not be added. Please, try again.'));
        }
        return $this->redirect(['action' => 'edit', $userId]);
    }

    public function updateFamilyMember($userId, $memberId)
    {
        $this->request->allowMethod(['post', 'put', 'patch']);
        $userId = (int)$userId; $memberId = (int)$memberId;
        $fm = $this->FamilyMembers->get($memberId);
        if ($fm->user_id !== $userId) {
            throw new NotFoundException('Family member not found for this user');
        }
        $data = $this->request->getData();
        $fm = $this->FamilyMembers->patchEntity($fm, $data);
        if ($this->FamilyMembers->save($fm)) {
            $this->Flash->success(__('Family member has been updated.'));
        } else {
            $this->Flash->error(__('Family member could not be updated. Please, try again.'));
        }
        return $this->redirect(['action' => 'edit', $userId]);
    }

    public function deleteFamilyMember($userId, $memberId)
    {
        $this->request->allowMethod(['post', 'delete']);
        $userId = (int)$userId; $memberId = (int)$memberId;
        $fm = $this->FamilyMembers->get($memberId);
        if ($fm->user_id !== $userId) {
            throw new NotFoundException('Family member not found for this user');
        }
        if ($this->FamilyMembers->delete($fm)) {
            $this->Flash->success(__('Family member has been deleted.'));
        } else {
            $this->Flash->error(__('Family member could not be deleted. Please, try again.'));
        }
        return $this->redirect(['action' => 'edit', $userId]);
    }

    

    

    
}    




    
?>
