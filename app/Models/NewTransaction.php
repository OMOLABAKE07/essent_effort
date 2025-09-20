<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewTransaction extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $with = ['payment_schedule', 'payer', 'pay_for'];

    public function payment_schedule()
    {
        return $this->belongsTo(PaymentSchedule::class);
    }


    public function payer()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }


    public function pay_for()
    {
        return $this->belongsTo(User::class, 'paid_for', 'id');
    }

    public static function boot()
	{
		parent::boot();

		static::updated(function ($transaction) {
            if($transaction->status == 'approved' && $transaction->payment_schedule->payment_name->code == 'change_of_data_fee') {
                $activeSesId = getActiveSessionTerm()->session_id;
		        $school_id = request()->user()->teacher->school->id;

                $user = User::with('student', 'registration')
                    ->where('id', $transaction->paid_for)->first();

                if($user) {
                    $userRegistration = Registration::join('class_schools', 'class_schools.id', 'registrations.class_school_id')
                        ->join('class_descriptions as cd', 'cd.id', 'class_schools.class_description_id')
                        ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                        ->join('programmes as p', 'p.id', 'cp.programme_id')
                        ->join('classes as c', 'c.id', 'cp.classes_id')
                        ->where('registrations.user_id', $user->id)
                        ->select('c.name as class_name', 'p.name as programme_name', 'cp.id as class_programme_id')
                        ->orderBy('registrations.id', 'asc')
                        ->get();
    
                    $user->class_name = $userRegistration[count($userRegistration) - 1]->class_name;
                    $user->user_class_programme_id = $userRegistration[count($userRegistration) - 1]->class_programme_id;
                    // $user->user_class_programme_id = $userRegistration[count($userRegistration)-1]->class_programme_id;
                    // $user->class_name = $userRegistration[count($userRegistration)-1]->class_name;
                    $data = [
                        'userRecords' => $user,
                        'relatedClassess' => $userRegistration
                    ];

                    $data = DataUpdaterequest::create(
                        [
                            'initial_data' => $data,
                            'school_id' => $school_id,
                            'userid' => $user->userid,
                            'status' => 'processing',
                            'declination_message' => '',
                            'class_name' => $user->class_name,
                            'class_programme_id' => $user->user_class_programme_id,
                            'session_id' => $activeSesId
                        ]
                    );
                    $data->fresh();

                }

            }
		});
	}
}
