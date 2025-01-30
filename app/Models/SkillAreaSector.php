<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAreaSector extends Model
{

    use HasFactory;
    protected $guarded = [];

    public function skill_area_qualification()
    {
        return $this->hasMany(SkillAreaQualification::class);
    }
}
