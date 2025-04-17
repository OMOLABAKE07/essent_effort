<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OgsqTrainingCenterOrganizationStaff extends Model
{
    use HasFactory;
    protected $table = 'ogsq_training_center_organization_staff';

    protected $guarded = [];
    protected $with = ['user'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
