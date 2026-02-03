<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentAnswer;

/**
 * AI-сервис для анализа психологической устойчивости
 * Использует rule-based логику для оценки
 */
class PsychologicalAnalysisService
{
    /**
     * Пороговые значения для определения уровня стабильности
     */
    private const STABILITY_THRESHOLDS = [
        'high' => 75,      // >= 75% - высокая устойчивость
        'moderate' => 50,  // >= 50% - умеренная устойчивость
        'low' => 25,       // >= 25% - низкая устойчивость
        // < 25% - критический уровень
    ];

    /**
     * Веса категорий для итогового расчета
     */
    private const CATEGORY_WEIGHTS = [
        'anxiety' => 1.5,      // Тревожность - повышенный вес
        'stress' => 1.5,       // Стресс - повышенный вес
        'depression' => 2.0,   // Депрессия - высокий вес
        'resilience' => 1.2,   // Устойчивость
        'motivation' => 1.0,   // Мотивация
        'aggression' => 1.8,   // Агрессивность - повышенный вес
        'social' => 1.0,       // Социальная адаптация
    ];

    /**
     * Ключевые слова для анализа текстовых ответов
     */
    private const NEGATIVE_KEYWORDS = [
        'никогда',
        'ненавижу',
        'страх',
        'боюсь',
        'тревога',
        'паника',
        'одиночество',
        'безнадежно',
        'устал',
        'не могу',
        'сложно',
        'проблемы',
        'конфликт',
        'агрессия',
        'злость',
        'раздражение',
        'бессонница',
        'кошмары',
        'плохо',
        'ужас',
        'депрессия',
    ];

    private const POSITIVE_KEYWORDS = [
        'хорошо',
        'отлично',
        'справляюсь',
        'уверен',
        'спокойно',
        'поддержка',
        'друзья',
        'семья',
        'радость',
        'счастье',
        'надежда',
        'энергия',
        'мотивация',
        'цель',
        'успех',
        'контроль',
        'стабильно',
        'баланс',
        'гармония',
    ];

    /**
     * Проанализировать оценку и рассчитать результаты
     */
    public function analyzeAssessment(Assessment $assessment): array
    {
        $answers = $assessment->answers()->with(['question', 'answerOption'])->get();

        if ($answers->isEmpty()) {
            return [
                'total_score' => 0,
                'percentage_score' => 0,
                'stability_level' => 'critical',
                'ai_analysis' => 'Недостаточно данных для анализа',
                'recommendations' => 'Необходимо пройти тестирование',
                'category_scores' => [],
            ];
        }

        // Расчет баллов по категориям
        $categoryScores = $this->calculateCategoryScores($answers);

        // Анализ текстовых ответов
        $textAnalysis = $this->analyzeTextAnswers($answers);

        // Расчет общего балла с учетом весов
        $totalScore = $this->calculateWeightedScore($categoryScores);

        // Расчет максимально возможного балла
        $maxScore = $this->calculateMaxScore($assessment);

        // Процент
        $percentageScore = $maxScore > 0 ? round(($totalScore / $maxScore) * 100, 2) : 0;

        // Корректировка на основе текстового анализа
        $percentageScore = $this->adjustScoreByTextAnalysis($percentageScore, $textAnalysis);

        // Определение уровня стабильности
        $stabilityLevel = $this->determineStabilityLevel($percentageScore, $categoryScores);

        // Генерация AI-анализа
        $aiAnalysis = $this->generateAIAnalysis($categoryScores, $textAnalysis, $stabilityLevel);

        // Генерация рекомендаций
        $recommendations = $this->generateRecommendations($categoryScores, $stabilityLevel);

        return [
            'total_score' => $totalScore,
            'percentage_score' => $percentageScore,
            'stability_level' => $stabilityLevel,
            'ai_analysis' => $aiAnalysis,
            'recommendations' => $recommendations,
            'category_scores' => $categoryScores,
            'text_analysis' => $textAnalysis,
        ];
    }

    /**
     * Расчет баллов по категориям
     */
    private function calculateCategoryScores($answers): array
    {
        $categoryScores = [];
        $categoryCounts = [];

        foreach ($answers as $answer) {
            $category = $answer->question->category ?? 'general';

            if (!isset($categoryScores[$category])) {
                $categoryScores[$category] = 0;
                $categoryCounts[$category] = 0;
            }

            $score = $answer->score;

            // Учет обратной шкалы
            if ($answer->question->is_reverse_scored) {
                $maxOptionScore = $answer->question->answerOptions->max('score') ?? 5;
                $score = $maxOptionScore - $score;
            }

            $categoryScores[$category] += $score * $answer->question->weight;
            $categoryCounts[$category]++;
        }

        // Нормализация баллов
        foreach ($categoryScores as $category => $score) {
            if ($categoryCounts[$category] > 0) {
                $categoryScores[$category] = round($score / $categoryCounts[$category], 2);
            }
        }

        return $categoryScores;
    }

