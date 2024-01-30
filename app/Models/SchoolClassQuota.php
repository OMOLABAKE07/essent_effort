<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClassQuota extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function classes()
    {
        return $this->belongsTo(Classes::class,'class_id', 'id');
    }

    public function admission()
    {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }

    public function schools()
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
}
