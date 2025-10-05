<?php

namespace App\Http\Requests\Customer\Profile;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnswerTicketRequest extends FormRequest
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
                        'description' => 'required|max:1500|min:5|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,<>\/;\n\r&؟? ]+$/u',

        ];
    }
}
