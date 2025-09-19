<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudentPlacement extends Model
{
    use HasFactory;
    protected $guarded=[];
    protected $with=['class_school', 'primarySchool','secondarySchool', 'session', 'user'];
    public function user():BelongsTo
    {
      return $this->belongsTo(User::class);
    }

    public function primarySchool() :BelongsTo
    {
      return $this->belongsTo(School::class, 'primary_school_id', 'id');
    }

    public function secondarySchool() :BelongsTo
    {
      return $this->belongsTo(School::class, 'school_placed', 'id')->with('placementQuotas');
    }

    public function session() :BelongsTo
    {
      return $this->belongsTo(Session::class, 'session_id', 'id');
    }

    public function class_school() :BelongsTo
    {
        return $this->belongsTo(ClassSchool::class);
    }
    
    
}
