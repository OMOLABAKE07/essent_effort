<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Placement extends Model
{
    use HasFactory;
    protected $guarded=[];
    
    protected $with =['school'];
    
    public function school()
    {
        return $this->belongsTo(School::class, 'sec_sch_id', 'id')->with('placementQuotas');
    }
    
    
}
