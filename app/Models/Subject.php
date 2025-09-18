<?php

namespace App\Models;

use App\Models\Division;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    use HasFactory;
    // use LogsActivity;
    
    protected $guarded = [];

    protected static $logUnguarded = true;


    public function getDescriptionForEvent(string $eventName): string
    {
        return "Subject is {$eventName}";
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }


    public function programmeSubject(): BelongsToMany
    {
        return $this->belongsToMany(ProgrammeSubject::class);
    }

    public function registrations()
    {
        return $this->belongsToMany('App\Models\Registration', 'course_registrations');
    }

    public function subjectRegistrations()
    {
        return $this->hasMany(CourseRegistration::class);
    }

    public function programmes()
    {
        return $this->belongsToMany(Programme::class, 'programme_subjects', 'subject_id', 'programme_id');
    }

    public function contentMapping()
    {
        return $this->hasMany(DigitalContentUploadMapping::class, 'subject_id', 'id');
    }

}
