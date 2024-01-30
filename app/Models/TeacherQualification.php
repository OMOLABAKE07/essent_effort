<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherQualification extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['teachers_qualification'];


    public function teachers_qualification(): BelongsTo
    {
        return $this->belongsTo(Qualification::class, 'qualification_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'user_id', 'user_id');
    }
}
