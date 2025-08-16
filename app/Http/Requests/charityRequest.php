<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class charityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // dd($this->all());
        return [
            'name'             => 'required|string|max:100',
            'purpose'          => 'required|string',
            'board_member'     => 'nullable|integer',
            'established_date' => 'nullable|date',
            'website_link'     => 'nullable|string|max:100',
            'company_email'    => 'required|email|max:50|unique:charities,company_email',
            'company_phone'    => 'required|string|max:50',
            'company_address'  => 'required|string|max:100',
            'website_link'     => 'nullable|string|max:100',
            'board_member'     => 'nullable|integer',
            'image'           => 'required|array|min:1',
            // 'image.*'         => 'image|mimes:jpeg,png,webp,jpg|max:2048',
            'document'         => 'nullable|mimes:pdf,doc,docx|max:2048',
        ];
    }
}
