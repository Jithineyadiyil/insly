<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customeremail extends Model
{
    protected $table = 'customer_emails';
    protected $fillable = [
    'customer_id',
    'email',
    'type',
    'created_by',
    'edited_by'
];
    
    public function createdBy()   { return $this->belongsTo(User::class, 'created_by','id'); }
    public function editedBy()  { return $this->belongsTo(User::class, 'edited_by','id'); }
    public function customer()   { return $this->belongsTo(customer::class,'customer_id','id');  }
   
}
