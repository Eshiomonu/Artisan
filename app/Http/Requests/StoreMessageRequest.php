<?php

namespace App\Http\Requests;

use App\Models\Mobile\Chat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMessageRequest extends FormRequest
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
            'chat_id' => [
                'required',
                Rule::exists(Chat::class, 'identity'),
            ],
            'message' => ['string'],
            'images'   => 'sometimes|array',
            'images.*' => 'mimes:jpg,jpeg,png,pdf,docx|max:2048',
        ];
    }
}
