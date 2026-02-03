<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Результаты оценки
            </h2>
            <a href="{{ route('assessments.report', $assessment) }}" target="_blank"
                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                📄 Печать отчета
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Основная информация -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Карточка результата -->
                <div class="lg:col-span-2 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900">
                                    {{ $assessment->militaryPersonnel->full_name }}</h3>
                                <p class="text-sm text-gray-500">{{ $assessment->militaryPersonnel->rank }},
                                    {{ $assessment->militaryPersonnel->unit }}</p>
                                <p class="mt-2 text-sm text-gray-500">Тест: {{ $assessment->psychologicalTest->name }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Дата проведения</p>
                                <p class="font-medium">
                                    {{ $assessment->completed_at ? $assessment->completed_at->format('d.m.Y H:i') : '-' }}
                                </p>
                                @if($assessment->duration)
                                    <p class="text-sm text-gray-500 mt-1">Длительность: {{ $assessment->duration }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-3 gap-4">
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-3xl font-bold text-gray-900">{{ $assessment->total_score ?? 0 }}</p>
                                <p class="text-sm text-gray-500">Баллы</p>
                            </div>
                            <div class="text-center p-4 bg-gray-50 rounded-lg">
                                <p class="text-3xl font-bold text-gray-900">{{ $assessment->percentage_score ?? 0 }}%
                                </p>
                                <p class="text-sm text-gray-500">Процент</p>
                            </div>
                            <div class="text-center p-4 rounded-lg {{ 
                                $assessment->stability_level === 'high' ? 'bg-green-100' :
    ($assessment->stability_level === 'moderate' ? 'bg-yellow-100' :
        ($assessment->stability_level === 'low' ? 'bg-orange-100' : 'bg-red-100')) 
                            }}">
                                @php
                                    $levelInfo = $stabilityLevels[$assessment->stability_level] ?? ['name' => 'Неизвестно', 'description' => ''];
                                @endphp
                                <p class="text-xl font-bold {{ 
                                    $assessment->stability_level === 'high' ? 'text-green-800' :
    ($assessment->stability_level === 'moderate' ? 'text-yellow-800' :
        ($assessment->stability_level === 'low' ? 'text-orange-800' : 'text-red-800')) 
                                }}">{{ $levelInfo['name'] }}</p>
                                <p class="text-sm {{ 
                                    $assessment->stability_level === 'high' ? 'text-green-600' :
    ($assessment->stability_level === 'moderate' ? 'text-yellow-600' :
        ($assessment->stability_level === 'low' ? 'text-orange-600' : 'text-red-600')) 
                                }}">Уровень устойчивости</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Проводивший тест -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-sm font-medium text-gray-500 mb-4">Информация о проведении</h4>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm text-gray-500">Проводил</dt>
                                <dd class="font-medium">{{ $assessment->conductor->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Начало</dt>
                                <dd class="font-medium">{{ $assessment->started_at->format('d.m.Y H:i') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Завершение</dt>
                                <dd class="font-medium">
                                    {{ $assessment->completed_at ? $assessment->completed_at->format('d.m.Y H:i') : 'Не завершено' }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm text-gray-500">Статус</dt>
                                <dd>
                                    @php
                                        $statusColors = [
                                            'in_progress' => 'bg-yellow-100 text-yellow-800',
                                            'completed' => 'bg-green-100 text-green-800',
                                            'cancelled' => 'bg-gray-100 text-gray-800',
                                        ];
                                        $statusNames = [
                                            'in_progress' => 'В процессе',
                                            'completed' => 'Завершено',
                                            'cancelled' => 'Отменено',
                                        ];
                                    @endphp
                                    <span
                                        class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$assessment->status] }}">
                                        {{ $statusNames[$assessment->status] }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- AI Анализ и рекомендации -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">
                            <span class="text-indigo-600">🤖</span> AI-анализ
                        </h4>
                        <div class="prose prose-sm max-w-none text-gray-700">
                            {!! nl2br(e($assessment->ai_analysis)) !!}
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">
                            <span class="text-green-600">📋</span> Рекомендации
                        </h4>
                        <div class="prose prose-sm max-w-none text-gray-700">
                            {!! nl2br(e($assessment->recommendations)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ответы на вопросы -->
            @if($assessment->answers->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-4">Ответы на вопросы</h4>
                        <div class="space-y-4">
                            @foreach($assessment->answers as $answer)
                                <div class="border-b pb-4 last:border-0">
                                    <div class="flex items-start">
                                        <span
                                            class="flex-shrink-0 w-6 h-6 flex items-center justify-center bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="ml-3 flex-1">
                                            <p class="text-sm text-gray-900">{{ $answer->question->question_text }}</p>
                                            <div class="mt-1 flex items-center text-sm">
                                                <span class="text-gray-500">Ответ:</span>
                                                <span class="ml-2 font-medium">
                                                    @if($answer->answerOption)
                                                        {{ $answer->answerOption->option_text }}
                                                    @elseif($answer->text_answer)
                                                        {{ $answer->text_answer }}
                                                    @elseif($answer->scale_value)
                                                        {{ $answer->scale_value }}/10
                                                    @endif
                                                </span>
                                                <span class="ml-4 px-2 py-0.5 bg-indigo-100 text-indigo-800 rounded text-xs">
                                                    {{ $answer->score }} баллов
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Заметки -->
            @if($assessment->notes)
                <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-medium text-gray-900 mb-2">Заметки</h4>
                        <p class="text-gray-700">{{ $assessment->notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>