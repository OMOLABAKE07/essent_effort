<?php

namespace App\Models\AgencyForMassEducation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeSubjectBank extends Model
{
    use HasFactory;

	protected $table = 'ame_subject_banks';
	protected $primaryKey = 'subject_id';
	protected $fillable = ['subject_name', 'center_id', 'status'];

	public function center()
	{
		return $this->belongsTo(AmeCenter::class, 'center_id', 'center_id');
	}

	public function programmeSubjects()
	{
		return $this->hasMany(AmeProgrammeSubject::class, 'subject_id', 'subject_id');
	}
}
