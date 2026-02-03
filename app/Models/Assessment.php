<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'military_personnel_id',
        'psychological_test_id',
        'conducted_by',
        'started_at',
        'completed_at',
        'total_score',
        'percentage_score',
        'stability_level',
        'ai_analysis',
        'recommendations',
        'notes',
        'status',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_score' => 'integer',
        'percentage_score' => 'decimal:2',
    ];

    /**
     * One-to-many: Оценка принадлежит военнослужащему
     */
    public function militaryPersonnel(): BelongsTo
    {
        return $this->belongsTo(MilitaryPersonnel::class);
    }

    /**
     * One-to-many: Оценка использует тест
     */
    public function psychologicalTest(): BelongsTo
    {
        return $this->belongsTo(PsychologicalTest::class);
    }

    /**
     * One-to-many: Оценка проведена пользователем
     */
    public function conductor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'conducted_by');
    }

    /**
     * One-to-many: Оценка имеет много ответов
     */
    public function answers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class);
    }

    /**
     * Получить уровни стабильности
     */
    public static function getStabilityLevels(): array
    {
        return [
            'high' => ['name' => 'Высокий', 'color' => 'green', 'description' => 'Высокая психологическая устойчивость'],
            'moderate' => ['name' => 'Средний', 'color' => 'yellow', 'description' => 'Умеренная психологическая устойчивость'],
            'low' => ['name' => 'Низкий', 'color' => 'orange', 'description' => 'Пониженная психологическая устойчивость'],
            'critical' => ['name' => 'Критический', 'color' => 'red', 'description' => 'Требуется немедленное вмешательство'],
        ];
    }

    /**
     * Получить статусы
     */
    public static function getStatuses(): array
    {
        return [
            'in_progress' => 'В процессе',
            'completed' => 'Завершено',
            'cancelled' => 'Отменено',
        ];
    }

    /**
     * Scope для завершенных оценок
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope для поиска
     */
    public function scopeSearch($query, $search)
    {
        return $query->whereHas('militaryPersonnel', function ($q) use ($search) {
            $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('service_number', 'like', "%{$search}%");
        });
    }

    /**
     * Scope для фильтрации по уровню стабильности
     */
    public function scopeByStabilityLevel($query, $level)
    {
        return $query->where('stability_level', $level);
    }

    /**
     * Scope для фильтрации по дате
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Проверка завершенности
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Получить продолжительность теста
     */
    public function getDurationAttribute(): ?string
    {
        if ($this->started_at && $this->completed_at) {
            return $this->started_at->diff($this->completed_at)->format('%H:%I:%S');
        }
        return null;
    }
}
