<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumni';
    protected $guarded = [];
    protected $with = ['lgas', 'pry_sch_lgas', 'sec_sch_lgas', 'secondary_school', 'primary_school'];

    public function lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }

    public function pry_sch_lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'pry_sch_lga_id');
    }
    public function sec_sch_lgas(): HasOne
    {
        return $this->hasOne(StateLga::class, 'id', 'sec_sch_lga_id');
    }
    public function secondary_school(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sec_sch_id');
    }

    public function primary_school(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'pry_sch_id');
    }

  
}
