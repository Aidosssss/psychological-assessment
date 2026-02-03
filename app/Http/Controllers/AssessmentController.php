<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssessmentRequest;
use App\Http\Requests\SubmitAssessmentAnswersRequest;
use App\Models\Assessment;
use App\Models\AssessmentAnswer;
use App\Models\MilitaryPersonnel;
use App\Models\PsychologicalTest;
use App\Services\PsychologicalAnalysisService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    protected PsychologicalAnalysisService $analysisService;

    public function __construct(PsychologicalAnalysisService $analysisService)
    {
        $this->analysisService = $analysisService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Assessment::with(['militaryPersonnel', 'psychologicalTest', 'conductor']);

        // Поиск
        if ($search = $request->get('search')) {
            $query->search($search);
        }

        // Фильтр по статусу
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        // Фильтр по уровню стабильности
        if ($level = $request->get('stability_level')) {
            $query->byStabilityLevel($level);
        }

        // Фильтр по дате
        if ($startDate = $request->get('start_date')) {
            $query->where('created_at', '>=', $startDate);
        }
        if ($endDate = $request->get('end_date')) {
            $query->where('created_at', '<=', $endDate);
        }

        $assessments = $query->latest()->paginate(15)->withQueryString();

        $statuses = Assessment::getStatuses();
        $stabilityLevels = Assessment::getStabilityLevels();

        return view('assessments.index', compact('assessments', 'statuses', 'stabilityLevels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $personnel = MilitaryPersonnel::active()->orderBy('full_name')->get();
        $tests = PsychologicalTest::active()->orderBy('name')->get();

        return view('assessments.create', compact('personnel', 'tests'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAssessmentRequest $request)
    {
        $data = $request->validated();
        $data['conducted_by'] = auth()->id();
        $data['started_at'] = now();
        $data['status'] = 'in_progress';

        $assessment = Assessment::create($data);

        return redirect()
            ->route('assessments.conduct', $assessment)
            ->with('success', 'Оценка начата');
    }

    /**
     * Display the specified resource.
     */
    public function show(Assessment $assessment)
    {
        $assessment->load([
            'militaryPersonnel',
            'psychologicalTest',
            'conductor',
            'answers.question',
            'answers.answerOption'
        ]);

        $stabilityLevels = Assessment::getStabilityLevels();

        return view('assessments.show', compact('assessment', 'stabilityLevels'));
    }

    /**
     * Проведение тестирования
     */
    public function conduct(Assessment $assessment)
    {
        if ($assessment->status !== 'in_progress') {
            return redirect()
                ->route('assessments.show', $assessment)
                ->with('error', 'Эта оценка уже завершена или отменена');
        }

        $assessment->load([
            'militaryPersonnel',
            'psychologicalTest.questions.answerOptions'
        ]);

        return view('assessments.conduct', compact('assessment'));
    }

    /**
     * Сохранение ответов и завершение оценки
     */
    public function submitAnswers(SubmitAssessmentAnswersRequest $request, Assessment $assessment)
    {
        if ($assessment->status !== 'in_progress') {
            return redirect()
                ->route('assessments.show', $assessment)
                ->with('error', 'Эта оценка уже завершена или отменена');
        }

        DB::transaction(function () use ($request, $assessment) {
            // Сохраняем ответы
            foreach ($request->validated()['answers'] as $answerData) {
                $score = 0;

                // Получаем балл за ответ
                if (!empty($answerData['answer_option_id'])) {
                    $answerOption = \App\Models\AnswerOption::find($answerData['answer_option_id']);
                    $score = $answerOption ? $answerOption->score : 0;
                } elseif (!empty($answerData['scale_value'])) {
                    $score = $answerData['scale_value'];
                }

                AssessmentAnswer::updateOrCreate(
                    [
                        'assessment_id' => $assessment->id,
                        'question_id' => $answerData['question_id'],
                    ],
                    [
                        'answer_option_id' => $answerData['answer_option_id'] ?? null,
                        'text_answer' => $answerData['text_answer'] ?? null,
                        'scale_value' => $answerData['scale_value'] ?? null,
                        'score' => $score,
                    ]
                );
            }

            // Анализируем результаты с помощью AI-сервиса
            $analysis = $this->analysisService->analyzeAssessment($assessment);

            // Обновляем оценку
            $assessment->update([
                'completed_at' => now(),
                'total_score' => $analysis['total_score'],
                'percentage_score' => $analysis['percentage_score'],
                'stability_level' => $analysis['stability_level'],
                'ai_analysis' => $analysis['ai_analysis'],
                'recommendations' => $analysis['recommendations'],
                'status' => 'completed',
            ]);
        });

        return redirect()
            ->route('assessments.show', $assessment)
            ->with('success', 'Оценка завершена');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Assessment $assessment)
    {
        $assessment->delete();

        return redirect()
            ->route('assessments.index')
            ->with('success', 'Оценка удалена');
    }

    /**
     * Отменить оценку
     */
    public function cancel(Assessment $assessment)
    {
        if ($assessment->status !== 'in_progress') {
            return redirect()
                ->route('assessments.show', $assessment)
                ->with('error', 'Невозможно отменить эту оценку');
        }

        $assessment->update(['status' => 'cancelled']);

        return redirect()
            ->route('assessments.index')
            ->with('success', 'Оценка отменена');
    }

    /**
     * Экспорт отчета
     */
    public function exportReport(Assessment $assessment)
    {
        $assessment->load([
            'militaryPersonnel',
            'psychologicalTest',
            'conductor',
            'answers.question',
            'answers.answerOption'
        ]);

        $stabilityLevels = Assessment::getStabilityLevels();

        return view('assessments.report', compact('assessment', 'stabilityLevels'));
    }
}
