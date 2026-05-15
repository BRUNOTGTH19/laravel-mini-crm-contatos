<?php

namespace App\Infrastructure\Contacts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email,' . $this->route('id'),
            'phone' => 'required|string|min:10',
        ];
    }
}
