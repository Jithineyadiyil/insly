<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Policyclaims extends Model
{
    protected $table = 'policy_claims';
     public $timestamps = false;
     
     public function comments(){
        return $this->hasMany(claimcomments::class, 'claim_id', 'id')->orderBy('created_date', 'desc');
    }
    public function reporter() {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
     public function handler() {
        return $this->belongsTo(User::class, 'claim_handler', 'id');
    }
    
}
