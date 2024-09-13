<?php

namespace App\Models;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Teacher extends Model
{
    use HasFactory;
    // use LogsActivity;



    protected static $flushCacheOnUpdate = true;

    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    protected $primaryKey = 'user_id';

    protected $with = ['school', 'digitalContent'];

    protected static $logUnguarded = true;

    protected $guarded = [];

    public function getDescriptionForEvent(string $eventName): string
    {
        return "Teacher has been {$eventName}";
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function employment_status(): BelongsTo
    {
        return $this->belongsTo(EmploymentStatus::class);
    }

    public function teachers_grade(): BelongsTo
    {
        return $this->belongsTo(TeacherGrade::class, 'grade_id', 'id');
    }

    public function teachers_major_subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'major_subject_id', 'id');
    }

    public function teachers_minor_subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'minor_subject_id', 'id');
    }
    
    public function teachers_qualification(): HasMany
    {
        return $this->hasMany(TeacherQualification::class, 'user_id', 'user_id');
    }


    public function teacher_specialization(): BelongsTo
    {
        return $this->belongsTo(TeachersSpecialization::class, 'specialization_id', 'id');
    }

    public function teachers_heighest_qualification(): BelongsTo
    {
        return $this->belongsTo(TeachersHeighestQualification::class);
    }


    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function digitalContent(): HasOne
    {
        return $this->hasOne(DigitalContentTeacher::class, 'user_id');
    }

    public function staff_posting()
    {
        return $this->hasMany(StaffTransfer::class, 'user_id', 'user_id');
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
            // $instance->user->assignRole('teacher');
            $roles = Role::where('name', 'teacher')->first();
            $instance->user->roles()->attach($roles);
        });
    }
}
