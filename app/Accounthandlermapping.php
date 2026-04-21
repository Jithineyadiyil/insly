<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Accounthandlermapping extends Model
{
   protected $table = 'accoundhandler_mapping';
   
    public function accounthandler() {
        return $this->belongsTo(user::class, 'account_handler', 'id');
    }
     public function policyadmin() {
        return $this->belongsTo(user::class, 'policy_admin', 'id');
    }
}
