<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferPlacement extends Model
{
    use HasFactory;

    protected $guarded=[];
    protected $with=['applicants', 'class', 'school', 'session', 'classSchool'];

    public function applicants():BelongsTo
    {
       return $this->belongsTo(Applicant::class, 'applicant_id', 'id');
    }

    public function class():BelongsTo
    {
       return $this->belongsTo(Classes::class, 'classes_id', 'id');
    }
    public function classSchool():BelongsTo
    {
       return $this->belongsTo(ClassSchool::class, 'proposed_class_id', 'id');
    }
    public function school():BelongsTo
    {
       return $this->belongsTo(School::class, 'school_id', 'id');
    }

    public function session():BelongsTo
    {
       return $this->belongsTo(Session::class, 'admission_session_id', 'id');
    }

    public function registration()
    {
         return $this->belongsTo(Registration::class, 'admitted_registration_id', 'id');
    }
}
