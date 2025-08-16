<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class charity_campaignsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
    //  */
    public function rules(): array
    {
        // dd($this->all());
        return [
            'user_id'         => 'required|exists:users,id',
            'charity_id'      => 'required|exists:charities,id',
            'category_id'     => 'required|exists:categories,id',
            'type_id'         => 'required|exists:types,id',
            'title'           => 'required|string|max:255',
            'goal_amount'     => 'required|numeric|min:1',
            'description'     => 'required|string',
            'start_date'      => 'required|date|after:today',
            'end_date'        => 'required|date|after:start_date',
            'image'           => 'required|array|min:1',
            // 'image.*'         => 'image|mimes:jpeg,png,jpg|max:2048',
            'video' => 'required|mimetypes:video/mp4,video/quicktime|max:51200',
            // 'terms' => 'required',
        ];
    }

}
