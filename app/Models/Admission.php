<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Admission extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['session', 'admissionSchoolCutoff', 'apptype', 'eligible_learner_registered_session_term'];

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(Session::class, 'session_id', 'id');
    }


    public function eligible_learner_registered_session_term(): BelongsTo
    {
        return $this->belongsTo(SessionTerm::class, 'reg_session_term', 'id');
    }

    public function payment_schedule(): BelongsTo
    {
        return $this->belongsTo(PaymentSchedule::class);
    }

    public function apptype(): BelongsTo
    {
        return $this->belongsTo(Apptype::class, 'apptype_id', 'id');
    }

    public function admissionSchoolCutoff(): HasOne
    {
        return $this->hasOne(AdmissionSchoolCutOff::class);
    }

    public function admission_payments(): HasMany
    {
        return $this->hasMany(AdmissionPayment::class);
    }


    public function placedStudents(): HasMany
    {
        return $this->hasMany(ScreeningTestApplicantPlacement::class);
    }
}
