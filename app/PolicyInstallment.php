<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PolicyInstallment extends Model {

    protected $table = 'policy_intallment';
    public $timestamps = false;

    public function policy() {
        return $this->belongsTo(policy::class, 'policy_id', 'id');
    }
    
    public function endorsement() {
        return $this->belongsTo(Policyendorsement::class, 'endorsement_id', 'id');
    }
}
