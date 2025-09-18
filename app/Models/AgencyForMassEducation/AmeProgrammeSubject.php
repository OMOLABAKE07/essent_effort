<?php

namespace App\Models\AgencyForMassEducation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeProgrammeSubject extends Model
{
	use HasFactory;

	protected $table = 'ame_programme_subject';
	protected $fillable = ['ame_programme_id', 'subject_id', 'status'];

	public function subject()
	{
		return $this->belongsTo(AmeSubjectBank::class, 'subject_id', 'subject_id');
	}

	public function programme()
	{
		return $this->belongsTo(AmeProgramme::class, 'ame_programme_id', 'ame_programme_id');
	}
}
