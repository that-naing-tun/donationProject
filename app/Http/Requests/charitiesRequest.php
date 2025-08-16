<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CharitiesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'             => 'required|string|max:100',
            // 'status'           => 'required|in:pending,approved,rejected,active,unactive',
            'purpose'          => 'required|string',
            'board_member'     => 'nullable|integer',
            'established_date' => 'nullable|date',
            'website_link'     => 'nullable|string|max:100',
            'company_email'    => 'required|email|max:50',
            'company_phone'    => 'required|string|max:50',
            'company_address'  => 'required|string|max:100',
            'image'           => 'nullable|array|min:1',
            // 'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // 'video'            => 'nullable|mimetypes:video/mp4,video/quicktime|max:51200',
            'document'         => 'nullable|mimes:pdf,doc,docx|max:2048',
        ];
    }
}
