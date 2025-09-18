<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TeachersExcelDataresource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        return [

            "school_name" => $this->school_name,
            "fname" => $this->user->fname,
            "lname" => $this->user->lname,
            "mname" => $this->user->mname,
            'sex' => $this->sex,
            'dob' => $this->dob,
            'stname' => $this->stname,
            'lga_name' => $this->lga_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'date_of_first_appointment' => $this->date_of_first_appointment,
            'date_posted_to_school' => $this->date_posted_to_school,
            'grade_name' => $this->grade_name,
            'emp_name' => $this->emp_name,
            'school_category' => $this->school_category,
            'subject_teachers' => $this->subject_teachers,
            'qualification_name' => $this->qualification_name,
            'tspecial_name' => $this->tspecial_name,
            'year' => $this->year,

        ];
    }
}
