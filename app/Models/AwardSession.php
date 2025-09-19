<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AwardSession extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $with=['AwardType'];

    public function AwardType():BelongsTo
    {
        return $this->belongsTo(AwardType::class);
    }
}
