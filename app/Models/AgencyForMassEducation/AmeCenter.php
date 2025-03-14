<?php

namespace App\Models\AgencyForMassEducation;

use App\Models\AmeFacilitator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeCenter extends Model
{
	use HasFactory;

	protected $table = 'ame_centers';
	protected $primaryKey = 'center_id';
	protected $fillable = ['ame_center_details', 'lga_id', 'head_of_center', 'status'];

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
}
