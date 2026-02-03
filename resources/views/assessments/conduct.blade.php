<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Тестирование: {{ $assessment->militaryPersonnel->full_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Информация о тесте -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">{{ $assessment->psychologicalTest->name }}
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $assessment->psychologicalTest->description }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Военнослужащий:</p>
                            <p class="font-medium">{{ $assessment->militaryPersonnel->full_name }}</p>
                            <p class="text-sm text-gray-500">{{ $assessment->militaryPersonnel->rank }},
                                {{ $assessment->militaryPersonnel->unit }}</p>
                        </div>
                    </div>
                    @if($assessment->psychologicalTest->instructions)
                        <div class="mt-4 p-4 bg-blue-50 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-800">Инструкция:</h4>
                            <p class="mt-1 text-sm text-blue-700">{{ $assessment->psychologicalTest->instructions }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Форма с вопросами -->
            <form method="POST" action="{{ route('assessments.submit', $assessment) }}" id="assessmentForm">
                @csrf

                <div class="space-y-6">
                    @foreach($assessment->psychologicalTest->questions as $index => $question)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="flex items-start">
                                    <span
                                        class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-indigo-100 text-indigo-800 rounded-full font-medium text-sm">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="ml-4 flex-1">
                                        <p class="text-gray-900 font-medium">{{ $question->question_text }}</p>
                                        @if($question->category)
                                            <span
                                                class="inline-flex mt-1 px-2 py-0.5 text-xs rounded bg-gray-100 text-gray-600">
                                                {{ \App\Models\Question::getCategories()[$question->category] ?? $question->category }}
                                            </span>
                                        @endif

                                        <input type="hidden" name="answers[{{ $index }}][question_id]"
                                            value="{{ $question->id }}">

                                        <div class="mt-4">
                                            @if($question->question_type === 'single_choice')
                                                <div class="space-y-2">
                                                    @foreach($question->answerOptions as $option)
                                                        <label
                                                            class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                                                            <input type="radio" name="answers[{{ $index }}][answer_option_id]"
                                                                value="{{ $option->id }}" required
                                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                                            <span class="ml-3 text-gray-700">{{ $option->option_text }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            @elseif($question->question_type === 'scale')
                                                <div class="flex items-center space-x-4 mt-2">
                                                    <span class="text-sm text-gray-500">Совсем нет</span>
                                                    @for($i = 1; $i <= 10; $i++)
                                                        <label class="flex flex-col items-center cursor-pointer">
                                                            <input type="radio" name="answers[{{ $index }}][scale_value]"
                                                                value="{{ $i }}" required
                                                                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                                                            <span class="mt-1 text-xs text-gray-500">{{ $i }}</span>
                                                        </label>
                                                    @endfor
                                                    <span class="text-sm text-gray-500">Полностью</span>
                                                </div>
                                            @elseif($question->question_type === 'text')
                                                <textarea name="answers[{{ $index }}][text_answer]" rows="3" required
                                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                    placeholder="Введите ваш ответ..."></textarea>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 flex justify-between items-center">
                        <form action="{{ route('assessments.cancel', $assessment) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit"
                                onclick="return confirm('Вы уверены, что хотите отменить тестирование?')"
                                class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                Отменить тестирование
                            </button>
                        </form>
                        <button type="submit" form="assessmentForm"
                            class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-green-700">
                            Завершить и получить результат
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>