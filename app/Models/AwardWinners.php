<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

class AwardWinners extends Model
{
    use HasFactory;
    protected $guarded = []; 
    protected $table = 'award_winners';
    public $incrementing = false;

    public static function boot()
    {
        parent::boot();

        static::creating(function ($award_winners) {
            $award_winners->id = Uuid::uuid4();
        });        
    } 
}
