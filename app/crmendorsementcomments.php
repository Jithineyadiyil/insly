<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class crmendorsementcomments extends Model
{
    
    protected $table = 'crm_endorsement_comments';
    
     public function creater() {
        return $this->belongsTo(user::class, 'created_by', 'id');
    }
}
