<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Оценки</h2>
            <a href="{{ route('assessments.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                + Новая оценка
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Фильтры -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('assessments.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Поиск</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="ФИО, номер..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Статус</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Все статусы</option>
                                @foreach($statuses as $key => $name)
                                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Уровень</label>
                            <select name="stability_level" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Все уровни</option>
                                @foreach($stabilityLevels as $key => $level)
                                    <option value="{{ $key }}" {{ request('stability_level') == $key ? 'selected' : '' }}>{{ $level['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Дата от</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Фильтр
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Таблица -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Военнослужащий</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Тест</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Результат</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Уровень</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($assessments as $assessment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $assessment->created_at->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('personnel.show', $assessment->militaryPersonnel) }}" class="text-indigo-600 hover:text-indigo-900">
                                            {{ $assessment->militaryPersonnel->full_name }}
                                        </a>
                                        <p class="text-xs text-gray-500">{{ $assessment->militaryPersonnel->rank }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $assessment->psychologicalTest->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $assessment->percentage_score ? $assessment->percentage_score . '%' : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($assessment->stability_level)
                                            @php
                                                $levelColors = [
                                                    'high' => 'bg-green-100 text-green-800',
                                                    'moderate' => 'bg-yellow-100 text-yellow-800',
                                                    'low' => 'bg-orange-100 text-orange-800',
                                                    'critical' => 'bg-red-100 text-red-800',
                                                ];
                                            @endphp
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $levelColors[$assessment->stability_level] }}">
                                                {{ $stabilityLevels[$assessment->stability_level]['name'] }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusColors = [
                                                'in_progress' => 'bg-yellow-100 text-yellow-800',
                                                'completed' => 'bg-green-100 text-green-800',
                                                'cancelled' => 'bg-gray-100 text-gray-800',
                                            ];
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColors[$assessment->status] }}">
                                            {{ $statuses[$assessment->status] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        @if($assessment->status === 'in_progress')
                                            <a href="{{ route('assessments.conduct', $assessment) }}" class="text-green-600 hover:text-green-900 mr-3">Продолжить</a>
                                        @else
                                            <a href="{{ route('assessments.show', $assessment) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Просмотр</a>
                                        @endif
                                        <form action="{{ route('assessments.destroy', $assessment) }}" method="POST" class="inline" onsubmit="return confirm('Удалить оценку?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-center text-gray-500">Нет данных</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $assessments->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
