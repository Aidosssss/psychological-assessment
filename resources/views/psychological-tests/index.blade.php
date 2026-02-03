<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-bold text-3xl text-gray-900 leading-tight" data-key="tests">
                    {{ __('Психологические тесты') }}
                </h2>
                <p class="text-gray-600 text-sm mt-1">Банк психологических оценочных инструментов</p>
            </div>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('psychological-tests.create') }}"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-wide hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    {{ __('Добавить новый тест') }}
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Статистика -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
                    <div>
                        <p class="text-gray-600 text-sm font-medium" data-key="totalTests">Всего тестов</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $tests->total() }}</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
                    <div>
                        <p class="text-gray-600 text-sm font-medium" data-key="active">Активных</p>
                        <p class="text-3xl font-bold text-green-600">{{ $tests->where('is_active', true)->count() }}
                        </p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
                    <div>
                        <p class="text-gray-600 text-sm font-medium" data-key="questions">Вопросов</p>
                        <p class="text-3xl font-bold text-purple-600">{{ $tests->sum('questions_count') ?? 0 }}</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-orange-500">
                    <div>
                        <p class="text-gray-600 text-sm font-medium" data-key="assessments_count">Проведено оценок</p>
                        <p class="text-3xl font-bold text-orange-600">{{ $tests->sum('assessments_count') ?? 0 }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Фильтры -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl mb-8">
                <div class="p-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6" data-key="filtersSearch">
                        Фильтры и поиск
                    </h3>
                    <form method="GET" action="{{ route('psychological-tests.index') }}" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-key="searchByNameCode">Поиск по названию или коду</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Введите название или код теста..."
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" data-key="status">Статус</label>
                                <select name="is_active"
                                    class="w-full px-4 py-2 rounded-lg border border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition">
                                    <option value="">Все статусы</option>
                                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Активные
                                    </option>
                                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Неактивные
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">&nbsp;</label>
                                <div class="flex gap-3 h-10">
                                    <button type="submit"
                                        class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-medium text-white hover:bg-blue-700 transition">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                        Поиск
                                    </button>
                                    <a href="{{ route('psychological-tests.index') }}"
                                        class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-gray-200 border border-transparent rounded-lg font-medium text-gray-700 hover:bg-gray-300 transition">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Сбросить
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Список тестов -->
            @if($tests->count() > 0)
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($tests as $test)
                            <div
                                class="bg-white rounded-xl shadow-md hover:shadow-2xl transition duration-300 overflow-hidden border border-gray-100 hover:border-blue-200 group">
                                <!-- Заголовок карточки -->
                                <div
                                    class="h-2 bg-gradient-to-r {{ $test->is_active ? 'from-green-400 to-green-600' : 'from-gray-300 to-gray-400' }}">
                                </div>

                                <div class="p-6">
                                    <!-- Статус и код -->
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex gap-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $test->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                {{ $test->is_active ? '✓ Активен' : 'Неактивен' }}
                                            </span>
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                                {{ $test->code }}
                                            </span>
                                        </div>
                                        @if($test->time_limit)
                                            <div
                                                class="flex items-center gap-1 text-xs text-gray-600 bg-yellow-50 px-3 py-1 rounded-lg">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z">
                                                    </path>
                                                </svg>
                                                {{ $test->time_limit }} мин
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Название теста -->
                                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition">
                                        {{ $test->name }}
                                    </h3>

                                    <!-- Описание -->
                                    @if($test->description)
                                        <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
                                            {{ $test->description }}
                                        </p>
                                    @endif

                                    <!-- Статистика -->
                                    <div class="space-y-3 mb-6 bg-gray-50 -mx-6 px-6 py-4">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                                <span class="text-sm text-gray-700">Вопросов</span>
                                            </div>
                                            <span
                                                class="font-bold text-lg text-gray-900">{{ $test->questions_count ?? 0 }}</span>
                                        </div>

                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                                    </path>
                                                </svg>
                                                <span class="text-sm text-gray-700">Оценок</span>
                                            </div>
                                            <span
                                                class="font-bold text-lg text-gray-900">{{ $test->assessments_count ?? 0 }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Кнопки действия -->
                                <div
                                    class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-between items-center gap-3">
                                    <a href="{{ route('psychological-tests.show', $test) }}"
                                        class="flex-1 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">
                                        <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        Просмотр
                                    </a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('psychological-tests.edit', $test) }}"
                                            class="inline-flex items-center justify-center px-4 py-2 bg-yellow-500 text-white font-medium rounded-lg hover:bg-yellow-600 transition"
                                            title="Редактировать">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('psychological-tests.destroy', $test) }}" method="POST"
                                            class="inline" onsubmit="return confirm('Вы уверены? Это действие нельзя отменить.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition"
                                                title="Удалить">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Пагинация -->
                    <div class="flex justify-center mt-8">
                        {{ $tests->links() }}
                    </div>
                </div>
            @else
                <!-- Пустое состояние -->
                <div class="bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="text-center py-16 px-6">
                        <svg class="mx-auto h-20 w-20 text-gray-300 mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        <h3 class="mt-4 text-xl font-semibold text-gray-900">Тесты не найдены</h3>
                        <p class="mt-2 text-gray-600">
                            @if(request()->hasAny(['search', 'is_active']))
                                Попробуйте изменить параметры поиска или сбросить фильтры
                            @else
                                Начните с создания нового теста
                            @endif
                        </p>
                        @if(auth()->user()->isAdmin())
                            <div class="mt-8 flex justify-center gap-4">
                                <a href="{{ route('psychological-tests.create') }}"
                                    class="inline-flex items-center px-6 py-3 bg-blue-600 border border-transparent rounded-lg font-semibold text-white hover:bg-blue-700 transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Создать тест
                                </a>
                                @if(request()->hasAny(['search', 'is_active']))
                                    <a href="{{ route('psychological-tests.index') }}"
                                        class="inline-flex items-center px-6 py-3 bg-gray-300 border border-transparent rounded-lg font-semibold text-gray-700 hover:bg-gray-400 transition">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Сбросить фильтры
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endif
</x-app-layout>