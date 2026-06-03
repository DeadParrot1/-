<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(['club_signup', 'franchise', 'feedback', 'vacancy'])],
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[\d\s\+\-\(\)]+$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'club_id' => ['nullable', 'exists:clubs,id'],
            'message' => ['nullable', 'string', 'max:2000'],
            'vacancy_slug' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Укажите ваше имя.',
            'phone.required' => 'Укажите номер телефона.',
            'phone.regex' => 'Некорректный формат телефона.',
            'email.email' => 'Укажите корректный e-mail.',
        ];
    }
}
