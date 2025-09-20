<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataUpdaterequest extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $table='data_update_requests';
    protected $casts=['initial_data' => 'array'];


    public function lga():BelongsTo
    {
        return $this->belongsTo(StateLga::class);
    }
    public function school():BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
