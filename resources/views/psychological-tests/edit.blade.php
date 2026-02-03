<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Редактирование теста') }}: {{ $test->name }}
            </h2>
            <a href="{{ route('psychological-tests.show', $test) }}"
                class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                {{ __('Назад') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('psychological-tests.update', $test) }}" id="testForm">
                        @csrf
                        @method('PUT')

                        <!-- Основная информация -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Основная информация</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Название
                                        теста *</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $test->name) }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror"
                                        required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Код теста
                                        *</label>
                                    <input type="text" name="code" id="code" value="{{ old('code', $test->code) }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-300 @enderror"
                                        required maxlength="20">
                                    @error('code')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                                <textarea name="description" id="description" rows="3"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror">{{ old('description', $test->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-6">
                                <label for="instructions"
                                    class="block text-sm font-medium text-gray-700 mb-1">Инструкции для
                                    испытуемого</label>
                                <textarea name="instructions" id="instructions" rows="4"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('instructions') border-red-300 @enderror">{{ old('instructions', $test->instructions) }}</textarea>
                                @error('instructions')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                                <div>
                                    <label for="time_limit"
                                        class="block text-sm font-medium text-gray-700 mb-1">Ограничение времени
                                        (минуты)</label>
                                    <input type="number" name="time_limit" id="time_limit"
                                        value="{{ old('time_limit', $test->time_limit) }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('time_limit') border-red-300 @enderror"
                                        min="1" max="180">
                                    @error('time_limit')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center pt-6">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $test->is_active) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <label for="is_active" class="ml-2 text-sm text-gray-700">Тест активен</label>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-4">
                            <a href="{{ route('psychological-tests.show', $test) }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition ease-in-out duration-150">
                                Отмена
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Сохранить изменения
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Управление вопросами -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6 pb-2 border-b">
                        <h3 class="text-lg font-medium text-gray-900">Вопросы теста</h3>
                        <button type="button" onclick="openAddQuestionModal()"
                            class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            Добавить вопрос
                        </button>
                    </div>

                    @if($test->questions->count() > 0)
                        <div class="space-y-4" id="questionsList">
                            @foreach($test->questions->sortBy('order') as $index => $question)
                                                    <div class="border rounded-lg p-4 bg-gray-50" data-question-id="{{ $question->id }}">
                                                        <div class="flex justify-between items-start">
                                                            <div class="flex-1">
                                                                <div class="flex items-center gap-2 mb-2">
                                                                    <span
                                                                        class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold">
                                                                        {{ $index + 1 }}
                                                                    </span>
                                                                    @php
                                                                        $typeNames = [
                                                                            'single' => 'Один ответ',
                                                                            'multiple' => 'Несколько ответов',
                                                                            'scale' => 'Шкала',
                                                                            'text' => 'Текст'
                                                                        ];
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
                                 <span
                                                                        class="px-2 py-0.5 text-xs font-medium bg-purple-100 text-purple-800 rounded">
                                                                        {{ $typeNames[$question->question_type] ?? $question->question_type }}
                                                                    </span>
                                                                    <span class="px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                                                        {{ $categoryNames[$question->category] ?? $question->category }}
                                                                    </span>
                                                                </div>
                                                                <p class="text-gray-900">{{ $question->question_text }}</p>
                                                                @if($question->answerOptions->count() > 0)
                                                                    <div class="mt-2 text-sm text-gray-500">
                                                                        {{ $question->answerOptions->count() }} вариантов ответа
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <form action="{{ route('psychological-tests.remove-question', [$test, $question]) }}"
                                                                method="POST" class="ml-4" onsubmit="return confirm('Удалить этот вопрос?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-red-600 hover:text-red-800">
                                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                        </path>
                                                                    </svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                            <p class="mt-2">В тесте нет вопросов</p>
                            <p class="text-sm">Нажмите "Добавить вопрос" чтобы начать</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal для добавления вопроса -->
    <div id="addQuestionModal"
        class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                <h3 class="text-lg font-medium text-gray-900">Добавить вопрос</h3>
                <button type="button" onclick="closeAddQuestionModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <form action="{{ route('psychological-tests.add-question', $test) }}" method="POST" id="addQuestionForm">
                @csrf

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тип вопроса *</label>
                        <select name="question_type" id="modalQuestionType" onchange="handleModalTypeChange()"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                            <option value="single">Один ответ</option>
                            <option value="multiple">Несколько ответов</option>
                            <option value="scale">Шкала (1-10)</option>
                            <option value="text">Текстовый ответ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Категория *</label>
                        <select name="category"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required>
                            <option value="anxiety">Тревожность</option>
                            <option value="stress">Стресс</option>
                            <option value="depression">Депрессия</option>
                            <option value="resilience">Устойчивость</option>
                            <option value="motivation">Мотивация</option>
                            <option value="aggression">Агрессивность</option>
                            <option value="social">Социальная адаптация</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Текст вопроса *</label>
                    <textarea name="question_text" rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        required></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Вес вопроса</label>
                        <input type="number" name="weight" value="1" min="0.1" max="5" step="0.1"
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex items-center pt-6">
                        <input type="checkbox" name="is_required" value="1" checked
                            class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                        <label class="ml-2 text-sm text-gray-700">Обязательный</label>
                    </div>
                </div>

                <div id="modalOptionsContainer">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Варианты ответов</label>
                    <div id="modalOptionsList" class="space-y-2">
                        <div class="option-row flex gap-2 items-center">
                            <input type="text" name="options[0][option_text]" value="Никогда"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <input type="number" name="options[0][score]" value="0"
                                class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <button type="button" onclick="removeModalOption(this)"
                                class="text-red-500 hover:text-red-700">×</button>
                        </div>
                        <div class="option-row flex gap-2 items-center">
                            <input type="text" name="options[1][option_text]" value="Редко"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <input type="number" name="options[1][score]" value="1"
                                class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <button type="button" onclick="removeModalOption(this)"
                                class="text-red-500 hover:text-red-700">×</button>
                        </div>
                        <div class="option-row flex gap-2 items-center">
                            <input type="text" name="options[2][option_text]" value="Иногда"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <input type="number" name="options[2][score]" value="2"
                                class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <button type="button" onclick="removeModalOption(this)"
                                class="text-red-500 hover:text-red-700">×</button>
                        </div>
                        <div class="option-row flex gap-2 items-center">
                            <input type="text" name="options[3][option_text]" value="Часто"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <input type="number" name="options[3][score]" value="3"
                                class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <button type="button" onclick="removeModalOption(this)"
                                class="text-red-500 hover:text-red-700">×</button>
                        </div>
                        <div class="option-row flex gap-2 items-center">
                            <input type="text" name="options[4][option_text]" value="Всегда"
                                class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <input type="number" name="options[4][score]" value="4"
                                class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <button type="button" onclick="removeModalOption(this)"
                                class="text-red-500 hover:text-red-700">×</button>
                        </div>
                    </div>
                    <button type="button" onclick="addModalOption()"
                        class="mt-2 text-green-600 hover:text-green-800 text-sm">+ Добавить вариант</button>
                </div>

                <div class="flex justify-end gap-4 mt-6 pt-4 border-t">
                    <button type="button" onclick="closeAddQuestionModal()"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 text-sm font-medium">
                        Отмена
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">
                        Добавить
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            let modalOptionCount = 5;

            function openAddQuestionModal() {
                document.getElementById('addQuestionModal').classList.remove('hidden');
            }

            function closeAddQuestionModal() {
                document.getElementById('addQuestionModal').classList.add('hidden');
                document.getElementById('addQuestionForm').reset();
            }

            function handleModalTypeChange() {
                const type = document.getElementById('modalQuestionType').value;
                const optionsContainer = document.getElementById('modalOptionsContainer');

                if (type === 'scale' || type === 'text') {
                    optionsContainer.style.display = 'none';
                } else {
                    optionsContainer.style.display = 'block';
                }
            }

            function addModalOption() {
                const list = document.getElementById('modalOptionsList');
                const html = `
                    <div class="option-row flex gap-2 items-center">
                        <input type="text" name="options[${modalOptionCount}][option_text]" placeholder="Текст варианта" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <input type="number" name="options[${modalOptionCount}][score]" value="0" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <button type="button" onclick="removeModalOption(this)" class="text-red-500 hover:text-red-700">×</button>
                    </div>
                `;
                list.insertAdjacentHTML('beforeend', html);
                modalOptionCount++;
            }

            function removeModalOption(button) {
                const list = document.getElementById('modalOptionsList');
                if (list.querySelectorAll('.option-row').length > 2) {
                    button.closest('.option-row').remove();
                } else {
                    alert('Необходимо минимум 2 варианта ответа');
                }
            }

            // Close modal on outside click
            document.getElementById('addQuestionModal').addEventListener('click', function (e) {
                if (e.target === this) {
                    closeAddQuestionModal();
                }
            });
        </script>
    @endpush
</x-app-layout>