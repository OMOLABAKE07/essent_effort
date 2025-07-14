<?php

namespace Database\Seeders;

use App\Models\ClassSchool;
use App\Models\Registration;
use App\Models\School;
use App\Models\Session;
use App\Models\Student;
use App\Models\StudentNumberManager;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        // get AllSchools 
        $allSchools = School::where(['school_category' => 'public', 'school_type_id' => 3])->get();
        
        // build the sessions with the correspionding classes
        $sessionArray = [
            'JSS 1' => 7,
            'JSS 2' => 6,
            'JSS 3' => 5,
            'SSS 1' => 4,
            'SSS 2' => 3,
            'SSS 3' => 2,
            'PRY 1' => 7,
            'PRY 2' => 6,
            'PRY 3' => 5,
            'PRY 4' => 4,
            'PRY 5' => 3,
            'PRY 6' => 2,
            'CRECHE 1' => 7,
            'CRECHE 2' => 6,
            'KG 1' => 7,
            'KG 2' => 6
        ];
        $activeSession = getActiveSessionTerm()->id;
        foreach ($allSchools as $key => $value) {
            // get All student in a school
            $allStudent = Student::where('school_id', $value->id)->get();
            foreach ($allStudent as $key => $student) {
                // get the class of the student
                $std = Registration::join('class_schools as cs', 'cs.id', 'registrations.class_school_id')
                    ->join('students as s', 's.user_id', 'registrations.user_id')
                    ->join('class_descriptions as cd', 'cd.id', 'cs.class_description_id')
                    ->join('class_programmes as cp', 'cp.id', 'cd.class_programme_id')
                    ->join('classes as c', 'c.id', 'cp.classes_id')
                    ->select('c.id', 'c.name', 'cs.school_id')
                    ->where(['s.user_id'=> $student->user_id, 
                            'session_term_id' => $activeSession])
                    ->whereNull('s.entry_session_id')->first();

                    if($std){
                        $student->update([
                            'entry_session_id' =>  $sessionArray[$std->name]
                        ]);
                    }

            }
           
        }

    }
}
