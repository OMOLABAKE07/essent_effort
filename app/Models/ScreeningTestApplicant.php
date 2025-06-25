<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class ScreeningTestApplicant extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function admission(): BelongsTo
    {
        return $this->belongsTo(Admission::class);
    }
    public function subject1(): BelongsTo
    {
        return $this->belongsTo(Subject::class, 'id', 'subject_id1');
    }

    public function tvet(): HasOne
    {
        return $this->hasOne(TechnicalScreeningAdmissionScholarship::class, 'tvet_applicant_id');
    }


    public function school_choice_one(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_one');
    }


    public function school_choice_two(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_two');
    }


    public function school_choice_three(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'sch_choice_three');
    }


    public function admitted_school(): HasOne
    {
        return $this->hasOne(School::class, 'id', 'admitted_school_id');
    }

    public function trade()
    {
        return $this->hasOne(TechnicalSchoolSubjectMapping::class, 'school_id', 'admitted_school_id');
    }



    public function prev_school(): BelongsTo
    {
        return $this->belongsTo(School::class, 'prev_sch_id', 'id');
    }


    public function prev_school_lga(): BelongsTo
    {
        return $this->belongsTo(StateLga::class, 'prev_sch_lga_id', 'id');
    }


    // public static function boot()
    // {
    //     parent::boot();

    //     static::updated(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //         $admission = Admission::without(['admissionSchoolCutoff'])
    //             ->whereIn('apptype_id', [1, 7])
    //             // ->where('apptype_id', 1)
    //             ->where('id', $applicant->admission_id)->lockForUpdate()->first();

    //         if (empty($applicant->form_number) || $applicant->form_number = "") {
    //             $appCount = $admission->app_counter + 1;
    //             $appType = $admission->apptype_id;
    //             // $session = substr($admission->session->session_name, 0, 4);
    //             $session = explode("/", $admission->session->session_name)[1];
    //             $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);
    //             $applicant->save();

    //             $admission->app_counter = $appCount;
    //             $admission->save();
    //         }
    //         });
    //     });

    //     static::created(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //             $admission = Admission::without(['admissionSchoolCutoff'])
    //             ->whereIn('apptype_id', [1, 7])
    //                 ->where('id', $applicant->admission_id)
    //                 ->lockForUpdate()->first();

    //             if (empty($applicant->form_number) || $applicant->form_number == "") {
    //                 $appCount = $admission->app_counter + 1;
    //                 $appType = $admission->apptype_id;
    //                 $session = explode("/", $admission->session->session_name)[1];
    //                 $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);
    //                 $applicant->save();

    //                 $admission->app_counter = $appCount;
    //                 $admission->save();
    //             }
    //         });
    //     });
    // }

    public static function boot()
    {
        parent::boot();

        static::updated(function ($applicant) {
            DB::transaction(function () use ($applicant) {
                // Lock the admission record for update
                $admission = Admission::without(['admissionSchoolCutoff'])
                    ->whereIn('apptype_id', [1, 7])
                    ->where('id', $applicant->admission_id)
                    ->lockForUpdate()->first();

                if (empty($applicant->form_number) || $applicant->form_number == "") {
                    // Increment the app counter in a locked transaction
                    $appCount = $admission->app_counter + 1;
                    $appType = $admission->apptype_id;
                    $session = explode("/", $admission->session->session_name)[1];

                    // Generate unique form number
                    $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);

                    // Save applicant with new form number
                    $applicant->save();

                    // Update the admission counter
                    $admission->app_counter = $appCount;
                    $admission->save();
                }
            });
        });

        static::created(function ($applicant) {
            DB::transaction(function () use ($applicant) {
                // Lock the admission record for update
                $admission = Admission::without(['admissionSchoolCutoff'])
                    ->whereIn('apptype_id', [1, 7])
                    ->where('id', $applicant->admission_id)
                    ->lockForUpdate()->first();

                if (empty($applicant->form_number) || $applicant->form_number == "") {
                    // Increment the app counter in a locked transaction
                    $appCount = $admission->app_counter + 1;
                    $appType = $admission->apptype_id;
                    $session = explode("/", $admission->session->session_name)[1];

                    // Generate unique form number
                    $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);

                    // Save applicant with new form number
                    $applicant->save();

                    // Update the admission counter
                    $admission->app_counter = $appCount;
                    $admission->save();
                }
            });
        });
    }


    // public static function boot()
    // {
    //     parent::boot();

    //     static::updated(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //             self::generateUniqueFormNumber($applicant);
    //         });
    //     });

    //     static::created(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //             self::generateUniqueFormNumber($applicant);
    //         });
    //     });
    // }

    // public static function generateUniqueFormNumber($applicant, $attempts = 0)
    // {
    //     // Define a maximum number of attempts to avoid infinite recursion
    //     $maxAttempts = 5;

    //     // Fetch the associated admission with a lock to prevent race conditions
    //     $admission = Admission::without(['admissionSchoolCutoff'])
    //     ->whereIn('apptype_id', [1, 7])
    //         ->where('id', $applicant->admission_id)
    //         ->lockForUpdate()
    //         ->first();

    //     // If the applicant does not have a form_number, we need to generate one
    //     if (empty($applicant->form_number)) {
    //         // Generate a new form_number
    //         $appCount = $admission->app_counter + 1;
    //         $appType = $admission->apptype_id;
    //         $session = explode("/", $admission->session->session_name)[1];
    //         $newFormNumber = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);

    //         // Check if the form_number already exists in the screening_test_applicant table
    //         $formExists = ScreeningTestApplicant::where('form_number', $newFormNumber)->exists();

    //         if ($formExists) {
    //             // If the form_number exists and we haven't exceeded the max attempts, regenerate
    //             if ($attempts < $maxAttempts) {
    //                 // Increment app_counter to ensure uniqueness and avoid re-checking the same form number
    //                 $admission->app_counter++;
    //                 $admission->save(); // Update admission counter

    //                 // Recursively call the function to generate another form_number
    //                 return self::generateUniqueFormNumber($applicant, $attempts + 1);
    //             } else {
    //                 // Handle the case where max attempts are reached (optional)
    //                 throw new \Exception('Max attempts to generate a unique form_number exceeded.');
    //             }
    //         } else {
    //             // Save the form_number if it's unique
    //             $applicant->form_number = $newFormNumber;
    //             $applicant->save();

    //             // Update the admission counter only if we successfully saved the form number
    //             $admission->app_counter = $appCount;
    //             $admission->save();
    //         }
    //     }

    //     return $applicant->form_number; // Return the generated form number
    // }

}
