<?php

namespace App\Models\AgencyForMassEducation;

use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeProgramme;
use App\Models\AgencyForMassEducation\AmeSubjectBank;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeCurriculum extends Model
{
    use HasFactory;

	protected $table = 'ame_curricula';
	protected $primaryKey = 'curriculum_id';
	protected $fillable = ['ame_center_id', 'subject_id', 'status', 'ame_programme_id'];

	// Relationships
	public function center()
	{
		return $this->belongsTo(AmeCenter::class, 'ame_center_id');
	}

	public function subject()
	{
		return $this->belongsTo(AmeSubjectBank::class, 'subject_id');
	}

	public function programme()
	{
		return $this->belongsTo(AmeProgramme::class, 'ame_programme_id');
	}
}
