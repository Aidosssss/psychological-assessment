<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $test->name }}
            </h2>
            <div class="flex gap-2">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('psychological-tests.edit', $test) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 transition ease-in-out duration-150">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        {{ __('Редактировать') }}
                    </a>
                @endif
                <a href="{{ route('psychological-tests.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('Назад') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Основная информация -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $test->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $test->is_active ? 'Активен' : 'Неактивен' }}
                                </span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $test->code }}
                                </span>
                            </div>

                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $test->name }}</h3>

                            @if($test->description)
                                <div class="mb-4">
                                    <h4 class="text-sm font-medium text-gray-700 mb-1">Описание</h4>
                                    <p class="text-sm text-gray-600">{{ $test->description }}</p>
                                </div>
                            @endif

                            <div class="space-y-3">
                                <div class="flex items-center text-sm">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-gray-600">{{ $test->questions->count() }} вопросов</span>
                                </div>

                                @if($test->time_limit)
                                    <div class="flex items-center text-sm">
                                        <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-gray-600">{{ $test->time_limit }} минут</span>
                                    </div>
                                @endif

                                <div class="flex items-center text-sm">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                    <span class="text-gray-600">{{ $test->assessments->count() }} оценок проведено</span>
                                </div>

                                <div class="flex items-center text-sm">
                                    <svg class="w-5 h-5 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-gray-600">Создан: {{ $test->created_at->format('d.m.Y') }}</span>
                                </div>
                            </div>

                            @if($test->instructions)
                                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                                    <h4 class="text-sm font-medium text-blue-900 mb-2">Инструкции</h4>
                                    <p class="text-sm text-blue-700 whitespace-pre-line">{{ $test->instructions }}</p>
                                </div>
                            @endif

                            @if($test->is_active)
                                <div class="mt-6">
                                    <a href="{{ route('assessments.create', ['test_id' => $test->id]) }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Начать тестирование
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Статистика категорий -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                        <div class="p-6">
                            <h4 class="text-sm font-medium text-gray-900 mb-4">Распределение по категориям</h4>
                            @php
                                $categories = $test->questions->groupBy('category');
                                $categoryNames = [
                                    'anxiety' => 'Тревожность',
                                    'stress' => 'Стресс',
                                    'depression' => 'Депрессия',
                                    'resilience' => 'Устойчивость',
                                    'motivation' => 'Мотивация',
                                    'aggression' => 'Агрессивность',
                                    'social' => 'Социальная адаптация',
                                ];
                            @endphp
                            <div class="space-y-3">
                                @forelse($categories as $category => $questions)
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="text-gray-600">{{ $categoryNames[$category] ?? $category }}</span>
                                            <span class="text-gray-900 font-medium">{{ $questions->count() }}</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($questions->count() / $test->questions->count()) * 100 }}%"></div>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-sm text-gray-500">Нет вопросов</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Вопросы теста -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Вопросы теста</h3>

                            @if($test->questions->count() > 0)
                                <div class="space-y-4">
                                    @foreach($test->questions->sortBy('order') as $index => $question)
                                        <div class="border rounded-lg p-4 {{ $question->is_required ? 'border-l-4 border-l-blue-500' : '' }}">
                                            <div class="flex justify-between items-start mb-3">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-600 font-semibold text-sm">
                                                        {{ $index + 1 }}
                                                    </span>
                                                    <div>
                                                        @php
                                                            $typeNames = [
                                                                'single' => 'Один ответ',
                                                                'multiple' => 'Несколько ответов',
                                                                'scale' => 'Шкала',
                                                                'text' => 'Текст'
                                                            ];
                                                        @endphp
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                                            {{ $typeNames[$question->question_type] ?? $question->question_type }}
                                                        </span>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 ml-1">
                                                            {{ $categoryNames[$question->category] ?? $question->category }}
                                                        </span>
                                                        @if($question->is_required)
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800 ml-1">
                                                                Обязательный
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <span class="text-sm text-gray-500">Вес: {{ $question->weight }}</span>
                                            </div>

                                            <p class="text-gray-900 mb-3">{{ $question->question_text }}</p>

                                            @if($question->question_type === 'scale')
                                                <div class="flex items-center gap-2 mt-2">
                                                    <span class="text-sm text-gray-500">1</span>
                                                    <div class="flex-1 flex justify-between">
                                                        @for($i = 1; $i <= 10; $i++)
                                                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-xs text-gray-600">{{ $i }}</div>
                                                        @endfor
                                                    </div>
                                                    <span class="text-sm text-gray-500">10</span>
                                                </div>
                                            @elseif($question->question_type === 'text')
                                                <div class="bg-gray-50 rounded p-3">
                                                    <p class="text-sm text-gray-500 italic">Текстовый ответ</p>
                                                </div>
                                            @else
                                                @if($question->answerOptions->count() > 0)
                                                    <div class="space-y-2 mt-2">
                                                        @foreach($question->answerOptions->sortBy('order') as $option)
                                                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded">
                                                                <div class="flex items-center">
                                                                    @if($question->question_type === 'single')
                                                                        <div class="w-4 h-4 rounded-full border-2 border-gray-400 mr-3"></div>
                                                                    @else
                                                                        <div class="w-4 h-4 rounded border-2 border-gray-400 mr-3"></div>
                                                                    @endif
                                                                    <span class="text-sm text-gray-700">{{ $option->option_text }}</span>
                                                                </div>
                                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">
                                                                    {{ $option->score }} баллов
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="mt-2">В тесте нет вопросов</p>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('psychological-tests.edit', $test) }}" class="mt-4 inline-flex items-center text-blue-600 hover:text-blue-800">
                                            Добавить вопросы
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Последние оценки по этому тесту -->
                    @if($test->assessments->count() > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Последние оценки</h3>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Военнослужащий</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Результат</th>
                                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($test->assessments->sortByDesc('created_at')->take(5) as $assessment)
                                                <tr>
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        <a href="{{ route('military-personnel.show', $assessment->militaryPersonnel) }}" class="text-blue-600 hover:text-blue-800">
                                                            {{ $assessment->militaryPersonnel->full_name }}
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                                        {{ $assessment->created_at->format('d.m.Y H:i') }}
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        @if($assessment->percentage_score !== null)
                                                            <span class="font-medium">{{ $assessment->percentage_score }}%</span>
                                                        @else
                                                            <span class="text-gray-400">—</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3 whitespace-nowrap">
                                                        @php
                                                            $statusColors = [
                                                                'pending' => 'bg-yellow-100 text-yellow-800',
                                                                'in_progress' => 'bg-blue-100 text-blue-800',
                                                                'completed' => 'bg-green-100 text-green-800',
                                                                'cancelled' => 'bg-red-100 text-red-800',
                                                            ];
                                                            $statusNames = [
                                                                'pending' => 'Ожидает',
                                                                'in_progress' => 'В процессе',
                                                                'completed' => 'Завершен',
                                                                'cancelled' => 'Отменен',
                                                            ];
                                                        @endphp
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$assessment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                            {{ $statusNames[$assessment->status] ?? $assessment->status }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
