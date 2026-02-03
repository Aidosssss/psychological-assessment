<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAssessmentAnswersRequest extends FormRequest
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
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.answer_option_id' => 'nullable|exists:answer_options,id',
            'answers.*.text_answer' => 'nullable|string|max:1000',
            'answers.*.scale_value' => 'nullable|integer|min:1|max:10',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'answers.required' => 'Необходимо предоставить ответы',
            'answers.min' => 'Необходимо ответить хотя бы на один вопрос',
            'answers.*.question_id.required' => 'ID вопроса обязателен',
            'answers.*.question_id.exists' => 'Вопрос не найден',
            'answers.*.answer_option_id.exists' => 'Вариант ответа не найден',
        ];
    }
}
