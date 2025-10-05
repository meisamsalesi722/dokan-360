<?php

namespace App\Http\Requests\Admin\Market;

use Illuminate\Foundation\Http\FormRequest;

class CopanRequest extends FormRequest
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
            'code' => 'required|max:120|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
            'amount_type' => 'required|numeric|in:0,1',
            'amount' => [(request()->amount_type == 0) ? 'max:100' : '' , 'numeric' , 'required'],
            'discount_ceiling'=> 'required|max:10000000000000|min:1|numeric',
            'status'=> 'required|numeric|in:0,1',
            'type'=> 'required|numeric|in:0,1',
            'start_date'=> 'required|numeric',
            'end_date'=> 'required|numeric',
            'user_id'=>  'required_if:type,==,1|regex:/^[0-9]+$/u|exists:users,id',
        ];
    }

    public function attributes(){
        return [
            'amount' => 'میزان تخفیف',

        ];
    }
}
