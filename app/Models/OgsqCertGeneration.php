<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OgsqCertGeneration extends Model
{
    use HasFactory;

    protected $table = 'ogsq_cert_generations';

    protected $fillable = [
        'registration_id',
        'skill_area_id',
        'qualification_id',
        'registered_level',
        'registered_units'
    ];

    protected $casts = [
        'registered_units' => 'array'
    ];

    // Relationships
    public function registration()
    {
        return $this->belongsTo(OgsqStudentCerticationRegistration::class, 'registration_id');
    }

    public function skillArea()
    {
        return $this->belongsTo(SkillAreaSector::class, 'skill_area_id');
    }

    public function qualification()
    {
        return $this->belongsTo(SkillAreaQualification::class, 'qualification_id');
    }
}
