<?php

namespace App\Models;

use App\Http\Controllers\ScriptDistribution\SchMappingController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Casts\Attribute;

class School extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $with = ['lga', 'schoolType', 'schoolAdmissionCategory'];


    protected $casts = [
        'longitude' => 'double',
        'latitude' => 'double',
        'school_pictures' => 'array',
        'school_defined_class_quota' => 'array'
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['school_head'];

    /**
     * Get the user's first name.
     *
     * @param  string  $value
     * @return string
     */
    public function getSchoolHeadAttribute()
    {
        $curerent_term = getActiveSessionTerm();
        $appointment = Appointment::with('user')->where(['session_term_id' => $curerent_term->id, 'position_id' => 1, 'school_id' => $this->id])->first();
        if ($appointment) {
            return "{$appointment->user->lname} {$appointment->user->fname} {$appointment->user->mname}";
        }

        return "School Head not define";
    }

    public function schoolHead()
    {
        $curerent_term = getActiveSessionTerm();
        return $this->hasMany(Appointment::class)->where(['session_term_id' => $curerent_term->id, 'position_id' => 1]);
    }

    public function schoolOwner()
    {
        return $this->hasOne(SchoolOwner::class);
    }

    public function schoolAdmin()
    {
        return $this->hasOne(Teacher::class, 'school_id')->where(['is_school_admin' => 'yes'])
            ->with('user');
    }


    /**
     * Set the user's first name.
     *
     * @param  string  $value
     * @return void
     */
    public function setSchoolHeadAttribute($value)
    {
        $this->attributes['first_name'] = strtolower($value);
    }


    public function lga()
    {
        return $this->hasOne(StateLga::class, 'id', 'state_lga_id');
    }

    public function schoolType()
    {
        return $this->hasOne(SchoolType::class, 'id', 'school_type_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'school_id', 'id');
    }

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'school_id', 'id');
    }

    public function schoolAdmissionCategory()
    {
        return $this->hasOne(SchoolAdmissionCategory::class, 'id', 'school_admission_category_id');
    }

    public function placementQuotas(): HasMany
    {
        return $this->hasMany(PlacementQuota::class);
    }

    public function cachment_areas()
    {
        return $this->hasMany(Placement::class, 'pry_sch_id', 'id');
    }

    public function bece_cachment_areas()
    {
        return $this->hasMany(BecePlacement::class, 'from_sch_id', 'id');
    }

    public function schoolInfrastructure(): HasMany
    {
        return $this->hasMany(SchoolInfastructure::class, 'school_id', 'id');
    }

    public function studentPlacement(): HasMany
    {
        return $this->hasMany(ScreeningTestApplicantPlacement::class, 'prev_school_id', 'id');
    }

    public function studentPlacementSecondary(): HasMany
    {
        return $this->hasMany(ScreeningTestApplicantPlacement::class, 'school_placed', 'id');
    }

    public function beceStudentPlacement(): HasMany
    {
        return $this->hasMany(BecePlacement::class, 'from_sch_id', 'id');
    }

    public function beceStudentPlacementSeniorSecondary(): HasMany
    {
        return $this->hasMany(BecePlacement::class, 'to_sch_id', 'id');
    }

    // public function studentPlacementSecondaryCount():HasMany
    // {
    //     return $this->hasMany(StudentPlacement::class, 'school_placed', 'id');
    // }

    public function schoolCertificate(): HasOne
    {
        return $this->hasOne(SchoolCertificate::class);
    }

    public function admissionSchoolCutoff(): HasOne
    {
        return $this->hasOne(AdmissionSchoolCutOff::class);
    }

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class, 'prev_sch_id', 'id');
    }
    public function schoolDistribution()
    {
        return $this->hasMany(SchScriptDistribution::class, 'school_id', 'id');
    }

    public function allocatedSchools()
    {
        return $this->belongsTo(School::class, 'mapped_sch_id', 'id');
    }


    public function catchmentSeconadrySchools()
    {
        return $this->belongsToMany(School::class, 'school_catchement_areas',  'pry_sch_id', 'sec_sch_id');
    }

    public function catchmentBeceSeconadrySchools()
    {
        return $this->belongsToMany(School::class, 'bece_catchement_areas',  'from_sch_id', 'to_sch_id');
    }

    public function registration()
    {
        return $this->hasMany(Registration::class, 'school_id', 'id');
    }
}
