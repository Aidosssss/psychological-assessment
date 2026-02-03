<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                📊 Статистика и аналитика
            </h2>
            <div class="flex items-center space-x-4">
                <!-- Выбор периода -->
                <form method="GET" action="{{ route('statistics.index') }}" class="flex items-center space-x-2">
                    <label for="period" class="text-sm text-gray-600">Период:</label>
                    <select name="period" id="period" onchange="this.form.submit()"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Неделя</option>
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Месяц</option>
                        <option value="quarter" {{ $period === 'quarter' ? 'selected' : '' }}>Квартал</option>
                        <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Год</option>
                        <option value="all" {{ $period === 'all' ? 'selected' : '' }}>Всё время</option>
                    </select>
                </form>
                <!-- Экспорт -->
                <a href="{{ route('statistics.export', ['period' => $period]) }}"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Экспорт CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Основные показатели -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">Всего</p>
                                <p class="text-xl font-bold text-gray-900">{{ $generalStats['total_personnel'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-green-100 text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">Оценено</p>
                                <p class="text-xl font-bold text-gray-900">{{ $generalStats['assessed_personnel'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-purple-100 text-purple-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">Оценок</p>
                                <p class="text-xl font-bold text-gray-900">{{ $generalStats['total_assessments'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-indigo-100 text-indigo-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">Ср. балл</p>
                                <p class="text-xl font-bold text-gray-900">{{ number_format($generalStats['avg_score'], 1) }}%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-yellow-100 text-yellow-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">В процессе</p>
                                <p class="text-xl font-bold text-gray-900">{{ $generalStats['pending_assessments'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="p-2 rounded-full bg-red-100 text-red-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-xs font-medium text-gray-500">Критических</p>
                                <p class="text-xl font-bold text-red-600">{{ $criticalStats['total'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Сравнительный анализ -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">📈 Сравнение по месяцам</h3>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs text-gray-500">Текущий месяц</p>
                                <p class="text-lg font-bold text-gray-900">{{ $comparisonStats['current_month'] }}%</p>
                            </div>
                            <div class="text-center">
                                @if($comparisonStats['month_change'] > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                        </svg>
                                        +{{ $comparisonStats['month_change'] }}%
                                    </span>
                                @elseif($comparisonStats['month_change'] < 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                        {{ $comparisonStats['month_change'] }}%
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        Без изменений
                                    </span>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-gray-500">Прошлый месяц</p>
                                <p class="text-lg font-bold text-gray-900">{{ $comparisonStats['previous_month'] }}%</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">📊 Сравнение по кварталам</h3>
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-500">Текущий квартал</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $comparisonStats['current_quarter'] }}%</p>
                            </div>
                            <div class="text-center">
                                @if($comparisonStats['quarter_change'] > 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                        </svg>
                                        +{{ $comparisonStats['quarter_change'] }}%
                                    </span>
                                @elseif($comparisonStats['quarter_change'] < 0)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                        </svg>
                                        {{ $comparisonStats['quarter_change'] }}%
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                        Без изменений
                                    </span>
                                @endif
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Прошлый квартал</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $comparisonStats['previous_quarter'] }}%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Графики -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                <!-- Распределение по уровням устойчивости -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">🎯 Распределение по уровням устойчивости</h3>
                        <div style="max-width: 180px; margin: 0 auto;">
                            <canvas id="stabilityChart"></canvas>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2">
                            @foreach($stabilityStats as $stat)
                                <div class="flex items-center justify-between p-2 rounded-lg" style="background-color: {{ $stat['color'] }}15;">
                                    <span class="text-sm font-medium" style="color: {{ $stat['color'] }};">{{ $stat['level_name'] }}</span>
                                    <span class="text-sm font-bold">{{ $stat['count'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Динамика по месяцам -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">📅 Динамика оценок по месяцам</h3>
                        <div style="max-height: 150px;">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Статистика по подразделениям -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">🏢 Статистика по подразделениям</h3>
                        <div style="max-height: 150px;">
                            <canvas id="unitsChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Статистика по тестам -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">📝 Статистика по тестам</h3>
                        <div style="max-height: 150px;">
                            <canvas id="testsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Дополнительные графики -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
                <!-- По званиям -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">⭐ По званиям</h3>
                        <div style="max-width: 140px; margin: 0 auto;">
                            <canvas id="ranksChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- По возрасту -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">👤 По возрасту</h3>
                        <div style="max-height: 120px;">
                            <canvas id="ageChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- По стажу -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">📆 По стажу службы</h3>
                        <div style="max-height: 120px;">
                            <canvas id="serviceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Таблицы данных -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                <!-- Топ военнослужащих -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">🏆 Топ по результатам</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-2 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                        <th class="px-2 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ФИО</th>
                                        <th class="px-2 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Тестов</th>
                                        <th class="px-2 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ср. балл</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($topPersonnel as $index => $item)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-2 py-2 whitespace-nowrap text-sm">
                                                @if($index < 3)
                                                    <span class="text-sm">{{ ['🥇', '🥈', '🥉'][$index] }}</span>
                                                @else
                                                    <span class="text-gray-500 text-xs">{{ $index + 1 }}</span>
                                                @endif
                                            </td>
                                            <td class="px-2 py-2 whitespace-nowrap">
                                                <a href="{{ route('personnel.show', $item['personnel']) }}" class="text-xs text-indigo-600 hover:text-indigo-900">
                                                    {{ $item['personnel']->full_name }}
                                                </a>
                                            </td>
                                            <td class="px-2 py-2 whitespace-nowrap text-xs text-gray-500">{{ $item['assessments_count'] }}</td>
                                            <td class="px-2 py-2 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $item['avg_score'] >= 70 ? 'bg-green-100 text-green-800' : ($item['avg_score'] >= 40 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ $item['avg_score'] }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-2 py-2 text-center text-xs text-gray-500">Нет данных</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Критические случаи -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-4">
                        <h3 class="text-sm font-medium text-gray-900 mb-3">⚠️ Требуют внимания</h3>
                        @if($criticalStats['total'] > 0)
                            <div class="mb-3 p-3 bg-red-50 rounded-lg border border-red-200">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-red-600 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span class="text-red-800 text-sm font-medium">{{ $criticalStats['total'] }} критических случаев</span>
                                </div>
                            </div>
                            
                            <h4 class="text-xs font-medium text-gray-700 mb-2">Последние критические:</h4>
                            <div class="space-y-2">
                                @foreach($criticalStats['recent'] as $assessment)
                                    <div class="flex items-center justify-between p-2 bg-red-50 rounded-lg border border-red-100">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $assessment->militaryPersonnel->full_name }}</p>
                                            <p class="text-xs text-gray-500">{{ $assessment->psychologicalTest->name }}</p>
                                        </div>
                                        <div class="text-right">
                                            <a href="{{ route('assessments.show', $assessment) }}" class="text-xs text-indigo-600 hover:text-indigo-800">Подробнее →</a>
                                            <p class="text-xs text-gray-500">{{ $assessment->completed_at->format('d.m.Y') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <svg class="w-6 h-6 text-green-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-sm text-gray-500">Критических случаев не обнаружено</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Детальные таблицы -->
            <div class="grid grid-cols-1 gap-6">
                <!-- Статистика по подразделениям (таблица) -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">📋 Детальная статистика по подразделениям</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Подразделение</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Кол-во оценок</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Средний балл</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Мин. балл</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Макс. балл</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Прогресс</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($unitStats as $unit)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900">{{ $unit['unit'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $unit['count'] }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $unit['avg_score'] >= 70 ? 'bg-green-100 text-green-800' : ($unit['avg_score'] >= 40 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                                    {{ $unit['avg_score'] }}%
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $unit['min_score'] }}%</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $unit['max_score'] }}%</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="w-full bg-gray-200 rounded-full h-2">
                                                    <div class="h-2 rounded-full {{ $unit['avg_score'] >= 70 ? 'bg-green-500' : ($unit['avg_score'] >= 40 ? 'bg-yellow-500' : 'bg-red-500') }}" style="width: {{ $unit['avg_score'] }}%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-6 py-4 text-center text-gray-500">Нет данных</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Данные из PHP
            const stabilityData = @json($stabilityStats);
            const monthlyData = @json($monthlyStats);
            const unitData = @json($unitStats);
            const testData = @json($testStats);
            const rankData = @json($rankStats);
            const ageData = @json($ageStats);
            const serviceData = @json($serviceYearsStats);

            // График распределения по уровням устойчивости
            new Chart(document.getElementById('stabilityChart'), {
                type: 'doughnut',
                data: {
                    labels: stabilityData.map(item => item.level_name),
                    datasets: [{
                        data: stabilityData.map(item => item.count),
                        backgroundColor: stabilityData.map(item => item.color),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // График по месяцам
            new Chart(document.getElementById('monthlyChart'), {
                type: 'line',
                data: {
                    labels: monthlyData.map(item => item.month_name),
                    datasets: [{
                        label: 'Количество оценок',
                        data: monthlyData.map(item => item.count),
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y'
                    }, {
                        label: 'Средний балл',
                        data: monthlyData.map(item => item.avg_score),
                        borderColor: '#22c55e',
                        backgroundColor: 'transparent',
                        tension: 0.4,
                        yAxisID: 'y1'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: {
                                display: true,
                                text: 'Количество'
                            }
                        },
                        y1: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            title: {
                                display: true,
                                text: 'Средний балл (%)'
                            },
                            grid: {
                                drawOnChartArea: false
                            }
                        }
                    }
                }
            });

            // График по подразделениям
            new Chart(document.getElementById('unitsChart'), {
                type: 'bar',
                data: {
                    labels: unitData.map(item => item.unit),
                    datasets: [{
                        label: 'Средний балл',
                        data: unitData.map(item => item.avg_score),
                        backgroundColor: unitData.map(item => 
                            item.avg_score >= 70 ? '#22c55e' : 
                            item.avg_score >= 40 ? '#eab308' : '#ef4444'
                        ),
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // График по тестам
            new Chart(document.getElementById('testsChart'), {
                type: 'bar',
                data: {
                    labels: testData.map(item => item.name),
                    datasets: [{
                        label: 'Количество',
                        data: testData.map(item => item.count),
                        backgroundColor: '#6366f1',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y'
                }
            });

            // График по званиям
            new Chart(document.getElementById('ranksChart'), {
                type: 'pie',
                data: {
                    labels: rankData.map(item => item.rank),
                    datasets: [{
                        data: rankData.map(item => item.count),
                        backgroundColor: [
                            '#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899',
                            '#f43f5e', '#f97316', '#eab308', '#84cc16', '#22c55e'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12
                            }
                        }
                    }
                }
            });

            // График по возрасту
            new Chart(document.getElementById('ageChart'), {
                type: 'bar',
                data: {
                    labels: ageData.map(item => item.age_group),
                    datasets: [{
                        label: 'Средний балл',
                        data: ageData.map(item => item.avg_score),
                        backgroundColor: '#8b5cf6',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });

            // График по стажу
            new Chart(document.getElementById('serviceChart'), {
                type: 'bar',
                data: {
                    labels: serviceData.map(item => item.service_group),
                    datasets: [{
                        label: 'Средний балл',
                        data: serviceData.map(item => item.avg_score),
                        backgroundColor: '#0ea5e9',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
