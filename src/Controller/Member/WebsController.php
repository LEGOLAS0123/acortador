<?php

namespace App\Controller\Member;

use Cake\Mailer\MailerAwareTrait;

/**
 * @property \App\Model\Table\WebsTable $Webs
 */
class WebsController extends AppMemberController
{
    use MailerAwareTrait;

    public function index()
    {
        $query = $this->Webs->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
    }
	
	public function suggested()
    {
        $query = $this->Webs->Suggestedwebs->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
    }
	
	public function facebook()
    {
        $query = $this->Webs->Facegroup->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
    }
	
	public function imagegroup()
    {
        $query = $this->Webs->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
    }
	
	public function imagelink()
    {
        $query = $this->Webs->find();
        $webs = $this->paginate($query);
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
        $this->set('webs', $webs);
		
    }
}
