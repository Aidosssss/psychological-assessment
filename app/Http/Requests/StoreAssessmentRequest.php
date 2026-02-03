<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentRequest extends FormRequest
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
            'military_personnel_id' => 'required|exists:military_personnel,id',
            'psychological_test_id' => 'required|exists:psychological_tests,id',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'military_personnel_id.required' => 'Военнослужащий обязателен',
            'military_personnel_id.exists' => 'Выбранный военнослужащий не найден',
            'psychological_test_id.required' => 'Тест обязателен',
            'psychological_test_id.exists' => 'Выбранный тест не найден',
        ];
    }
}
