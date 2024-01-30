<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchScriptDistribution extends Model
{
    use HasFactory;
    protected $guarded = [];  
    protected $with =['zeoSchools', 'allocatedSchools'];

    protected $table = 'sch_script_distributions';
    protected $casts = [
        'map_sch_data'=>'array', 
    ];
    public function zeoSchools(){
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
    public function allocatedSchools(){
        return $this->belongsTo(School::class, 'mapped_sch_id', 'id');
    }

}
