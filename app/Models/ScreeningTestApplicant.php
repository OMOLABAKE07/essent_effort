<?php

namespace App\Models;

use Doctrine\DBAL\Query\QueryException;
use Exception;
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
    public function subject(): HasOne
    {
        return $this->hasOne(Subject::class, 'id', 'subject_id1');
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

    // public static function boot()
    // {
    //     parent::boot();

    //     static::updated(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //             // Lock the admission record for update
    //             $admission = Admission::without(['admissionSchoolCutoff'])
    //                 ->whereIn('apptype_id', [1, 7])
    //                 ->where('id', $applicant->admission_id)
    //                 ->lockForUpdate()->first();

    //             if (empty($applicant->form_number) || $applicant->form_number == "") {
    //                 // Increment the app counter in a locked transaction
    //                 $appCount = $admission->app_counter + 1;
    //                 $appType = $admission->apptype_id;
    //                 $session = explode("/", $admission->session->session_name)[1];

    //                 // Generate unique form number
    //                 $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);

    //                 // Save applicant with new form number
    //                 $applicant->save();

    //                 // Update the admission counter
    //                 $admission->app_counter = $appCount;
    //                 $admission->save();
    //             }
    //         });
    //     });

    //     static::created(function ($applicant) {
    //         DB::transaction(function () use ($applicant) {
    //             // Lock the admission record for update
    //             $admission = Admission::without(['admissionSchoolCutoff'])
    //                 ->whereIn('apptype_id', [1, 7])
    //                 ->where('id', $applicant->admission_id)
    //                 ->lockForUpdate()->first();

    //             if (empty($applicant->form_number) || $applicant->form_number == "") {
    //                 // Increment the app counter in a locked transaction
    //                 $appCount = $admission->app_counter + 1;
    //                 $appType = $admission->apptype_id;
    //                 $session = explode("/", $admission->session->session_name)[1];

    //                 // Generate unique form number
    //                 $applicant->form_number = 'ST_' . $session . '_' . $appType . '_' . sprintf("%07d", $appCount);

    //                 // Save applicant with new form number
    //                 $applicant->save();

    //                 // Update the admission counter
    //                 $admission->app_counter = $appCount;
    //                 $admission->save();
    //             }
    //         });
    //     });
    // }

    public static function boot()
    {
        parent::boot();

        $generateFormNumber = function ($applicant) {
            if (!empty($applicant->form_number)) {
                return; // Skip if form_number is already set
            }

            DB::transaction(function () use ($applicant) {
                // Lock the admission record for update
                $admission = Admission::without(['admissionSchoolCutoff'])
                    ->whereIn('apptype_id', [1, 7])
                    ->where('id', $applicant->admission_id)
                    ->lockForUpdate()
                    ->first();

                if (!$admission) {
                    throw new Exception('Admission record not found.');
                }

                $maxRetries = 3;
                $retryCount = 0;

                while ($retryCount < $maxRetries) {
                    try {
                        // Increment the app counter
                        $appCount = $admission->app_counter + 1;
                        $appType = $admission->apptype_id;
                        $session = explode('/', $admission->session->session_name)[1];

                        // Generate unique form number
                        $formNumber = 'ST_' . $session . '_' . $appType . '_' . sprintf('%07d', $appCount);

                        // Assign form number and save
                        $applicant->form_number = $formNumber;
                        $applicant->saveQuietly(); // Use saveQuietly to avoid triggering additional events

                        // Update the admission counter
                        $admission->app_counter = $appCount;
                        $admission->save();

                        return; // Success, exit the loop
                    } catch (QueryException $e) {
                        // Check if the error is due to a duplicate form_number
                        if ($e->getCode() == 23000 && strpos($e->getMessage(), 'form_number')) {
                            $retryCount++;
                            continue; // Retry with a new app_counter value
                        }
                        throw $e; // Rethrow other errors
                    }
                }

                throw new Exception('Failed to generate unique form number after retries.');
            });
        };

        static::created($generateFormNumber);
        static::updated($generateFormNumber);
    }


}
