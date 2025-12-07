<?php

namespace App\Http\Requests;

use App\Models\Mobile\Chat;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetMessageRequest extends FormRequest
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
            'chat_identity' => [
                'required',
                Rule::exists(Chat::class, 'identity'),
            ],
            'page' => ['numeric'],
            'page_size' => ['nullable', 'page_size'],
        ];
    }
}
