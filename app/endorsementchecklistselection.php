<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class endorsementchecklistselection extends Model
{
     protected $table = 'endorsement_checklist_selections';
     public $timestamps = false;
     
     public function checklistquestion() {
        return $this->belongsTo(checklistRequirements::class, 'question_id', 'id');
    }
}
