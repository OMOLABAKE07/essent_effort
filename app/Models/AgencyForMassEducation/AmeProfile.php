<?php

namespace App\Models\AgencyForMassEducation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmeProfile extends Model
{
    use HasFactory;

	protected $table = 'ame_profiles';
	protected $primaryKey = 'profile_id';
	protected $fillable = ['role', 'info', 'center_id', 'lga_id', 'status', 'ame_programme_id'];

	// Relationships
	public function center()
	{
		return $this->belongsTo(AmeCenter::class, 'center_id');
	}

	public function programme()
	{
		return $this->belongsTo(AmeProgramme::class, 'ame_programme_id');
	}
}
