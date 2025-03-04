<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OgsqStudentCerticationRegistration extends Model
{
    protected $guarded = [];

    protected $casts = [
        'selected_trade' => 'array',
        'qualifications' => 'array',
    ];
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ogsq_student_id', 'id');
    }

    public function qualification()
    {
        return $this->hasMany(SkillAreaQualification::class, 'id', 'qualification_id');
    }
}
