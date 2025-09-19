<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolInfastructure extends Model
{
    use HasFactory;
    protected $guarded =[];
    protected $casts = [
        'building_analytics' => 'array',
        'furniture_analytics' => 'object',
    ];

    public function school():BelongsTo
    {
        return $this->belongsTo(School::class);
    }


}
