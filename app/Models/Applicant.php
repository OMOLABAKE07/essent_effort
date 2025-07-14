<?php

namespace App\Models;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Applicant extends Model
{
    use HasFactory;

    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';

    protected $guarded = [];
    protected $with = ['lgas', 'class', 'prev_sch_lgas', 'school_choice_one', 'school_choice_two', 'school_choice_three', 'admitted_school', 'prev_school', 'agent'];

    public function lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }


    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'prev_sch_cur_class', 'id');
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }
    public function transfer_placement(): hasOne
    {
        return $this->hasOne(TransferPlacement::class);
    }
    public function paymentSlot(): hasOne
    {
        return $this->hasOne(PaymentSlot::class);
    }

    public function appliant_admission(): HasOne
    {
        return $this->hasOne(Admission::class, 'id', 'admission_id');
    }

    public function prev_sch_lgas(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'prev_sch_lga_id', 'id');
    }

    public function school_choice_one(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_one');
    }

    public function school_choice_two(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_two');
    }

    public function school_choice_three(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_three');
    }
    public function admitted_school(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'admitted_school_id');
    }

    public function prev_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_sch_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'learner_id', 'userid');
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function applicantFileUpload(): hasMany
    {
        return $this->hasMany(ApplicantFileUpload::class)->orderBy('created_at', 'desc');
    }
    public function main_user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_user_id', 'id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($applicant) {
            $applicant->id = Uuid::uuid4();
        });

        static::updated(function ($applicant) {
            if (!$applicant->space_deduction_done) {
                $applicant->space_deduction_done = true;
                $applicant->save();

                $admission = Admission::where('id', $applicant->admission_id)->first();
                $admissionQuota = SchoolClassQuota::where([
                    'session_id' => $admission->session_id,
                    'school_id' => $applicant->sch_choice_one,
                    'class_id' => $applicant->prev_sch_cur_class
                ])->first();

                if ($admissionQuota  && $admissionQuota->space > 0) {
                    $admissionQuota->space = $admissionQuota->space - 1;
                    $admissionQuota->save();
                }else{
                    return response()->json(['message'=>'Form submit successfully'], 500);
                    // dd("no quota available");
                }

            }
        });

    }
}
