<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'psychological_test_id',
        'question_text',
        'question_type',
        'order',
        'weight',
        'category',
        'is_reverse_scored',
        'is_active',
    ];

    protected $casts = [
        'is_reverse_scored' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
        'weight' => 'integer',
    ];

    /**
     * One-to-many: Вопрос принадлежит тесту
     */
    public function psychologicalTest(): BelongsTo
    {
        return $this->belongsTo(PsychologicalTest::class);
    }

    /**
     * One-to-many: Вопрос имеет много вариантов ответа
     */
    public function answerOptions(): HasMany
    {
        return $this->hasMany(AnswerOption::class)->orderBy('order');
    }

    /**
     * One-to-many: Вопрос может иметь много ответов в оценках
     */
    public function assessmentAnswers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class);
    }

    /**
     * Scope для активных вопросов
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope для фильтрации по категории
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Получить типы вопросов
     */
    public static function getQuestionTypes(): array
    {
        return [
            'single_choice' => 'Один вариант ответа',
            'multiple_choice' => 'Несколько вариантов ответа',
            'scale' => 'Шкала',
            'text' => 'Текстовый ответ',
        ];
    }

    /**
     * Получить категории вопросов
     */
    public static function getCategories(): array
    {
        return [
            'anxiety' => 'Тревожность',
            'stress' => 'Стресс',
            'depression' => 'Депрессия',
            'resilience' => 'Устойчивость',
            'motivation' => 'Мотивация',
            'aggression' => 'Агрессивность',
            'social' => 'Социальная адаптация',
        ];
    }
}
