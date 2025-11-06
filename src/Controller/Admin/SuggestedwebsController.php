<?php

namespace App\Controller\Admin;

use Cake\Cache\Cache;
use Cake\Datasource\ConnectionManager;
use Cake\Event\Event;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\I18n\Time;
use Cake\Mailer\MailerAwareTrait;

/**
 * @property \App\Model\Table\UsersTable $Users
 */
class SuggestedwebsController extends AppAdminController
{
    use MailerAwareTrait;

    public function index()
    {
		
		if ($this->getRequest()->is('post')) {
			$web = $this->Suggestedwebs->newEntity();
            $web = $this->Suggestedwebs->patchEntity($web, $this->getRequest()->getData());
            if ($this->Suggestedwebs->save($web)) {
                $this->Flash->success(__('Web Agregada.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('Error No se pudo agregar la web.'));
        }
		
        $query = $this->Suggestedwebs->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Suggestedwebs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
		$category = $this->Suggestedwebs->Category
            ->find('list', [
                'keyField' => 'id',
                'valueField' => 'name',
            ])
            ->toArray();
        $this->set('category', $category);
    }

    public function delete($id = null)
    {
        if (!$id) {
            throw new NotFoundException(__('ID Invalido'));
        }
        $web = $this->Suggestedwebs->findById($id)->first();
        if (!$web) {
            throw new NotFoundException();
        }
		
		if ($this->Suggestedwebs->delete($web)) {
			$this->Flash->success(__('Web Eliminada.'));
			return $this->redirect(['action' => 'index']);
		}else{
			$this->Flash->error(__('No se pudo eliminar la Web.'));
			return $this->redirect(['action' => 'index']);
		}
    }
}
