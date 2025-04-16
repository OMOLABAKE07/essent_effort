<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillAreaSector extends Model
{

    use HasFactory;
    protected $guarded = [];

    public function skill_area_qualification()
    {
        return $this->hasMany(SkillAreaQualification::class);
    }

    public function skill_area_payments(): HasMany
    {
        return $this->hasMany(SkillAreaPayment::class, 'skill_area_id');
    }
}
