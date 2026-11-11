<?php

namespace App\Http\Requests\Admin\Notify;

use Illuminate\Foundation\Http\FormRequest;

class EmailFileRequest extends FormRequest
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
        if($this->isMethod('post')){
            
            return [
                'status' => 'required|numeric|in:0,1',
                'importance' => 'required|numeric|in:0,1',
                'file' => 'required|mimes:jpg,jpeg,gif,png,zip,pdf,docs,doc|max:4096|unique:public_mail_file,file_size',


            ];
        }else{
            return [
                'status' => 'required|numeric|in:0,1',
                'importance' => 'required|numeric|in:0,1',
                'file' => 'mimes:jpg,jpeg,gif,png,zip,pdf,docs,doc|max:4096|unique:public_mail_file,file_path',
            ];
        }
    }
}
