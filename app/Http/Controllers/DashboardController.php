<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\MilitaryPersonnel;
use App\Models\PsychologicalTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Отображение панели управления
     */
    public function index()
    {
        // Общая статистика
        $stats = [
            'total_personnel' => MilitaryPersonnel::active()->count(),
            'total_tests' => PsychologicalTest::active()->count(),
            'total_assessments' => Assessment::completed()->count(),
            'pending_assessments' => Assessment::where('status', 'in_progress')->count(),
        ];

        // Распределение по уровням стабильности
        $stabilityDistribution = Assessment::completed()
            ->select('stability_level', DB::raw('count(*) as count'))
            ->groupBy('stability_level')
            ->pluck('count', 'stability_level')
            ->toArray();

        // Последние оценки
        $recentAssessments = Assessment::with(['militaryPersonnel', 'psychologicalTest'])
            ->completed()
            ->latest('completed_at')
            ->take(10)
            ->get();

        // Критические случаи
        $criticalCases = Assessment::with(['militaryPersonnel', 'psychologicalTest'])
            ->completed()
            ->where('stability_level', 'critical')
            ->latest('completed_at')
            ->take(5)
            ->get();

        // Статистика по месяцам за последний год
        $monthlyStats = Assessment::completed()
            ->where('completed_at', '>=', now()->subYear())
            ->select(
                DB::raw("strftime('%Y-%m', completed_at) as month"),
                DB::raw('count(*) as count'),
                DB::raw('avg(percentage_score) as avg_score')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard', compact(
            'stats',
            'stabilityDistribution',
            'recentAssessments',
            'criticalCases',
            'monthlyStats'
        ));
    }

    /**
     * API для получения данных графиков
     */
    public function getChartData(Request $request)
    {
        $type = $request->get('type', 'stability');

        switch ($type) {
            case 'stability':
                $data = Assessment::completed()
                    ->select('stability_level', DB::raw('count(*) as count'))
                    ->groupBy('stability_level')
                    ->get();
                break;

            case 'monthly':
                $data = Assessment::completed()
                    ->where('completed_at', '>=', now()->subYear())
                    ->select(
                        DB::raw("strftime('%Y-%m', completed_at) as month"),
                        DB::raw('count(*) as count'),
                        DB::raw('avg(percentage_score) as avg_score')
                    )
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get();
                break;

            case 'units':
                $data = Assessment::completed()
                    ->join('military_personnel', 'assessments.military_personnel_id', '=', 'military_personnel.id')
                    ->select(
                        'military_personnel.unit',
                        DB::raw('count(*) as count'),
                        DB::raw('avg(assessments.percentage_score) as avg_score')
                    )
                    ->groupBy('military_personnel.unit')
                    ->get();
                break;

            default:
                $data = [];
        }

        return response()->json($data);
    }
}
