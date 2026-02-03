<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Новая оценка</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('assessments.store') }}">
                        @csrf

                        <div class="space-y-6">
                            <div>
                                <label for="military_personnel_id" class="block text-sm font-medium text-gray-700">Военнослужащий *</label>
                                <select name="military_personnel_id" id="military_personnel_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Выберите военнослужащего</option>
                                    @foreach($personnel as $person)
                                        <option value="{{ $person->id }}" {{ old('military_personnel_id', request('personnel_id')) == $person->id ? 'selected' : '' }}>
                                            {{ $person->full_name }} ({{ $person->rank }}, {{ $person->unit }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('military_personnel_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="psychological_test_id" class="block text-sm font-medium text-gray-700">Психологический тест *</label>
                                <select name="psychological_test_id" id="psychological_test_id" required
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">Выберите тест</option>
                                    @foreach($tests as $test)
                                        <option value="{{ $test->id }}" {{ old('psychological_test_id') == $test->id ? 'selected' : '' }}>
                                            {{ $test->name }} ({{ $test->questions_count }} вопросов)
                                        </option>
                                    @endforeach
                                </select>
                                @error('psychological_test_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700">Заметки</label>
                                <textarea name="notes" id="notes" rows="3"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end gap-4">
                            <a href="{{ route('assessments.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300">
                                Отмена
                            </a>
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                Начать тестирование
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
