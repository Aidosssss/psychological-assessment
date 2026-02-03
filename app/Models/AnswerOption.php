<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnswerOption extends Model
{
    protected $fillable = [
        'question_id',
        'option_text',
        'score',
        'order',
    ];

    protected $casts = [
        'score' => 'integer',
        'order' => 'integer',
    ];

    /**
     * One-to-many: Вариант ответа принадлежит вопросу
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
