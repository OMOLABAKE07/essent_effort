<?php

namespace App\Models;

use App\Models\AgencyForMassEducation\AmeCenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeFacilitator extends Model
{
    use HasFactory;
	protected $guarded = [];

	public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

public function ame_center()
{
    return $this->belongsTo(AmeCenter::class, 'center_id');
}
}
