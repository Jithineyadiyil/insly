<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class policy extends Model {

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'policies';

    /**
     * Get the comments for the blog post.
     */
    public function customer() {
        return $this->belongsTo(customer::class, 'customer_id', 'id');
    }

    public function product() {
        return $this->belongsTo(product::class, 'product_id', 'id');
    }

    public function installments() {
        return $this->hasMany(PolicyInstallment::class, 'policy_id', 'id');
    }

    public function insurer() {
        return $this->belongsTo(insurer_details::class, 'insurer_id', 'id');
    }
    public function endorsementcrm() {
        return $this->hasMany(EndorsementCrm::class, 'policy_id', 'id');
    }
    public function endorsements() {
        return $this->hasMany(Policyendorsement::class, 'policy_id', 'id');
    }
    public function salepersons() {
        return $this->hasMany(Policysaleperson::class, 'policy_id', 'id');
    }
}
