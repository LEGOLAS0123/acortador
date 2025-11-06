<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;
use Cake\ORM\Rule\IsUnique;
use Cake\ORM\RulesChecker;

class SuggestedlinksTable extends Table
{
    public function initialize(array $config)
    {
        $this->belongsTo('Links');
        $this->belongsTo('Users');
        $this->belongsTo('Sitemap');
        $this->belongsTo('Category');
    }
}
