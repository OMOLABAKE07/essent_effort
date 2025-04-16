<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class GenerateFlscCertificateDate extends Model
{
	use HasFactory;
	protected $fillable = ['admission_id', 'certificate_date'];

	public function admission()
	{
		return $this->belongsTo(Admission::class);
	}
}
