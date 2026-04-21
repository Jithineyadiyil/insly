<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class complaintLog extends Model
{
     protected $table = 'complaint_log';
     public $timestamps = false;
     
      public function editeduser() {
        return $this->belongsTo(User::class,'edited_by','id');
    }
     
}
