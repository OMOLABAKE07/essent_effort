<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OgsqTrainingCenterTradeSelection extends Model
{
    use HasFactory;
    protected $table = 'ogsq_training_center_trade_selection';

    protected $casts = [
        'skill_area_qualifications' => 'array',
    ];
    protected $guarded = [];

    public function skill_area_sector(): BelongsTo
    {
        return $this->belongsTo(SkillAreaSector::class, 'sector_id', 'id');
    }
}
