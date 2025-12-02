<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OgsqTrainingCenterOrganization extends Model
{
    use HasFactory;
    protected $table = 'ogsq_training_center_organizations';
    protected $with = ['lga'];


    protected $casts = [
        'facilities' => 'array',
    ];

    protected $guarded = [];

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id', 'id');
    }

    public function trade_selection(): HasMany
    {
        return $this->hasMany(OgsqTrainingCenterTradeSelection::class, 'organization_id', 'id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(OgsqTrainingCenterOrganizationStaff::class, 'organization_id', 'id');
    }
    public function lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'lga_id', 'id');
    }
}
