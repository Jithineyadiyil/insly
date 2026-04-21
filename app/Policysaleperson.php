<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Policysaleperson extends Model
{
    protected $table = 'policy_salesperson';
    public $timestamps = false;
    
   public function policy()
    {
        return $this->belongsTo(policy::class, 'policy_id', 'id');
    }

    public function assignedsaleperson() {
        return $this->belongsTo(user::class, 'salesperson_id', 'id');
    }
}
