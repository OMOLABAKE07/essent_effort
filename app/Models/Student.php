<?php

namespace App\Models;

use Spatie\Permission\Models\Role;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    public $incrementing = false;

    protected $primaryKey = 'user_id';

    protected $with = ['school', 'user', 'lga_of_birth'];
    protected $guarded = [];

    protected $casts = [
        'challenges_value' => 'array',
    ];


    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'school_id', 'id');
    }
    public function lga_of_birth(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'lga_of_birth_id', 'id');
    }

    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
        });

        static::created(function ($instance) {
            $roles = Role::where('name', 'student')->first();
            $instance->user->roles()->attach($roles);

            generate_student_number($instance->school_id);
        });


        static::updated(function ($instance) {
            generate_student_number($instance->school_id);
        });
    }
}
