<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Ramsey\Uuid\Uuid;

class NewBece extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    public $incrementing = false;
    protected $with = ['lgas',  'prev_school'];

    public function prev_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_sch_id', 'id');
    }

    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(NewBeceExamResult::class, 'bece_id');
    }

    public function lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable');
    }

    public function bece_result()
    {
        return $this->hasMany(NewBeceExamResult::class, 'bece_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($bece) {
            $bece->id = Uuid::uuid4();
        });
    }
}
