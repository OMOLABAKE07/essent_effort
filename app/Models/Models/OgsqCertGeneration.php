<?php

namespace App\Models\Models;

use App\Models\SkillAreaQualification;
use App\Models\SkillAreaSector;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OgsqCertGeneration extends Model
{
    use HasFactory;

    public function qualification()
    {
        return $this->belongsTo(SkillAreaQualification::class, 'qualification_id', 'id');
    }
    public function skill_area()
    {
        return $this->belongsTo(SkillAreaSector::class, 'skill_area_id');
    }
}
