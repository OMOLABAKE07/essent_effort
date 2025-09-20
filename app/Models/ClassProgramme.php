<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassProgramme extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['programme', 'classess'];


    public function classess()
    {
        return $this->hasMany(Classes::class, 'id', 'classes_id');
    }

    public function programme()
    {
        return $this->hasMany(Programme::class, 'id', 'programme_id');
    }
 }
