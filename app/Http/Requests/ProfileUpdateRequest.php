<?php
namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'   => ['required', 'string', 'max:255'],
            'email'  => [
                'required', 'string', 'lowercase',
                'email', 'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // ✅ Tambahkan field baru
            'phone'  => ['nullable', 'string', 'max:20'],
            'city'   => ['nullable', 'string', 'max:100'],
            'bio'    => ['nullable', 'string', 'max:500'],
        ];
    }
}