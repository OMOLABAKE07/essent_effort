<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassSchool extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['classDescription', 'school'];


    public function classDescription()
    {
        return $this->hasMany(ClassDescription::class, 'id', 'class_description_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class, 'school_id');
    }

    public function class_teacher()
    {
        return $this->hasMany(ClassTeacher::class);
    }

    public function registration()
    {
        return $this->hasMany(Registration::class, 'class_school_id');
    }
}
