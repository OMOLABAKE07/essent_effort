<?php

namespace App\Listeners;

use App\Events\SyncConfiguration;
use App\Models\Division;
use App\Models\ResultAffective;
use App\Models\ResultCommentNomenclature;
use App\Models\ResultGrade;
use App\Models\ResultMarksConfiguration;
use App\Models\ResultPsychomotor;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ResultConfigurationListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(SyncConfiguration $event)
    {
        $sestermId = $event->sessionterm->id;
            $ca_content = [
                            'ca1'=> [
                                'display_name'=> 'C.A',
                                'max_score' => 30,
                                'entities' => [
                                    'entity1'=> [
                                        'display_name'=> 'C.A',
                                        'max_score' => 30,
                                    ]
                                ]
                            ]
                        ];

        $divisions = Division::select('*')->get();

        // this populates record in the result configuration settings table

        foreach ($divisions as $division) {

            $result_marks = ResultMarksConfiguration::firstOrNew([
                'division_id' => $division->id,
                'session_term_id' => $sestermId
            ]);

            $result_marks->exam_max_score = 70;
            $result_marks->ca_max_score = 30;
            $result_marks->no_of_ca = 1;
            $result_marks->ca_content = json_encode($ca_content);
            $result_marks->session_term_id = $sestermId;
            $result_marks->division_id = $division->id;

            $result_marks->save();
        }

        $psychomotor = [
            [
                'name' => 'Handwriting',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Games & Sports',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Fluency',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Handling of Tools',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Drawing & Painting',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Crafts',
                'status' => 'active',
                'session_term_id' => $sestermId
            ]
        ];

        $affective = [
            [
                'name' => 'Punctuality',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Neatness',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Honesty',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Self Control',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Attentiveness in Class',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
            [
                'name' => 'Leadership',
                'status' => 'active',
                'session_term_id' => $sestermId
            ],
        ];

        // this populates records in the result affectives table
        foreach ($affective as $key => $value) {
            ResultAffective::firstOrCreate($value);
        }

        // this populates records in the result grades table
        foreach ($psychomotor as $key => $value) {
            ResultPsychomotor::firstOrCreate($value);
        }

        //insert record to result nomenclature table
        $nomenclatures = [
            ['name' => 'Head of School','status' => 'active'],
            ['name' => 'Class Teacher','status' => 'active'],
        ];

        foreach($nomenclatures as $value){
            ResultCommentNomenclature::firstOrCreate([
                'position_name' => $value['name'],
                'status' => $value['status'],
            ]);
        }

        $grades = [
            [
            'min_score' => 80,
            'max_score' => 100,
            'grade' => 'A',
            'remark' => 'Excellent',
            'session_term_id' => $sestermId,
            'status' => 'active',
            'division_id' => ''
            ],
            [
                'min_score' => 60,
                'max_score' => 79,
                'grade' => 'B',
                'remark' => 'Very Good',
                'session_term_id' => $sestermId,
                'status' => 'active',
                'division_id' =>''
            ],
            [
                'min_score' => 50,
                'max_score' => 59,
                'grade' => 'C',
                'remark' => 'Good',
                'session_term_id' => $sestermId,
                'status' => 'active',
                'division_id' => ''
            ],
            [
                'min_score' => 45,
                'max_score' => 49,
                'grade' => 'D',
                'remark' => 'Fair',
                'session_term_id' => $sestermId,
                'status' => 'active',
                'division_id' => ''
            ],
            [
                'min_score' => 40,
                'max_score' => 44,
                'grade' => 'E',
                'remark' => 'Poor',
                'session_term_id' => $sestermId,
                'status' => 'active',
                'division_id' => ''
            ],
            [
                'min_score' => 0,
                'max_score' => 39,
                'grade' => 'F',
                'remark' => 'Very Poor',
                'session_term_id' => $sestermId,
                'status' => 'active',
                'division_id' => ''
            ]
        ];

        // this populates records in the result grades table
        // foreach ($grades as $grade) {
        //     foreach ($divisions as $division) {
        //         $grade['division_id'] = $division->id;

        //     }
        //     $result_grade = ResultGrade::firstOrCreate($grade);
        // }
    }
}
