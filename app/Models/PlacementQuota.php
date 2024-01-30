<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlacementQuota extends Model
{
    use HasFactory;
    
    protected $with=['session'];
    
    protected $guarded=[];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function session() :BelongsTo
    {
      return $this->belongsTo(Session::class);
    }
    
}
