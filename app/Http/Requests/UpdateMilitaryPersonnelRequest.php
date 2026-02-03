<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMilitaryPersonnelRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'service_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('military_personnel')->ignore($this->route('personnel')),
            ],
            'full_name' => 'required|string|max:255',
            'rank' => 'required|string|max:100',
            'unit' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'service_start_date' => 'required|date|before_or_equal:today',
            'gender' => 'required|in:male,female',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'service_number.required' => 'Личный номер обязателен',
            'service_number.unique' => 'Такой личный номер уже существует',
            'full_name.required' => 'ФИО обязательно',
            'rank.required' => 'Звание обязательно',
            'unit.required' => 'Подразделение обязательно',
            'birth_date.required' => 'Дата рождения обязательна',
            'birth_date.before' => 'Дата рождения должна быть в прошлом',
            'service_start_date.required' => 'Дата начала службы обязательна',
            'gender.required' => 'Пол обязателен',
            'gender.in' => 'Недопустимое значение пола',
            'email.email' => 'Некорректный формат email',
        ];
    }
}
