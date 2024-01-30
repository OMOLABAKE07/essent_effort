<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassDescription extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['classProgramme'];



    protected static function booted()
    {
        static::addGlobalScope('status', function (Builder $builder) {
            $builder->where('class_descriptions.status', '=', 'active');
        });
    }

    public function classProgramme()
    {
        return $this->hasMany(ClassProgramme::class, 'id', 'class_programme_id');
    }
}
