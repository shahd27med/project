<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;     // اي حد مسموح ليه يستخدم الطلب 
    } 

    public function rules(): array
    {
        return [
            'title' => 'required|min:3|unique:posts,title',
            'description' => 'required|min:10',
            'created_by' => 'required|string|min:2',
            // user_id will be set automatically from auth()->id() in the controller
        ];
    }
}
