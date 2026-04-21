<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class complaintcomments extends Model
{
   protected $table = 'complaint_comments';
   
   public function createduser() {
        return $this->belongsTo(User::class,'created_by','id');
    }
}
