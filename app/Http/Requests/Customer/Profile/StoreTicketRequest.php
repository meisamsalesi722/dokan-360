<?php

namespace App\Http\Requests\Customer\Profile;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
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
            'subject' => 'required|max:500|min:5|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,<>\/;\n\r&؟? ]+$/u',
            'description' => 'required|max:1500|min:5|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,<>\/;\n\r&؟? ]+$/u',
            'priority_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:ticket_priorities,id',
            'category_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:ticket_categories,id',
            'file' => 'nullable|mimes:jpg,jpeg,gif,png|max:2048',

        ];

    }
}
