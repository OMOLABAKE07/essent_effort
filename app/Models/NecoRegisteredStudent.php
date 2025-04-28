<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NecoRegisteredStudent extends Model
{
 protected $guarded = [];
 public function registration()
 {
	 return $this->belongsTo(Registration::class, 'reg_id', 'id');
 }

 public function school()
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
}
