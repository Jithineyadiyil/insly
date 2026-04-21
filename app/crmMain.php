<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class crmMain extends Model {

    protected $table = 'crm_main_table';
    public $timestamps = false;
    
    public function customer() {
        return $this->belongsTo(customer::class, 'customer_id', 'id');
    }
    public function policy() {
        return $this->belongsTo(policy::class, 'policy_id', 'id');
    }
    public function renewalpolicy() {
        return $this->belongsTo(policy::class, 'renewal_policy_id', 'id');
    }
 
    public function salepersons() {
        return $this->hasMany(CrmSalesperson::class, 'crm_id','id');
    }
    public function createdperson() {
        return $this->belongsTo(user::class, 'user_id', 'id');
    }
    public function assignedperson() {
        return $this->belongsTo(user::class, 'assigned_to', 'id');
    }
     public function comments() {
      return $this->hasMany(crmrequestcomments::class,'request_id','id')->orderBy('created_at', 'desc');
    }
    
    public function crmRequestLogDetail($requestId) {
        $quoteRequestLog = DB::table('crm_main_table as cr')
                ->leftJoin('crm_log as lg', 'lg.crm_id', '=', 'cr.id')
                ->leftJoin('users as u', 'lg.edited_by', '=', 'u.id')
                ->orderBy('lg.id', 'desc')
                ->where('lg.crm_id', $requestId)
                ->select('lg.*', 'u.name as userName')
                ->get();
        return $quoteRequestLog;
    }

    public function salesPeople() {
        return $this->belongsToMany(User::class, 'crm_request_saleperson', 'crm_id', 'salesperson_id');
    }
}
