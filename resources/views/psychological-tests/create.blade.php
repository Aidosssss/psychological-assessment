<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Создание психологического теста') }}
            </h2>
            <a href="{{ route('psychological-tests.index') }}"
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
                    <form method="POST" action="{{ route('psychological-tests.store') }}" id="testForm">
                        @csrf

                        <!-- Основная информация -->
                        <div class="mb-8">
                            <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Основная информация</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Название
                                        теста *</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-300 @enderror"
                                        required>
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Код теста
                                        *</label>
                                    <input type="text" name="code" id="code" value="{{ old('code') }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('code') border-red-300 @enderror"
                                        required maxlength="20" placeholder="Например: ANX-01">
                                    @error('code')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-6">
                                <label for="description"
                                    class="block text-sm font-medium text-gray-700 mb-1">Описание</label>
                                <textarea name="description" id="description" rows="3"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror"
                                    placeholder="Краткое описание теста и его целей">{{ old('description') }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mt-6">
                                <label for="instructions"
                                    class="block text-sm font-medium text-gray-700 mb-1">Инструкции для
                                    испытуемого</label>
                                <textarea name="instructions" id="instructions" rows="4"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('instructions') border-red-300 @enderror"
                                    placeholder="Инструкции, которые будут показаны перед началом теста">{{ old('instructions') }}</textarea>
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
                                        value="{{ old('time_limit') }}"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('time_limit') border-red-300 @enderror"
                                        min="1" max="180" placeholder="Оставьте пустым для неограниченного времени">
                                    @error('time_limit')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center pt-6">
                                    <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                    <label for="is_active" class="ml-2 text-sm text-gray-700">Тест активен</label>
                                </div>
                            </div>
                        </div>

                        <!-- Вопросы -->
                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-4 pb-2 border-b">
                                <h3 class="text-lg font-medium text-gray-900">Вопросы теста</h3>
                                <button type="button" onclick="addQuestion()"
                                    class="inline-flex items-center px-3 py-1 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Добавить вопрос
                                </button>
                            </div>

                            <div id="questionsContainer">
                                <!-- Вопросы будут добавляться сюда -->
                            </div>

                            <div id="noQuestionsMessage" class="text-center py-8 text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                <p class="mt-2">Нажмите "Добавить вопрос" чтобы начать</p>
                            </div>
                        </div>

                        <div class="flex justify-end gap-4">
                            <a href="{{ route('psychological-tests.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 transition ease-in-out duration-150">
                                Отмена
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Сохранить тест
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let questionCount = 0;

            const questionTypes = {
                'single': 'Один ответ',
                'multiple': 'Несколько ответов',
                'scale': 'Шкала (1-10)',
                'text': 'Текстовый ответ'
            };

            const categories = {
                'anxiety': 'Тревожность',
                'stress': 'Стресс',
                'depression': 'Депрессия',
                'resilience': 'Устойчивость',
                'motivation': 'Мотивация',
                'aggression': 'Агрессивность',
                'social': 'Социальная адаптация'
            };

            function addQuestion() {
                const container = document.getElementById('questionsContainer');
                const noMessage = document.getElementById('noQuestionsMessage');
                noMessage.style.display = 'none';

                const questionHtml = `
                    <div class="question-block border rounded-lg p-4 mb-4 bg-gray-50" data-question-index="${questionCount}">
                        <div class="flex justify-between items-start mb-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                Вопрос ${questionCount + 1}
                            </span>
                            <button type="button" onclick="removeQuestion(this)" class="text-red-600 hover:text-red-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Тип вопроса *</label>
                                <select name="questions[${questionCount}][question_type]" onchange="handleTypeChange(this)" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    ${Object.entries(questionTypes).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Категория *</label>
                                <select name="questions[${questionCount}][category]" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                    ${Object.entries(categories).map(([value, label]) => `<option value="${value}">${label}</option>`).join('')}
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Текст вопроса *</label>
                            <textarea name="questions[${questionCount}][question_text]" rows="2" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required placeholder="Введите текст вопроса"></textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Вес вопроса</label>
                                <input type="number" name="questions[${questionCount}][weight]" value="1" min="0.1" max="5" step="0.1" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div class="flex items-center pt-6">
                                <input type="checkbox" name="questions[${questionCount}][is_required]" value="1" checked class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <label class="ml-2 text-sm text-gray-700">Обязательный</label>
                            </div>
                        </div>

                        <div class="options-container">
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-sm font-medium text-gray-700">Варианты ответов</label>
                                <button type="button" onclick="addOption(this)" class="text-green-600 hover:text-green-800 text-sm">
                                    + Добавить вариант
                                </button>
                            </div>
                            <div class="options-list space-y-2">
                                ${generateDefaultOptions(questionCount)}
                            </div>
                        </div>
                    </div>
                `;

                container.insertAdjacentHTML('beforeend', questionHtml);
                questionCount++;
            }

            function generateDefaultOptions(qIndex) {
                const defaultOptions = [
                    { text: 'Никогда', score: 0 },
                    { text: 'Редко', score: 1 },
                    { text: 'Иногда', score: 2 },
                    { text: 'Часто', score: 3 },
                    { text: 'Всегда', score: 4 }
                ];

                return defaultOptions.map((opt, i) => `
                    <div class="option-row flex gap-2 items-center">
                        <input type="text" name="questions[${qIndex}][options][${i}][option_text]" value="${opt.text}" placeholder="Текст варианта" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <input type="number" name="questions[${qIndex}][options][${i}][score]" value="${opt.score}" placeholder="Балл" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <button type="button" onclick="removeOption(this)" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                `).join('');
            }

            function handleTypeChange(select) {
                const questionBlock = select.closest('.question-block');
                const optionsContainer = questionBlock.querySelector('.options-container');
                const type = select.value;

                if (type === 'scale' || type === 'text') {
                    optionsContainer.style.display = 'none';
                } else {
                    optionsContainer.style.display = 'block';
                }
            }

            function addOption(button) {
                const optionsList = button.closest('.options-container').querySelector('.options-list');
                const questionBlock = button.closest('.question-block');
                const qIndex = questionBlock.dataset.questionIndex;
                const optionCount = optionsList.querySelectorAll('.option-row').length;

                const optionHtml = `
                    <div class="option-row flex gap-2 items-center">
                        <input type="text" name="questions[${qIndex}][options][${optionCount}][option_text]" placeholder="Текст варианта" class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <input type="number" name="questions[${qIndex}][options][${optionCount}][score]" value="0" placeholder="Балл" class="w-20 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                        <button type="button" onclick="removeOption(this)" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                `;

                optionsList.insertAdjacentHTML('beforeend', optionHtml);
            }

            function removeOption(button) {
                const optionsList = button.closest('.options-list');
                if (optionsList.querySelectorAll('.option-row').length > 2) {
                    button.closest('.option-row').remove();
                } else {
                    alert('Необходимо минимум 2 варианта ответа');
                }
            }

            function removeQuestion(button) {
                const questionBlock = button.closest('.question-block');
                questionBlock.remove();
                updateQuestionNumbers();
            }

            function updateQuestionNumbers() {
                const questions = document.querySelectorAll('.question-block');
                if (questions.length === 0) {
                    document.getElementById('noQuestionsMessage').style.display = 'block';
                }
                questions.forEach((q, i) => {
                    q.querySelector('span').textContent = `Вопрос ${i + 1}`;
                });
            }

            // Добавить один вопрос по умолчанию при загрузке
            document.addEventListener('DOMContentLoaded', function () {
                addQuestion();
            });
        </script>
    @endpush
</x-app-layout>