    /**
     * Анализ текстовых ответов
     */
    private function analyzeTextAnswers($answers): array
    {
        $negativeCount = 0;
        $positiveCount = 0;
        $totalTextAnswers = 0;

        foreach ($answers as $answer) {
            if (!empty($answer->text_answer)) {
                $totalTextAnswers++;
                $text = mb_strtolower($answer->text_answer);

                foreach (self::NEGATIVE_KEYWORDS as $keyword) {
                    if (mb_strpos($text, $keyword) !== false) {
                        $negativeCount++;
                    }
                }

                foreach (self::POSITIVE_KEYWORDS as $keyword) {
                    if (mb_strpos($text, $keyword) !== false) {
                        $positiveCount++;
                    }
                }
            }
        }

        return [
            'negative_count' => $negativeCount,
            'positive_count' => $positiveCount,
            'total_text_answers' => $totalTextAnswers,
            'sentiment_score' => $totalTextAnswers > 0
                ? round(($positiveCount - $negativeCount) / max($positiveCount + $negativeCount, 1) * 100, 2)
                : 0,
        ];
    }

    /**
     * Расчет взвешенного балла
     */
    private function calculateWeightedScore(array $categoryScores): int
    {
        $weightedScore = 0;
        $totalWeight = 0;

        foreach ($categoryScores as $category => $score) {
            $weight = self::CATEGORY_WEIGHTS[$category] ?? 1.0;
            $weightedScore += $score * $weight;
            $totalWeight += $weight;
        }

        return $totalWeight > 0 ? (int) round($weightedScore) : 0;
    }

    /**
     * Расчет максимального балла
     */
    private function calculateMaxScore(Assessment $assessment): int
    {
        $test = $assessment->psychologicalTest()->with('questions.answerOptions')->first();

        if (!$test) {
            return 100;
        }

        $maxScore = 0;
        foreach ($test->questions as $question) {
            $maxOptionScore = $question->answerOptions->max('score') ?? 5;
            $weight = self::CATEGORY_WEIGHTS[$question->category ?? 'general'] ?? 1.0;
            $maxScore += $maxOptionScore * $question->weight * $weight;
        }

        return max($maxScore, 1);
    }

    /**
     * Корректировка балла на основе текстового анализа
     */
    private function adjustScoreByTextAnalysis(float $score, array $textAnalysis): float
    {
        if ($textAnalysis['total_text_answers'] === 0) {
            return $score;
        }

        // Корректировка до ±10% на основе sentiment
        $adjustment = $textAnalysis['sentiment_score'] * 0.1;

        return max(0, min(100, $score + $adjustment));
    }

    /**
     * Определение уровня стабильности
     */
    private function determineStabilityLevel(float $percentageScore, array $categoryScores): string
    {
        // Проверка критических категорий
        $criticalCategories = ['depression', 'aggression', 'anxiety'];
        foreach ($criticalCategories as $category) {
            if (isset($categoryScores[$category]) && $categoryScores[$category] < 1) {
                return 'critical';
            }
        }

        if ($percentageScore >= self::STABILITY_THRESHOLDS['high']) {
            return 'high';
        } elseif ($percentageScore >= self::STABILITY_THRESHOLDS['moderate']) {
            return 'moderate';
        } elseif ($percentageScore >= self::STABILITY_THRESHOLDS['low']) {
            return 'low';
        }

        return 'critical';
    }

