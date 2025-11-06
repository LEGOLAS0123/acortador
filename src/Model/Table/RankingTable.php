<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
class RankingTable extends Table
{
    public function initialize(array $config)
    {
		$this->belongsTo('Users');
        $this->belongsTo('Statistics');
        $this->addBehavior('Timestamp');
    }
	/*
    public function validationDefault(Validator $validator)
    {
        $validator
            ->requirePresence('amount')
            ->notBlank('amount', __('You must have a balance.'));

        return $validator;
    }
	*/
}
