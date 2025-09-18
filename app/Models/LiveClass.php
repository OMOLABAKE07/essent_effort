<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LiveClass extends Model
{
    use HasFactory;

    protected $table = 'live_class';
    protected $guarded = [];

    public function ratings()
    {
        return $this->morphMany(UserRating::class, 'ratingable');
    }

    public function monitors()
    {
        return $this->morphMany(UserMonitor::class, 'monitorable');
    }
}
