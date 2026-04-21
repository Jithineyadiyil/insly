<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class EndorsementCrm extends Model
{
     protected $table = 'crm_endorsement';
     public $timestamps = false;
     protected $appends = ['approve_string'];
     
     
     
     public function policy() {
        return $this->belongsTo(policy::class, 'policy_id', 'id');
    }
    
    public function assignee() {
        return $this->belongsTo(user::class, 'assign_to', 'id');
    }
    public function processor() {
        return $this->belongsTo(user::class, 'processed_by', 'id');
    }
    
    public function creater() {
        return $this->belongsTo(user::class, 'created_by', 'id');
    }
   
    public function endorsements(){
        return $this->belongsTo(Policyendorsement::class, 'endorsement_id', 'id');
    }
    public function checklists() {
       return $this->hasMany(endorsementchecklistselection::class, 'en_request_id', 'id'); 
    }
    
    public function endorsementstatus() {
       return $this->belongsTo(endorsementcrmstatus::class, 'status', 'id'); 
        
    }
    
    public function documents() {
        return $this->hasMany(customerDocument::class,'endorsement_crm_id','id');
    }
    
    public function comments() {
      return $this->hasMany(crmendorsementcomments::class,'request_id','id')->orderBy('created_at', 'desc');
    }
    
    public function getApproveStringAttribute()
    {
        switch ((int) $this->approved_status) {
            case 1:  return 'Approved';
            case 0:  return 'Not approved';
            default: return '';
        }
    }
    /**
     * 
     * @param type $requestId
     */
    public function changestatus($status) {
        $this->status = $status;
        $this->updated_at = date('Y-m-d H:i:s');
        $this->save();

            return $this;
    }

}
