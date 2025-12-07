<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use PhpParser\Node\Expr\Array_;

class ValidateClientRequest extends FormRequest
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
    public function rules(): Array
    {
        return [
            "email" => "required|email",
            "business_name" => "required",
            "monthly_renumeration_budget" => "required",
            "renumeration_type" => "required",
            "is_accommodation_available" => "required",
            "phone_no" => "required",
            "no_of_staff" => "required",
            "years_of_experience" => "required",
            "working_days" => "required",
            "state" => "required",
            "business_address" => "required",
            "job_description" => "required",
            "accommodation_picture" => "required",
            "workspace" => "required",
            'workspace_picture' => "required|max:2048|mimes:png,PNG,jpg,jpeg,gif"
        ];
    }

    public function messages()
    {
        return [
            'email.required' => "Business Name is required",
            'workspace_picture.max' => "Workspace picture should not be more than 2mb"
        ];
    }
}
