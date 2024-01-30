<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

class SpaScriptDistribution extends Model
{
    use HasFactory;
    protected $guarded = [];   
    protected $with =['spaSubjects', 'zeoSchools'];

    protected $table = 'spa_script_distributions';
    protected $casts = [
        'map_spa_data'=>'array', 
    ];
    
    public function spaSubjects(){
        return $this->belongsTo(Subject::class, 'subject_id', 'id');
    }
    public function zeoSchools(){
        return $this->belongsTo(School::class, 'allocated_sch_id', 'id');
    }
    public function allocated_subject(){
        return $this->belongsTo(Subject::class, 'subject_id', 'id');
    }
    public function allocated_teacher(){
        return $this->belongsTo(Teacher::class, 'mapped_teacher_id', 'id');
    }
}