    /**
     * Генерация AI-анализа
     */
    private function generateAIAnalysis(array $categoryScores, array $textAnalysis, string $stabilityLevel): string
    {
        $analysis = [];

        // Общая оценка
        $levelDescriptions = [
            'high' => 'Психологическая устойчивость военнослужащего находится на высоком уровне.',
            'moderate' => 'Психологическая устойчивость находится на среднем уровне с некоторыми областями для улучшения.',
            'low' => 'Выявлен пониженный уровень психологической устойчивости, требуется внимание специалиста.',
            'critical' => 'ВНИМАНИЕ! Критический уровень психологической устойчивости. Требуется немедленное вмешательство специалиста.',
        ];

        $analysis[] = $levelDescriptions[$stabilityLevel];

        // Анализ по категориям
        $categoryNames = [
            'anxiety' => 'Тревожность',
            'stress' => 'Стрессоустойчивость',
            'depression' => 'Эмоциональное состояние',
            'resilience' => 'Психологическая устойчивость',
            'motivation' => 'Мотивация',
            'aggression' => 'Контроль агрессии',
            'social' => 'Социальная адаптация',
        ];

        $concerns = [];
        $strengths = [];

        foreach ($categoryScores as $category => $score) {
            $name = $categoryNames[$category] ?? $category;
            if ($score < 2) {
                $concerns[] = $name;
            } elseif ($score >= 4) {
                $strengths[] = $name;
            }
        }

        if (!empty($strengths)) {
            $analysis[] = 'Сильные стороны: ' . implode(', ', $strengths) . '.';
        }

        if (!empty($concerns)) {
            $analysis[] = 'Области, требующие внимания: ' . implode(', ', $concerns) . '.';
        }

        // Анализ текстовых ответов
        if ($textAnalysis['total_text_answers'] > 0) {
            if ($textAnalysis['sentiment_score'] < -30) {
                $analysis[] = 'Текстовые ответы указывают на преобладание негативных эмоций.';
            } elseif ($textAnalysis['sentiment_score'] > 30) {
                $analysis[] = 'Текстовые ответы демонстрируют позитивный настрой.';
            }
        }

        return implode(' ', $analysis);
    }

    /**
     * Генерация рекомендаций
     */
    private function generateRecommendations(array $categoryScores, string $stabilityLevel): string
    {
        $recommendations = [];

        // Общие рекомендации по уровню
        switch ($stabilityLevel) {
            case 'critical':
                $recommendations[] = '⚠️ СРОЧНО: Необходима консультация психолога/психиатра.';
                $recommendations[] = 'Рекомендуется временное освобождение от боевых дежурств.';
                $recommendations[] = 'Обеспечить постоянное наблюдение и поддержку.';
                break;
            case 'low':
                $recommendations[] = 'Рекомендуется индивидуальная работа с психологом.';
                $recommendations[] = 'Проведение релаксационных техник и упражнений.';
                $recommendations[] = 'Повторное тестирование через 2 недели.';
                break;
            case 'moderate':
                $recommendations[] = 'Профилактические занятия по психологической подготовке.';
                $recommendations[] = 'Групповые тренинги по стрессоустойчивости.';
                $recommendations[] = 'Повторное тестирование через месяц.';
                break;
            case 'high':
                $recommendations[] = 'Поддержание текущего уровня психологической устойчивости.';
                $recommendations[] = 'Плановое тестирование через 3 месяца.';
                break;
        }

        // Специфические рекомендации по категориям
        foreach ($categoryScores as $category => $score) {
            if ($score < 2) {
                switch ($category) {
                    case 'anxiety':
                        $recommendations[] = 'Техники управления тревогой и дыхательные упражнения.';
                        break;
                    case 'stress':
                        $recommendations[] = 'Программа по развитию стрессоустойчивости.';
                        break;
                    case 'depression':
                        $recommendations[] = 'Мониторинг эмоционального состояния, при необходимости - медикаментозная поддержка.';
                        break;
                    case 'aggression':
                        $recommendations[] = 'Тренинг по управлению гневом и эмоциями.';
                        break;
                    case 'social':
                        $recommendations[] = 'Мероприятия по улучшению социальной адаптации в коллективе.';
                        break;
                }
            }
        }

        return implode("\n", array_unique($recommendations));
    }

    /**
     * Получить статистику по подразделению
     */
    public function getUnitStatistics(string $unit): array
    {
        $assessments = Assessment::whereHas('militaryPersonnel', function ($q) use ($unit) {
            $q->where('unit', $unit);
        })->completed()->get();

        if ($assessments->isEmpty()) {
            return [
                'total_assessments' => 0,
                'average_score' => 0,
                'stability_distribution' => [],
            ];
        }

        $stabilityDistribution = $assessments->groupBy('stability_level')
            ->map(fn($group) => $group->count())
            ->toArray();

        return [
            'total_assessments' => $assessments->count(),
            'average_score' => round($assessments->avg('percentage_score'), 2),
            'stability_distribution' => $stabilityDistribution,
        ];
    }

    /**
     * Получить тренд по военнослужащему
     */
    public function getPersonnelTrend(int $personnelId): array
    {
        $assessments = Assessment::where('military_personnel_id', $personnelId)
            ->completed()
            ->orderBy('completed_at')
            ->get(['completed_at', 'percentage_score', 'stability_level']);

        return $assessments->map(function ($assessment) {
            return [
                'date' => $assessment->completed_at->format('Y-m-d'),
                'score' => $assessment->percentage_score,
                'level' => $assessment->stability_level,
            ];
        })->toArray();
    }
}
