<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class profilesRequest extends FormRequest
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
     */
    public function rules(): array
    {
        // dd($this->user()->id);
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $this->user()->id,
            'password' => 'nullable|string|min:8|confirmed',
            //one image
            // 'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'image' => 'nullable|image|max:2048',
        ];
    }
}
