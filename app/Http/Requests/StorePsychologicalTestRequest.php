<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePsychologicalTestRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:psychological_tests,code',
            'description' => 'nullable|string|max:2000',
            'instructions' => 'nullable|string|max:5000',
            'time_limit' => 'nullable|integer|min:1|max:300',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Название теста обязательно',
            'code.required' => 'Код теста обязателен',
            'code.unique' => 'Такой код теста уже существует',
            'time_limit.min' => 'Лимит времени должен быть не менее 1 минуты',
            'time_limit.max' => 'Лимит времени не может превышать 300 минут',
        ];
    }
}
