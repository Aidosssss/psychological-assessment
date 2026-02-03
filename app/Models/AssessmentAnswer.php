<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentAnswer extends Model
{
    protected $fillable = [
        'assessment_id',
        'question_id',
        'answer_option_id',
        'text_answer',
        'scale_value',
        'score',
    ];

    protected $casts = [
        'scale_value' => 'integer',
        'score' => 'integer',
    ];

    /**
     * One-to-many: Ответ принадлежит оценке
     */
    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    /**
     * One-to-many: Ответ на вопрос
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * One-to-many: Выбранный вариант ответа
     */
    public function answerOption(): BelongsTo
    {
        return $this->belongsTo(AnswerOption::class);
    }
}
