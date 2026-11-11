<?php

namespace App\Http\Requests\Admin\Setting;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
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
            'title' => 'required|max:120|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
            'description' => 'required|max:500|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
            'keyword' => 'required|max:500|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
            'logo' => 'image|mimes:jpg,jpeg,gif,png|max:2048',
            'icon' => 'image|mimes:jpg,jpeg,gif,png|max:2048',

        ];
    }
}
