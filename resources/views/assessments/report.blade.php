<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Отчет по оценке') }} #{{ $assessment->id }}
            </h2>
            <div class="flex gap-2">
                <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    {{ __('Печать') }}
                </button>
                <a href="{{ route('assessments.show', $assessment) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('Назад') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Отчет для печати -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg print:shadow-none" id="printArea">
                <div class="p-8">
                    <!-- Заголовок отчета -->
                    <div class="text-center mb-8 border-b pb-6">
                        <h1 class="text-2xl font-bold text-gray-900 mb-2">
                            ОТЧЕТ О ПСИХОЛОГИЧЕСКОЙ ОЦЕНКЕ
                        </h1>
                        <p class="text-gray-600">
                            Система оценки психологической устойчивости военнослужащих
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            Дата формирования: {{ now()->format('d.m.Y H:i') }}
                        </p>
                    </div>

                    <!-- Информация о военнослужащем -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Данные военнослужащего
                        </h2>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm text-gray-500">ФИО:</span>
                                    <p class="font-medium">{{ $assessment->militaryPersonnel->full_name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Табельный номер:</span>
                                    <p class="font-medium">{{ $assessment->militaryPersonnel->service_number }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Воинское звание:</span>
                                    <p class="font-medium">{{ $assessment->militaryPersonnel->rank }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Подразделение:</span>
                                    <p class="font-medium">{{ $assessment->militaryPersonnel->unit }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Информация о тесте -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Информация о тестировании
                        </h2>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <span class="text-sm text-gray-500">Название теста:</span>
                                    <p class="font-medium">{{ $assessment->psychologicalTest->name }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Код теста:</span>
                                    <p class="font-medium">{{ $assessment->psychologicalTest->code }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Дата проведения:</span>
                                    <p class="font-medium">{{ $assessment->started_at?->format('d.m.Y H:i') ?? 'Н/Д' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Дата завершения:</span>
                                    <p class="font-medium">{{ $assessment->completed_at?->format('d.m.Y H:i') ?? 'Н/Д' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Продолжительность:</span>
                                    <p class="font-medium">{{ $assessment->duration ?? 'Н/Д' }} мин</p>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-500">Психолог:</span>
                                    <p class="font-medium">{{ $assessment->conductedBy?->name ?? 'Н/Д' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Результаты -->
                    <div class="mb-8">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            Результаты оценки
                        </h2>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-blue-50 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-blue-600">{{ $assessment->total_score ?? 0 }}</div>
                                <div class="text-sm text-blue-800">Общий балл</div>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4 text-center">
                                <div class="text-3xl font-bold text-green-600">{{ $assessment->percentage_score ?? 0 }}%</div>
                                <div class="text-sm text-green-800">Процент</div>
                            </div>
                            <div class="rounded-lg p-4 text-center {{ 
                                $assessment->stability_level === 'high' ? 'bg-green-100' : 
                                ($assessment->stability_level === 'moderate' ? 'bg-yellow-100' : 
                                ($assessment->stability_level === 'low' ? 'bg-orange-100' : 'bg-red-100')) 
                            }}">
                                @php
                                    $levelNames = [
                                        'high' => 'ВЫСОКИЙ',
                                        'moderate' => 'УМЕРЕННЫЙ',
                                        'low' => 'НИЗКИЙ',
                                        'critical' => 'КРИТИЧЕСКИЙ',
                                    ];
                                    $levelColors = [
                                        'high' => 'text-green-600',
                                        'moderate' => 'text-yellow-600',
                                        'low' => 'text-orange-600',
                                        'critical' => 'text-red-600',
                                    ];
                                @endphp
                                <div class="text-lg font-bold {{ $levelColors[$assessment->stability_level] ?? 'text-gray-600' }}">
                                    {{ $levelNames[$assessment->stability_level] ?? 'Н/Д' }}
                                </div>
                                <div class="text-sm {{ $levelColors[$assessment->stability_level] ?? 'text-gray-800' }}">Уровень устойчивости</div>
                            </div>
                        </div>
                    </div>

                    <!-- AI Анализ -->
                    @if($assessment->ai_analysis)
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                                Автоматический анализ (AI)
                            </h2>
                            <div class="bg-purple-50 rounded-lg p-4">
                                <pre class="whitespace-pre-wrap text-sm text-gray-700 font-sans">{{ $assessment->ai_analysis }}</pre>
                            </div>
                        </div>
                    @endif

                    <!-- Рекомендации -->
                    @if($assessment->recommendations)
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Рекомендации
                            </h2>
                            <div class="bg-green-50 rounded-lg p-4">
                                <pre class="whitespace-pre-wrap text-sm text-gray-700 font-sans">{{ $assessment->recommendations }}</pre>
                            </div>
                        </div>
                    @endif

                    <!-- Ответы на вопросы -->
                    @if($assessment->answers->count() > 0)
                        <div class="mb-8">
                            <h2 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Детализация ответов
                            </h2>
                            <div class="space-y-3">
                                @foreach($assessment->answers as $index => $answer)
                                    <div class="border rounded-lg p-3 bg-gray-50">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <span class="text-sm text-gray-500">Вопрос {{ $index + 1 }}:</span>
                                                <p class="text-sm text-gray-900">{{ $answer->question->question_text }}</p>
                                            </div>
                                            <span class="ml-4 inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                {{ $answer->score }} баллов
                                            </span>
                                        </div>
                                        <div class="mt-2 text-sm">
                                            <span class="text-gray-500">Ответ:</span>
                                            @if($answer->answerOption)
                                                <span class="text-gray-900 font-medium">{{ $answer->answerOption->option_text }}</span>
                                            @elseif($answer->text_answer)
                                                <span class="text-gray-900 italic">"{{ $answer->text_answer }}"</span>
                                            @else
                                                <span class="text-gray-400">Не указан</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Подпись -->
                    <div class="border-t pt-6 mt-8">
                        <div class="grid grid-cols-2 gap-8">
                            <div>
                                <p class="text-sm text-gray-500 mb-8">Подпись психолога:</p>
                                <div class="border-b border-gray-400 w-48"></div>
                                <p class="text-sm text-gray-600 mt-1">{{ $assessment->conductedBy?->name ?? '_______________' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-8">Подпись военнослужащего:</p>
                                <div class="border-b border-gray-400 w-48"></div>
                                <p class="text-sm text-gray-600 mt-1">{{ $assessment->militaryPersonnel->full_name }}</p>
                            </div>
                        </div>
                        
                        <div class="mt-8 text-center text-xs text-gray-400">
                            <p>Документ сформирован автоматически системой оценки психологической устойчивости</p>
                            <p>ID отчета: {{ $assessment->id }} | {{ now()->format('d.m.Y H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printArea, #printArea * {
                visibility: visible;
            }
            #printArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</x-app-layout>
