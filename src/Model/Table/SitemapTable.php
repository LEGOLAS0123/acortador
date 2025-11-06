<?php

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class SitemapTable extends Table
{
    public function initialize(array $config)
    {
        $this->belongsTo('Suggestedlinks');
        $this->belongsTo('Category');
    }
}
