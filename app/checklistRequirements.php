<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class checklistRequirements extends Model {

    protected $table = 'checklist_requirements';

    public function productcategory() {
        return $this->belongsTo(productcategory::class, 'product_category', 'id');
    }
    
    public function product() {
        return $this->belongsTo(insuranceproduct::class, 'product_id', 'id');
    }
       
    
    public function getchecklistDetails($productId,$endorsementtype) {
        
        return \DB::table('checklist_requirements')
               ->select('id','title_en','subcategory_type')
                ->where('isActive', 1)
                ->where('product_id', '=',$productId)
                ->where('endorsement_type', '=',$endorsementtype)
        
                ->orderBy('subcategory_type', 'asc')->get();
        
         
    }
}
