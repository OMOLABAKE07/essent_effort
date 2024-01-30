<?php

namespace App\Models;


use App\Models\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Division extends Model
{
    use HasFactory;


    public function subjects() : HasMany
    {
        return $this->hasMany(Subject::class);
    }

    public function result_marks_configuration() {
        return $this->hasMany(ResultMarksConfiguration::class, 'division_id' , 'id');
    }


    protected static function booted()
    {
        static::addGlobalScope(new ActiveScope);
    }
}
