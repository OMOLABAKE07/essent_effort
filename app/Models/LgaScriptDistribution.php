<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LgaScriptDistribution extends Model
{
    use HasFactory;
    protected $guarded = [];   
    protected $with =['stateLga'];
    protected $table = 'lga_script_distributions';
    protected $casts = [
        'map_lga_data'=>'array', 
    ];
    public function stateLga(){
        return $this->belongsTo(StateLga::class, 'lga_id', 'id');
    }
}
