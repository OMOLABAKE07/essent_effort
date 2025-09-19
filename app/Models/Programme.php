<?php

namespace App\Models;

use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Programme extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function programmeSubject(): BelongsToMany
    {
        return $this->belongsToMany(ProgrammeSubject::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'programme_subjects', 'programme_id', 'subject_id')->with('teachers');
    }

    public function school_subjects()
    {
        return $this->belongsToMany(Subject::class, 'school_programme_subjects', 'programme_id', 'subject_id')->with('teachers');
    }

    /**
     * this function defines the relationship between Programme and classes
     */
    public function classes()
    {
        return $this->belongsToMany(Classes::class, 'class_programmes', 'programme_id', 'classes_id');
    }


    protected static function booted()
    {
        // static::addGlobalScope(new ActiveScope);
    }
}
