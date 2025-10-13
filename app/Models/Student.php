<?php

namespace App\Models;

use Spatie\Permission\Models\Role;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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

    public static function update_v2_student_table($instance)
    {
        // Log::info('update_v2_student_table called', ['student_id' => $instance->id ?? 'null']);

        try {
            $school = School::where('id', $instance->school_id)->first();

            $data = $instance->toArray();
            $data['new_school'] = $school ? $school->toArray() : null;

            // Log::info('Student data prepared for V2 API', [
            //     'student_id' => $instance->id,
            //     'school_id' => $instance->school_id,
            //     'school_found' => $school ? true : false,
            //     'data_keys' => array_keys($data)
            // ]);

            $response = Http::acceptJson()->post(config('services.V2_BASE_URL') . 'ogsera/update_v2_student', [
                'data' => $data
            ]);

            // Log::info('V2 API response', [
            //     'status' => $response->status(),
            //     'response_body' => $response->body()
            // ]);
        } catch (\Throwable $th) {
            // Log::error('Error in update_v2_student_table', [
            //     'error' => $th->getMessage(),
            //     'trace' => $th->getTraceAsString(),
            //     'student_id' => $instance->id ?? 'null'
            // ]);
            return $th->getMessage();
        }
    }




    /**
     * Boot the Model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($instance) {
            Log::info('Student creating', ['student_id' => $instance->user_id ?? 'null']);
            // update_v2_student_table($instance);
        });

        static::created(function ($instance) {
            $roles = Role::where('name', 'student')->first();
            $instance->user->roles()->attach($roles);
            update_v2_student_table($instance);

            generate_student_number($instance->school_id);
        });

        static::updated(function ($instance) {
            // Log::info('Student updated', ['student_id' => $instance->user_id ?? 'null']);
            // update_v2_student_table($instance);
            generate_student_number($instance->school_id);
        });
    }
}
