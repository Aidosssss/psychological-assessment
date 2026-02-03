<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $personnel->full_name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('assessments.create', ['personnel_id' => $personnel->id]) }}"
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700">
                    Начать оценку
                </a>
                <a href="{{ route('personnel.edit', $personnel) }}"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Редактировать
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Информация о военнослужащем -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Личные данные</h3>

                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Личный номер</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->service_number }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Звание</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->rank }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Подразделение</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->unit }}</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Дата рождения</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->birth_date->format('d.m.Y') }}
                                        ({{ $personnel->age }} лет)</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Стаж службы</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->service_years }} лет</dd>
                                </div>
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Пол</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        {{ $personnel->gender == 'male' ? 'Мужской' : 'Женский' }}</dd>
                                </div>
                                @if($personnel->phone)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Телефон</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $personnel->phone }}</dd>
                                    </div>
                                @endif
                                @if($personnel->email)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Email</dt>
                                        <dd class="mt-1 text-sm text-gray-900">{{ $personnel->email }}</dd>
                                    </div>
                                @endif
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Статус</dt>
                                    <dd class="mt-1">
                                        @if($personnel->is_active)
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Активен</span>
                                        @else
                                            <span
                                                class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Неактивен</span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>

                            @if($personnel->notes)
                                <div class="mt-4 pt-4 border-t">
                                    <dt class="text-sm font-medium text-gray-500">Заметки</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $personnel->notes }}</dd>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- История оценок -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">История оценок</h3>

                            @if($personnel->assessments->count() > 0)
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата
                                            </th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Тест
                                            </th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Результат</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                                Уровень</th>
                                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                                Действия</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($personnel->assessments->sortByDesc('created_at') as $assessment)
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    {{ $assessment->created_at->format('d.m.Y') }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-500">
                                                    {{ $assessment->psychologicalTest->name }}
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-900">
                                                    {{ $assessment->percentage_score ?? '-' }}%
                                                </td>
                                                <td class="px-4 py-3">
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
                                                    @if($assessment->stability_level)
                                                        <span
                                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $levelColors[$assessment->stability_level] ?? 'bg-gray-100' }}">
                                                            {{ $levelNames[$assessment->stability_level] ?? $assessment->stability_level }}
                                                        </span>
                                                    @else
                                                        <span class="text-gray-400">В процессе</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-right text-sm">
                                                    <a href="{{ route('assessments.show', $assessment) }}"
                                                        class="text-indigo-600 hover:text-indigo-900">
                                                        Подробнее
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-gray-500 text-center py-8">Нет проведенных оценок</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>