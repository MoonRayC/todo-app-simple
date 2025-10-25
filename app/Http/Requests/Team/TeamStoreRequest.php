<?php

namespace App\Http\Requests\Team;

use Illuminate\Foundation\Http\FormRequest;

class TeamStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => 'required|string|max:255',
            'members'         => 'array',
            'members.*.email' => 'required|email',
            'members.*.role'  => 'nullable|string|max:100',
        ];
    }
}
