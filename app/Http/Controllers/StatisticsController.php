<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\MilitaryPersonnel;
use App\Models\PsychologicalTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticsController extends Controller
{
    /**
     * Отображение страницы статистики
     */
    public function index(Request $request)
    {
        $period = $request->get('period', 'year');
        $startDate = $this->getStartDate($period);

        // Общая статистика
        $generalStats = $this->getGeneralStats($startDate);

        // Статистика по подразделениям
        $unitStats = $this->getUnitStats($startDate);

        // Статистика по тестам
        $testStats = $this->getTestStats($startDate);

        // Статистика по уровням стабильности
        $stabilityStats = $this->getStabilityStats($startDate);

        // Статистика по месяцам
        $monthlyStats = $this->getMonthlyStats($startDate);

        // Статистика по звания
        $rankStats = $this->getRankStats($startDate);

        // Статистика по возрастным группам
        $ageStats = $this->getAgeStats($startDate);

        // Статистика по стажу службы
        $serviceYearsStats = $this->getServiceYearsStats($startDate);

        // Топ военнослужащих по оценкам
        $topPersonnel = $this->getTopPersonnel($startDate);

        // Критические случаи
        $criticalStats = $this->getCriticalStats($startDate);

        // Сравнительный анализ
        $comparisonStats = $this->getComparisonStats();

        return view('statistics.index', compact(
            'period',
            'generalStats',
            'unitStats',
            'testStats',
            'stabilityStats',
            'monthlyStats',
            'rankStats',
            'ageStats',
            'serviceYearsStats',
            'topPersonnel',
            'criticalStats',
            'comparisonStats'
        ));
    }

    /**
     * API для получения данных графиков
     */
    public function getChartData(Request $request)
    {
        $type = $request->get('type', 'stability');
        $period = $request->get('period', 'year');
        $startDate = $this->getStartDate($period);

        switch ($type) {
            case 'stability':
                $data = $this->getStabilityStats($startDate);
                break;
            case 'monthly':
                $data = $this->getMonthlyStats($startDate);
                break;
            case 'units':
                $data = $this->getUnitStats($startDate);
                break;
            case 'tests':
                $data = $this->getTestStats($startDate);
                break;
            case 'ranks':
                $data = $this->getRankStats($startDate);
                break;
            case 'age':
                $data = $this->getAgeStats($startDate);
                break;
            default:
                $data = [];
        }

        return response()->json($data);
    }

    /**
     * Экспорт статистики в CSV
     */
    public function export(Request $request)
    {
        $period = $request->get('period', 'year');
        $startDate = $this->getStartDate($period);

        $filename = 'statistics_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($startDate) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // Заголовки
            fputcsv($file, ['Статистика оценок психологической устойчивости'], ';');
            fputcsv($file, ['Дата формирования: ' . now()->format('d.m.Y H:i')], ';');
            fputcsv($file, [], ';');

            // Общая статистика
            fputcsv($file, ['ОБЩАЯ СТАТИСТИКА'], ';');
            $generalStats = $this->getGeneralStats($startDate);
            fputcsv($file, ['Всего военнослужащих', $generalStats['total_personnel']], ';');
            fputcsv($file, ['Проведено оценок', $generalStats['total_assessments']], ';');
            fputcsv($file, ['Средний балл', number_format($generalStats['avg_score'], 2)], ';');
            fputcsv($file, [], ';');

            // Статистика по подразделениям
            fputcsv($file, ['СТАТИСТИКА ПО ПОДРАЗДЕЛЕНИЯМ'], ';');
            fputcsv($file, ['Подразделение', 'Количество оценок', 'Средний балл'], ';');
            foreach ($this->getUnitStats($startDate) as $unit) {
                fputcsv($file, [$unit['unit'], $unit['count'], number_format($unit['avg_score'], 2)], ';');
            }
            fputcsv($file, [], ';');

            // Статистика по уровням стабильности
            fputcsv($file, ['РАСПРЕДЕЛЕНИЕ ПО УРОВНЯМ УСТОЙЧИВОСТИ'], ';');
            fputcsv($file, ['Уровень', 'Количество', 'Процент'], ';');
            $stabilityStats = $this->getStabilityStats($startDate);
            $total = array_sum(array_column($stabilityStats, 'count'));
            foreach ($stabilityStats as $stat) {
                $percent = $total > 0 ? ($stat['count'] / $total * 100) : 0;
                fputcsv($file, [$stat['level_name'], $stat['count'], number_format($percent, 1) . '%'], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getStartDate($period)
    {
        switch ($period) {
            case 'week':
                return now()->subWeek();
            case 'month':
                return now()->subMonth();
            case 'quarter':
                return now()->subQuarter();
            case 'year':
                return now()->subYear();
            case 'all':
                return null;
            default:
                return now()->subYear();
        }
    }

    private function getGeneralStats($startDate)
    {
        $assessmentsQuery = Assessment::completed();
        if ($startDate) {
            $assessmentsQuery->where('completed_at', '>=', $startDate);
        }

        $totalAssessments = $assessmentsQuery->count();
        $avgScore = $assessmentsQuery->avg('percentage_score') ?? 0;

        // Подсчет уникальных военнослужащих, прошедших оценку
        $assessedPersonnelQuery = Assessment::completed();
        if ($startDate) {
            $assessedPersonnelQuery->where('completed_at', '>=', $startDate);
        }
        $assessedPersonnel = $assessedPersonnelQuery->distinct('military_personnel_id')->count('military_personnel_id');

        return [
            'total_personnel' => MilitaryPersonnel::active()->count(),
            'assessed_personnel' => $assessedPersonnel,
            'total_assessments' => $totalAssessments,
            'avg_score' => $avgScore,
            'total_tests' => PsychologicalTest::active()->count(),
            'pending_assessments' => Assessment::where('status', 'in_progress')->count(),
        ];
    }

    private function getUnitStats($startDate)
    {
        $query = Assessment::completed()
            ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
            ->select(
                'military_personnel.unit',
                DB::raw('count(*) as count'),
                DB::raw('avg(assessments.percentage_score) as avg_score'),
                DB::raw('min(assessments.percentage_score) as min_score'),
                DB::raw('max(assessments.percentage_score) as max_score')
            )
            ->groupBy('military_personnel.unit');

        if ($startDate) {
            $query->where('assessments.completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'unit' => $item->unit ?? 'Не указано',
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
                'min_score' => round($item->min_score, 2),
                'max_score' => round($item->max_score, 2),
            ];
        })->toArray();
    }

    private function getTestStats($startDate)
    {
        $query = Assessment::completed()
            ->join('psychological_tests', 'assessments.psychological_test_id', '=', 'psychological_tests.id')
            ->select(
                'psychological_tests.id',
                'psychological_tests.name',
                DB::raw('count(*) as count'),
                DB::raw('avg(assessments.percentage_score) as avg_score')
            )
            ->groupBy('psychological_tests.id', 'psychological_tests.name');

        if ($startDate) {
            $query->where('assessments.completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
            ];
        })->toArray();
    }

    private function getStabilityStats($startDate)
    {
        $query = Assessment::completed()
            ->select('stability_level', DB::raw('count(*) as count'))
            ->groupBy('stability_level');

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        $results = $query->pluck('count', 'stability_level')->toArray();

        $levelNames = [
            'high' => 'Высокий',
            'moderate' => 'Средний',
            'low' => 'Низкий',
            'critical' => 'Критический',
        ];

        $levelColors = [
            'high' => '#22c55e',
            'moderate' => '#eab308',
            'low' => '#f97316',
            'critical' => '#ef4444',
        ];

        return collect(['high', 'moderate', 'low', 'critical'])->map(function ($level) use ($results, $levelNames, $levelColors) {
            return [
                'level' => $level,
                'level_name' => $levelNames[$level],
                'count' => $results[$level] ?? 0,
                'color' => $levelColors[$level],
            ];
        })->toArray();
    }

    private function getMonthlyStats($startDate)
    {
        $query = Assessment::completed()
            ->select(
                DB::raw("strftime('%Y-%m', completed_at) as month"),
                DB::raw('count(*) as count'),
                DB::raw('avg(percentage_score) as avg_score')
            )
            ->groupBy('month')
            ->orderBy('month');

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            $date = Carbon::createFromFormat('Y-m', $item->month);
            return [
                'month' => $item->month,
                'month_name' => $date->translatedFormat('F Y'),
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
            ];
        })->toArray();
    }

    private function getRankStats($startDate)
    {
        $query = Assessment::completed()
            ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
            ->select(
                'military_personnel.rank',
                DB::raw('count(*) as count'),
                DB::raw('avg(assessments.percentage_score) as avg_score')
            )
            ->groupBy('military_personnel.rank');

        if ($startDate) {
            $query->where('assessments.completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'rank' => $item->rank ?? 'Не указано',
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
            ];
        })->toArray();
    }

    private function getAgeStats($startDate)
    {
        $query = Assessment::completed()
            ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
            ->whereNotNull('military_personnel.birth_date')
            ->select(
                DB::raw("CASE
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.birth_date)) < 25 THEN '18-24'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.birth_date)) < 30 THEN '25-29'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.birth_date)) < 35 THEN '30-34'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.birth_date)) < 40 THEN '35-39'
                    ELSE '40+'
                END as age_group"),
                DB::raw('count(*) as count'),
                DB::raw('avg(assessments.percentage_score) as avg_score')
            )
            ->groupBy('age_group');

        if ($startDate) {
            $query->where('assessments.completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'age_group' => $item->age_group,
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
            ];
        })->toArray();
    }

    private function getServiceYearsStats($startDate)
    {
        $query = Assessment::completed()
            ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
            ->whereNotNull('military_personnel.service_start_date')
            ->select(
                DB::raw("CASE
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.service_start_date)) < 2 THEN '0-1 год'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.service_start_date)) < 5 THEN '2-4 года'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.service_start_date)) < 10 THEN '5-9 лет'
                    WHEN (strftime('%Y', 'now') - strftime('%Y', military_personnel.service_start_date)) < 20 THEN '10-19 лет'
                    ELSE '20+ лет'
                END as service_group"),
                DB::raw('count(*) as count'),
                DB::raw('avg(assessments.percentage_score) as avg_score')
            )
            ->groupBy('service_group');

        if ($startDate) {
            $query->where('assessments.completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'service_group' => $item->service_group,
                'count' => $item->count,
                'avg_score' => round($item->avg_score, 2),
            ];
        })->toArray();
    }

    private function getTopPersonnel($startDate)
    {
        $query = Assessment::completed()
            ->with(['militaryPersonnel'])
            ->select(
                'military_personnel_id',
                DB::raw('count(*) as assessments_count'),
                DB::raw('avg(percentage_score) as avg_score')
            )
            ->groupBy('military_personnel_id')
            ->orderByDesc('avg_score')
            ->limit(10);

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        return $query->get()->map(function ($item) {
            return [
                'personnel' => $item->militaryPersonnel,
                'assessments_count' => $item->assessments_count,
                'avg_score' => round($item->avg_score, 2),
            ];
        });
    }

    private function getCriticalStats($startDate)
    {
        $query = Assessment::completed()
            ->where('stability_level', 'critical')
            ->with(['militaryPersonnel', 'psychologicalTest']);

        if ($startDate) {
            $query->where('completed_at', '>=', $startDate);
        }

        $criticalCount = $query->count();

        // Критические по подразделениям
        $criticalByUnit = Assessment::completed()
            ->where('stability_level', 'critical')
            ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
            ->select('military_personnel.unit', DB::raw('count(*) as count'))
            ->groupBy('military_personnel.unit')
            ->orderByDesc('count')
            ->get();

        if ($startDate) {
            $criticalByUnit->where('assessments.completed_at', '>=', $startDate);
        }

        // Последние критические случаи
        $recentCritical = Assessment::completed()
            ->where('stability_level', 'critical')
            ->with(['militaryPersonnel', 'psychologicalTest'])
            ->latest('completed_at')
            ->limit(5)
            ->get();

        return [
            'total' => $criticalCount,
            'by_unit' => $criticalByUnit,
            'recent' => $recentCritical,
        ];
    }

    private function getComparisonStats()
    {
        // Сравнение текущего и предыдущего периодов
        $currentMonth = Assessment::completed()
            ->whereBetween('completed_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->avg('percentage_score') ?? 0;

        $previousMonth = Assessment::completed()
            ->whereBetween('completed_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->avg('percentage_score') ?? 0;

        $currentQuarter = Assessment::completed()
            ->whereBetween('completed_at', [now()->startOfQuarter(), now()->endOfQuarter()])
            ->avg('percentage_score') ?? 0;

        $previousQuarter = Assessment::completed()
            ->whereBetween('completed_at', [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()])
            ->avg('percentage_score') ?? 0;

        return [
            'current_month' => round($currentMonth, 2),
            'previous_month' => round($previousMonth, 2),
            'month_change' => $previousMonth > 0 ? round((($currentMonth - $previousMonth) / $previousMonth) * 100, 1) : 0,
            'current_quarter' => round($currentQuarter, 2),
            'previous_quarter' => round($previousQuarter, 2),
            'quarter_change' => $previousQuarter > 0 ? round((($currentQuarter - $previousQuarter) / $previousQuarter) * 100, 1) : 0,
        ];
    }
}
