<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SynTeacherRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "school_code" => "required",
            "teacherData" => "required|array",
            "teacherData.*.staff_id"  => 'required',
            "teacherData.*.lga_id" => "required",
            "teacherData.*.image" => "required",
            "teacherData.*.lname" => "required",
            "teacherData.*.fname" => "required",
            "teacherData.*.email" => "required",
            "teacherData.*.phone" => "required",
            "teacherData.*.dob" => "required",
            "teacherData.*.address" => "required",
            "teacherData.*.sex" => "required",
            "teacherData.*.staff_type" => "required",
            "teacherData.*.date_of_first_appointment" => "required",
            "teacherData.*.major_subject_id" => "required",
            "teacherData.*.specialization_id" => "required",
        ];
    }
}


