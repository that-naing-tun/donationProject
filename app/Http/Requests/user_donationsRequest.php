<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class user_donationsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {

        // dd($this->all());
        return [
            'user_id'          => 'required|exists:users,id',
            'campaign_id'      => 'required|exists:campaigns,id',
            'type_id'          => 'required|exists:types,id',
            'fundraise_amount' => 'required|numeric|min:1',
            'operation_amount' => 'nullable|numeric|min:0',
            'image'            => 'required|image|mimes:jpeg,jpg,png,gif|max:2048',
        ];
    }
}
