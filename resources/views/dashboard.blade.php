<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" data-key="dashboard">
            Панель управления
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Статистические карточки -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Всего военнослужащих -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500" data-key="personnel">Военнослужащие</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_personnel'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Всего тестов -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-100 text-green-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500" data-key="tests">Активных тестов</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_tests'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Завершенные оценки -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Завершено оценок</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['total_assessments'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ожидающие завершения -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">В процессе</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $stats['pending_assessments'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Графики -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- График распределения по уровням стабильности -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Распределение по уровням устойчивости</h3>
        <div style="max-width: 300px; margin: 0 auto;">
                            <canvas id="stabilityChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- График оценок по месяцам -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Динамика оценок</h3>
        <div style="max-height: 250px;">
                            <canvas id="monthlyChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Последние оценки -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">Последние оценки</h3>
                            <a href="{{ route('assessments.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Все оценки →</a>
                        </div>
                        <div class="space-y-3">
                            @forelse($recentAssessments as $assessment)
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $assessment->militaryPersonnel->full_name }}</p>
                                        <p class="text-sm text-gray-500">{{ $assessment->psychologicalTest->name }}</p>
                                    </div>
                                    <div class="text-right">
                                        @php
                                            $levelColors = [
                                                'high' => 'bg-green-100 text-green-800',
                                                'moderate' => 'bg-yellow-100 text-yellow-800',
                                                'low' => 'bg-orange-100 text-orange-800',
                                                'critical' => 'bg-red-100 text-red-800',
                                            ];
                                            $levelNames = [
                                                'high' => 'Высокий',
                                                'moderate' => 'Средний',
                                                'low' => 'Низкий',
                                                'critical' => 'Критический',
                                            ];
                                        @endphp
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $levelColors[$assessment->stability_level] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $levelNames[$assessment->stability_level] ?? 'Неизвестно' }}
                                        </span>
                                        <p class="text-sm text-gray-500 mt-1">{{ $assessment->percentage_score }}%</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Нет завершенных оценок</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Критические случаи -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-medium text-gray-900">
                                <span class="text-red-600">⚠️</span> Требуют внимания
                            </h3>
                            <a href="{{ route('assessments.index', ['stability_level' => 'critical']) }}" class="text-sm text-red-600 hover:text-red-800">Все критические →</a>
                        </div>
                        <div class="space-y-3">
                            @forelse($criticalCases as $assessment)
                                <div class="flex items-center justify-between p-3 bg-red-50 border border-red-100 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $assessment->militaryPersonnel->full_name }}</p>
                                        <p class="text-sm text-gray-500">{{ $assessment->militaryPersonnel->unit }}</p>
                                    </div>
                                    <div class="text-right">
                                        <a href="{{ route('assessments.show', $assessment) }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                                            Подробнее →
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">{{ $assessment->completed_at->format('d.m.Y') }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Критических случаев нет</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Быстрые действия -->
            <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Быстрые действия</h3>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <a href="{{ route('assessments.create') }}" class="flex items-center p-4 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <div class="ml-4">
                                <p class="font-medium text-gray-900">Новая оценка</p>
                                <p class="text-sm text-gray-500">Начать тестирование</p>
                            </div>
                        </a>
                        <a href="{{ route('personnel.create') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                            <div class="ml-4">
                                <p class="font-medium text-gray-900">Добавить военнослужащего</p>
                                <p class="text-sm text-gray-500">Регистрация нового</p>
                            </div>
                        </a>
                        <a href="{{ route('psychological-tests.create') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <div class="ml-4">
                                <p class="font-medium text-gray-900">Создать тест</p>
                                <p class="text-sm text-gray-500">Новый психологический тест</p>
                            </div>
                        </a>
                        <a href="{{ route('statistics.index') }}" class="flex items-center p-4 bg-cyan-50 rounded-lg hover:bg-cyan-100 transition-colors">
                            <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <div class="ml-4">
                                <p class="font-medium text-gray-900">Статистика</p>
                                <p class="text-sm text-gray-500">Аналитика и отчёты</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const stabilityData = @json($stabilityDistribution);
        const stabilityCtx = document.getElementById('stabilityChart').getContext('2d');
        
        new Chart(stabilityCtx, {
            type: 'doughnut',
            data: {
                labels: ['Высокий', 'Средний', 'Низкий', 'Критический'],
                datasets: [{
                    data: [
                        stabilityData['high'] || 0,
                        stabilityData['moderate'] || 0,
                        stabilityData['low'] || 0,
                        stabilityData['critical'] || 0
                    ],
                    backgroundColor: ['rgb(34, 197, 94)', 'rgb(234, 179, 8)', 'rgb(249, 115, 22)', 'rgb(239, 68, 68)'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        const monthlyData = @json($monthlyStats);
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [{
                    label: 'Количество оценок',
                    data: monthlyData.map(item => item.count),
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.3
                }, {
                    label: 'Средний балл (%)',
                    data: monthlyData.map(item => item.avg_score),
                    borderColor: 'rgb(34, 197, 94)',
                    fill: false,
                    tension: 0.3,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { type: 'linear', display: true, position: 'left', title: { display: true, text: 'Количество' } },
                    y1: { type: 'linear', display: true, position: 'right', min: 0, max: 100, title: { display: true, text: 'Средний балл (%)' }, grid: { drawOnChartArea: false } }
                },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>
    @endpush
</x-app-layout>
