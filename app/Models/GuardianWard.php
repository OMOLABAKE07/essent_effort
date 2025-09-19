<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuardianWard extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['guardianInfo', 'studentInfo'];
    public $incrementing = false;

    public function guardianInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guardian_ward_user_id', 'id');
    }

    public function studentInfo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_ward_user_id', 'id');
    }
}
