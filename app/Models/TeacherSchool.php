<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TeacherSchool extends Model
{

    use HasFactory;
    protected $guarded = [];
    protected $with = ['user'];



    // For Teachers Analytics
    public function subject_teachers()
    {
        return $this->hasMany(SubjectTeacher::class, 'user_id', 'user_id');
    }
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
