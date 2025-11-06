<?php

namespace App\Controller\Member;

use Cake\Mailer\MailerAwareTrait;
use Cake\Datasource\ConnectionManager;

/**
 * @property \App\Model\Table\WebsTable $Webs
 */
class RankingController extends AppMemberController
{
    use MailerAwareTrait;

    public function index()
    {
		
        $query = $this->Ranking->find();
        $ranking = $this->paginate($query);
        $this->set('ranking', $ranking);
        
		$conn = ConnectionManager::get('default');
		$stmt = $conn->execute('SELECT users.username,users.created, count(statistics.id) as visits FROM statistics, users where statistics.user_id = users.id GROUP by statistics.user_id order by visits desc;');
		$ranks = $stmt->fetchAll('assoc');
		
		foreach($ranks as $id => $rank){
			$stmt2 = $conn->execute('SELECT ranking.name, ranking.class from ranking where ranking.min <= '.$rank['visits'].' and ranking.max >= '.$rank['visits'].';');
			$ranki = $stmt2->fetch('assoc');
			$ranks[$id]['rank_name'] = $ranki['name'];
			$ranks[$id]['rank_class'] = $ranki['class'];
		}
		
		$this->set('ranks', $ranks);
		
		
		
		/*
		foreach($webs as $web){
			$web->category = ($this->Webs->Category->find()->where(['id' => $web->category_id])->first())->name;
		}
		*/
    }
}
