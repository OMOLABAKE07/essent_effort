<?php

namespace App\Models\AgencyForMassEducation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeProgramme extends Model
{
	use HasFactory;


	protected $table = 'ame_programmes';
	protected $primaryKey = 'ame_programme_id';
	protected $fillable = ['center_type_id', 'ame_programme_name', 'ame_levels'];

	protected $casts = [
        'ame_levels' => 'array',
    ];

	// Relationships
	public function subjects()
	{
		return $this->belongsToMany(AmeSubjectBank::class, 'ame_programme_subject', 'ame_programme_id', 'subject_id');
	}

	public function curricula()
	{
		return $this->hasMany(AmeCurriculum::class, 'ame_programme_id');
	}

	public function profiles()
	{
		return $this->hasMany(AmeProfile::class, 'ame_programme_id');
	}

	public function centerType()
	{
		return $this->belongsTo(AmeCenterType::class, 'center_type_id');
	}
}
