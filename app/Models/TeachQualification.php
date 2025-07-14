<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeachQualification extends Model
{
    use HasFactory;

	protected $guarded = [];
    protected $with = ['majorSubject', 'minorSubject','lga'];

	public function user(): BelongsTo
    {
        return $this->belongsTo(User::class,'user_id', 'id');
    }

	public function lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'lga_id', 'id');
    }

	public function majorSubject() {
        return $this->belongsTo(Subject::class, 'major_subject_id');
    }

    public function minorSubject() {
        return $this->belongsTo(Subject::class, 'minor_subject_id');
    }

    public function batch()
    {
        return $this->belongsTo(OgunTeachBatch::class, 'batch_id');
    }
}
