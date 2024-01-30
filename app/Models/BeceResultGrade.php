<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BeceResultGrade extends Model
{
    use HasFactory;
    protected $fillable = [
      'max_score',
      'min_score',
      'grade',
      'remark',
      'admission_id',
    ];
    protected $with=['amdissions'];
    public function amdissions():BelongsTo
    {
       return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }
}
