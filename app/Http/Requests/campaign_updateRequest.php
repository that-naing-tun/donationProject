<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class campaign_updateRequest extends FormRequest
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
            'campaign_id'    => 'nullable|exists:campaigns,id',
            'description'     => 'nullable|string',
            'image'           => 'nullable|array|min:1',
            // 'image.*'         => 'image|mimes:jpeg,png,jpg,avif|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/quicktime|max:51200',
        ];
    }

}
