<?php

namespace App\Models;

use App\Models\Models\OgsqCertGeneration;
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
        return $this->belongsTo(SkillAreaQualification::class, 'qualification_id', 'id');
    }
    public function skill_area()
    {
        return $this->belongsTo(SkillAreaSector::class, 'skill_area_id');
    }

    public function organization()
    {
        return $this->belongsTo(OgsqTrainingCenterOrganization::class, 'organization_id', 'id');
    }

    public function certificate()
    {
        return $this->hasMany(OgsqCertGeneration::class, 'registration_id', 'id');
    }
}
