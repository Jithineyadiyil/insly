<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class policyComplaint extends Model
{
     protected $table = 'policy_complaints';
     public $timestamps = false; 
     
      
     
      public function complainttype() {
        return $this->belongsTo(complaintType::class,'compliant_type','id');
    }
     public function complaintstatus() {
        return $this->belongsTo(complaintStatus::class,'request_status','id');
    }
    public function complaintlogs() {
        return $this->hasMany(complaintLog::class,'complaint_id','id')->orderBy('entered_date','desc');
    }
    public function createduser() {
        return $this->belongsTo(user::class, 'created_by', 'id');
    }
    public function handler() {
        return $this->belongsTo(user::class, 'handle_user', 'id');
    }
    public function comments(){
        return $this->hasMany(complaintcomments::class, 'complaint_id', 'id')->orderBy('created_at','desc');
    }
    
}
