<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $admin = $this->route('admin');

        $adminId = $admin instanceof \App\Models\User
            ? $admin->id
            : $admin;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],

            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($adminId),
            ],

            'phone' => [
                'sometimes',
                'required',
                'string',
                'max:11',
                Rule::unique('users', 'phone')->ignore($adminId),
            ],

            'password' => [
                'sometimes',
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'sometimes',
                'required',
                'string',
                Rule::exists('roles', 'name')
                    ->where('guard_name', 'web'),
                Rule::notIn(['super_admin', 'customer']),
            ],
        ];
    }
}
