<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class crmrequestcomments extends Model
{
     protected $table = 'crm_request_comments';
    
     public function creator() {
        return $this->belongsTo(user::class, 'created_by', 'id');
    }
}