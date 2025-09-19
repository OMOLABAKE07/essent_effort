<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MassEducationCenterRequest extends FormRequest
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
            'center_name' => 'nullable|string|max:255',
            'center_type' => 'required|in:public,private',
            'managed_by' => 'required|in:ngo,private_organization,government',
            'center_logo' => 'nullable|string',
            'lga_id' => 'nullable|integer|exists:state_lgas,id',
            'center_type_id' => 'required|integer|exists:ame_center_types,center_type_id',
            'head_fname' => 'required|string|max:255',
            'head_mname' => 'nullable|string|max:255',
            'head_lname' => 'required|string|max:255',
            'head_email' => 'required|email',
            'head_phone' => 'nullable|string|max:20',
            'head_image' => 'nullable|string',
            'sex' => 'nullable|string',
        ];
    }


    public function messages(): array
    {
        return [
            'center_name.string' => 'The center name must be a string.',
            'center_name.max' => 'The center name must not exceed 255 characters.',
            'center_type.required' => 'The center type is required.',
            'center_type.in' => 'The center type must be either "public" or "private".',
            'managed_by.required' => 'The managed by field is required.',
            'managed_by.in' => 'The managed by field must be one of "ngo", "private_organization", or "government".',
            'center_logo.string' => 'The center logo must be a string.',
            'lga_id.integer' => 'The LGA ID must be an integer.',
            'lga_id.exists' => 'The selected LGA ID does not exist.',
            'center_type_id.required' => 'The center type ID is required.',
            'center_type_id.integer' => 'The center type ID must be an integer.',
            'center_type_id.exists' => 'The selected center type ID does not exist.',
            'head_fname.required' => 'The head\'s first name is required.',
            'head_fname.string' => 'The head\'s first name must be a string.',
            'head_fname.max' => 'The head\'s first name must not exceed 255 characters.',
            'head_mname.string' => 'The head\'s middle name must be a string.',
            'head_mname.max' => 'The head\'s middle name must not exceed 255 characters.',
            'head_lname.required' => 'The head\'s last name is required.',
            'head_lname.string' => 'The head\'s last name must be a string.',
            'head_lname.max' => 'The head\'s last name must not exceed 255 characters.',
            'head_email.required' => 'The head\'s email is required.',
            'head_email.email' => 'The head\'s email must be a valid email address.',
            'head_email.unique' => 'The head\'s email is already taken.',
            'head_phone.string' => 'The head\'s phone number must be a string.',
            'head_phone.max' => 'The head\'s phone number must not exceed 20 characters.',
            'head_image.string' => 'The head\'s image must be a string.',
            'sex.string' => 'The sex must be a string.',
        ];
    }
}
