<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class FacegroupTable extends Table
{
    public function initialize(array $config)
    {
        $this->belongsTo('Category');
        $this->addBehavior('Timestamp');
    }
}
