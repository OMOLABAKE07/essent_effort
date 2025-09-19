<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Ramsey\Uuid\Uuid;

class PaymentSlot extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['applicants'];
    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'id';

    public function applicants(): BelongsTo
    {
        return $this->belongsTo(Applicant::class, 'applicant_id', 'id');
    }
    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_user_id', 'id');
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function new_transactions()
    {
        return $this->hasMany(NewTransaction::class);
    }

    public function payment_schedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }


    public function payer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function pay_for()
    {
        return $this->belongsTo(User::class, 'paid_for', 'id');
    }


    public static function boot()
    {
        parent::boot();

        static::creating(function ($applicant) {
            $applicant->id = Uuid::uuid4();
        });
    }
}
