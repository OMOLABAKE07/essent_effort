<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAreaQualification extends Model
{

    use HasFactory;
    protected $guarded = [];
    protected $casts = [
        'levels' => 'array',
        'units' => 'array',
    ];

    public function skill_area_sector()
    {
        return $this->belongsTo(SkillAreaSector::class);
    }
}
