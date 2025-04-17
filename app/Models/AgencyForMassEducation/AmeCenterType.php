<?php

namespace App\Models\AgencyForMassEducation;

use Illuminate\Database\Eloquent\Model;

class AmeCenterType extends Model
{
	protected $table = 'ame_center_types';
	protected $primaryKey = 'center_type_id';
	protected $fillable = ['name'];

	public function centers()
	{
		return $this->hasMany(AmeCenter::class, 'center_type_id');
	}

	public function programmes()
	{
		return $this->hasMany(AmeProgramme::class, 'center_type_id');
	}
}
