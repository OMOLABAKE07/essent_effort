<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TeachScreeningCentre extends Model
{
    use HasFactory;

	protected $guarded =[];

    protected $with = ['centres'];

	public function centres(): BelongsTo
    {
        return $this->belongsTo(OgunTeachCentre::class,'centre_id');
    }
}
