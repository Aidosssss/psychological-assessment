<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePsychologicalTestRequest;
use App\Models\PsychologicalTest;
use App\Models\Question;
use Illuminate\Http\Request;

class PsychologicalTestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PsychologicalTest::withCount(['questions', 'assessments']);

        // Поиск
        if ($search = $request->get('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Фильтр по статусу
        if ($request->has('is_active') && $request->get('is_active') !== '') {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $tests = $query->latest()->paginate(15)->withQueryString();

        return view('psychological-tests.index', compact('tests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $questionTypes = Question::getQuestionTypes();
        $categories = Question::getCategories();

        return view('psychological-tests.create', compact('questionTypes', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePsychologicalTestRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $test = PsychologicalTest::create($data);

        return redirect()
            ->route('psychological-tests.edit', $test)
            ->with('success', 'Тест создан. Теперь добавьте вопросы.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PsychologicalTest $test)
    {
        $test->load(['questions.answerOptions', 'creator']);

        return view('psychological-tests.show', compact('test'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PsychologicalTest $test)
    {
        $test->load('questions.answerOptions');
        $questionTypes = Question::getQuestionTypes();
        $categories = Question::getCategories();

        return view('psychological-tests.edit', compact('test', 'questionTypes', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PsychologicalTest $test)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:psychological_tests,code,' . $test->id,
            'description' => 'nullable|string|max:2000',
            'instructions' => 'nullable|string|max:5000',
            'time_limit' => 'nullable|integer|min:1|max:300',
            'is_active' => 'boolean',
        ]);

        $test->update($validated);

        return redirect()
            ->route('psychological-tests.show', $test)
            ->with('success', 'Тест обновлен');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PsychologicalTest $test)
    {
        $test->delete();

        return redirect()
            ->route('psychological-tests.index')
            ->with('success', 'Тест удален');
    }

    /**
     * Добавить вопрос к тесту
     */
    public function addQuestion(Request $request, PsychologicalTest $test)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:1000',
            'question_type' => 'required|in:single_choice,multiple_choice,scale,text',
            'category' => 'nullable|string|max:50',
            'weight' => 'integer|min:1|max:10',
            'is_reverse_scored' => 'boolean',
            'options' => 'required_if:question_type,single_choice,multiple_choice|array',
            'options.*.text' => 'required_with:options|string|max:500',
            'options.*.score' => 'required_with:options|integer|min:0|max:10',
        ]);

        $maxOrder = $test->questions()->max('order') ?? 0;

        $question = $test->questions()->create([
            'question_text' => $validated['question_text'],
            'question_type' => $validated['question_type'],
            'category' => $validated['category'] ?? null,
            'weight' => $validated['weight'] ?? 1,
            'is_reverse_scored' => $validated['is_reverse_scored'] ?? false,
            'order' => $maxOrder + 1,
        ]);

        // Добавляем варианты ответов
        if (!empty($validated['options'])) {
            foreach ($validated['options'] as $index => $option) {
                $question->answerOptions()->create([
                    'option_text' => $option['text'],
                    'score' => $option['score'],
                    'order' => $index + 1,
                ]);
            }
        }

        return redirect()
            ->route('psychological-tests.edit', $test)
            ->with('success', 'Вопрос добавлен');
    }

    /**
     * Удалить вопрос
     */
    public function removeQuestion(PsychologicalTest $test, Question $question)
    {
        if ($question->psychological_test_id !== $test->id) {
            abort(404);
        }

        $question->delete();

        return redirect()
            ->route('psychological-tests.edit', $test)
            ->with('success', 'Вопрос удален');
    }
}
