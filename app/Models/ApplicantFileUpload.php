<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantFileUpload extends Model
{
    use HasFactory;
    protected $table='applicant_file_upload';
    protected $guarded=[];
}
