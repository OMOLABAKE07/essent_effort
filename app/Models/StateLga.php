<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Rennokki\QueryCache\Traits\QueryCacheable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StateLga extends Model
{
    use HasFactory, QueryCacheable;


    public $cacheFor = 3600; // cache time, in seconds

    protected $guarded = [];
    protected $with = ['state'];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'created_at' => 'datetime',
    ];


    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'lga_id', 'id');
    }

	public function teach_qualification(): HasMany
    {
        return $this->hasMany(TeachQualification::class, 'lga_id', 'id');
    }

    public function ministry_staff(): HasMany
    {
        return $this->hasMany(MinistryStaff::class, 'zonal_lga_id', 'id');
    }

}
