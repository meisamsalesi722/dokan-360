<?php

namespace App\Http\Requests\Admin\Market;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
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
                'name' => 'required|max:120|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
                'introduction' => 'required|max:10000|min:5',
                'image' => 'required|image|mimes:jpg,jpeg,gif,png|max:2048',
                'status' => 'required|numeric|in:0,1',
                'tags' => 'required|regex:/^[ا-یa-zA-Z0-9ء-ي.,؟?()\- ]+$/u',
                'marketable' => 'required|numeric|in:0,1',
                'veight' => 'required|numeric',
                'length' => 'required|numeric',
                'width' => 'required|numeric',
                'height' => 'required|numeric',
                'price' => 'required|numeric',
                'category_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:product_categories,id',
                'brand_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:brands,id',
                'published_at' => 'required|numeric',
                'meta_key.*' => 'required',
                'meta_value.*' => 'required',
                'unit.*' => 'nullable',




            ];
        }else{
            return [
                'name' => 'required|max:120|min:2|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
                'introduction' => 'required|max:10000|min:5',
                'image' => 'image|mimes:jpg,jpeg,gif,png|max:2048',
                'status' => 'required|numeric|in:0,1',
                'tags' => 'required|regex:/^[ا-یa-zA-Z0-9\-0-9ء-ي.,؟? ]+$/u',
                'marketable' => 'required|numeric|in:0,1',
                'veight' => 'required|numeric',
                'length' => 'required|numeric',
                'width' => 'required|numeric',
                'height' => 'required|numeric',
                'price' => 'required|numeric',
                'category_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:product_categories,id',
                'brand_id' => 'required|min:1|regex:/^[0-9]+$/u|exists:brands,id',
                'published_at' => 'required|numeric',
                'meta_key.*' => 'required',
                'meta_value.*' => 'required',
                'unit.*' => 'nullable',



            ];
        }
    }
}
