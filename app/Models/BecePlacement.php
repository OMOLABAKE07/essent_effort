<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BecePlacement extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $table = 'bece_placement';
    protected $with =['school'];

    
    public function school()
    {
        return $this->belongsTo(School::class, 'to_sch_id', 'id');
    }

    public function fromSchool() :BelongsTo
    {
      return $this->belongsTo(School::class, 'from_sch_id', 'id');
    }

    public function toSchool() :BelongsTo
    {
      return $this->belongsTo(School::class, 'to_sch_id', 'id');
    }
}
