<?php

namespace App\Models\AgencyForMassEducation;

use App\Models\StateLga;
use App\Models\User;
use App\Models\AmeFacilitator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeCenter extends Model
{
	use HasFactory;

	protected $table = 'ame_centers';
	protected $primaryKey = 'center_id';
	protected $guarded = [];
	public $timestamps = false; // Add this


	// Relationships
	public function subjectBanks()
	{
		return $this->hasMany(AmeSubjectBank::class, 'center_id');
	}

	public function curricula()
	{
		return $this->hasMany(AmeCurriculum::class, 'ame_center_id');
	}

	public function profiles()
	{
		return $this->hasMany(AmeProfile::class, 'center_id');
	}

	public function centerType()
	{
		return $this->belongsTo(AmeCenterType::class, 'center_type_id');
	}

	public function facilitators()
{
    return $this->hasMany(AmeFacilitator::class, 'center_id');
}

	public function user()
	{
		return $this->belongsTo(User::class, 'ame_head_id');
	}

	public function lga()
	{
		return $this->belongsTo(StateLga::class, 'lga_id');
	}

	public function centers()
    {
        return $this->hasMany(AmeCenter::class, 'center_type_id');
    }


}
