<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class claimcomments extends Model
{
   protected $table = 'claim_comments';
   
   public function creator() {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
