<?php

namespace App\Http\Requests\Admin\Content;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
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
        if($this->method() == 'post'){
            return [
                'title' => 'required|max:200|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
                'url' => 'required|max:500|min:5',
                'status' => 'required|numeric|in:0,1',
                'position' => 'required|numeric',
                'image' => 'required|image|mimes:jpg,jpeg,gif,png|max:2048',

            ];
        }else{
            return [
                'title' => 'required|max:200|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
                'url' => 'required|max:500|min:5',
                'status' => 'required|numeric|in:0,1',
                'position' => 'required|numeric',
                'image' => 'image|mimes:jpg,jpeg,gif,png|max:2048',

            ];
        }
    }
}
