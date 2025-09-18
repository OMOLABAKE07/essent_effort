<?php

namespace App\Models\Phet;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $table = "phet_activities";

    protected $guarded =[];
}
