<?php

namespace App\Models;

use App\Models\AgencyForMassEducation\AmeCenter;
use App\Models\AgencyForMassEducation\AmeProgramme;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeStudent extends Model
{
    use HasFactory;
	protected $guarded = [];

	public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

	public function ame_center()
    {
        return $this->belongsTo(AmeCenter::class, 'center_id', 'center_id');
    }

	public function ame_programme()
    {
        return $this->belongsTo(AmeProgramme::class, 'ame_programme_id', 'ame_programme_id');
    }
	public function latestClassRegistration()
	{
		return $this->hasOne(AmeClassRegistration::class, 'student_id')
			->latest('id');
	}


}
