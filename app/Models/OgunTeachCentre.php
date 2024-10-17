<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OgunTeachCentre extends Model
{
    use HasFactory;

	protected $guarded =[];
	
	public function lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'lga_id', 'id');
    }
    public function batch(): BelongsTo
    {
        return $this->belongsTo(OgunTeachBatch::class, 'batch_id', 'id');
    }
}
