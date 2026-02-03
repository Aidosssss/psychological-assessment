<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Профиль пользователя') }}: {{ $user->name }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('users.edit', $user) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    {{ __('Редактировать') }}
                </a>
                <a href="{{ route('users.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition ease-in-out duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    {{ __('Назад') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Основная информация -->
                <div class="md:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-center mb-6">
                                <div
                                    class="mx-auto h-24 w-24 rounded-full bg-{{ $user->isAdmin() ? 'purple' : 'blue' }}-100 flex items-center justify-center mb-4">
                                    <span
                                        class="text-{{ $user->isAdmin() ? 'purple' : 'blue' }}-600 font-bold text-3xl">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Роли</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @forelse($user->roles as $role)
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $role->name === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ ucfirst($role->name) }}
                                                @if($user->primary_role_id == $role->id)
                                                    <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd"
                                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                            clip-rule="evenodd"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                        @empty
                                            <span class="text-gray-500 text-sm">Без роли</span>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="pt-4 border-t">
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Статус аккаунта</h4>
                                    @if($user->email_verified_at)
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            Email подтвержден
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                            Email не подтвержден
                                        </span>
                                    @endif
                                </div>

                                <div class="pt-4 border-t space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Регистрация:</span>
                                        <span class="text-gray-900">{{ $user->created_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Последнее обновление:</span>
                                        <span class="text-gray-900">{{ $user->updated_at->format('d.m.Y H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Активность -->
                <div class="md:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Активность пользователя</h3>

                            <!-- Статистика -->
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-blue-50 rounded-lg p-4">
                                    <div class="text-2xl font-bold text-blue-600">
                                        {{ $user->assessments->count() ?? 0 }}
                                    </div>
                                    <div class="text-sm text-blue-800">Проведено оценок</div>
                                </div>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <div class="text-2xl font-bold text-green-600">
                                        {{ $user->assessments->where('status', 'completed')->count() ?? 0 }}
                                    </div>
                                    <div class="text-sm text-green-800">Завершено</div>
                                </div>
                            </div>

                            <!-- Последние действия -->
                            <h4 class="text-sm font-medium text-gray-700 mb-3">Последние проведенные оценки</h4>

                            @if(isset($user->conductedAssessments) && $user->conductedAssessments->count() > 0)
                                <div class="space-y-3">
                                    @foreach($user->conductedAssessments->take(5) as $assessment)
                                                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                                                        <div>
                                                                            <div class="font-medium text-gray-900">
                                                                                {{ $assessment->militaryPersonnel->full_name ?? 'Н/Д' }}
                                                                            </div>
                                                                            <div class="text-sm text-gray-500">
                                                                                {{ $assessment->psychologicalTest->name ?? 'Н/Д' }}
                                                                            </div>
                                                                        </div>
                                                                        <div class="text-right">
                                                                            <div class="text-sm text-gray-500">
                                                                                {{ $assessment->created_at->format('d.m.Y') }}
                                                                            </div>
                                                                            @php
                                                                                $statusColors = [
                                                                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                                                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                                                                    'completed' => 'bg-green-100 text-green-800',
                                                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                                                ];
                                                                            @endphp
                                         <span
                                                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusColors[$assessment->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                                                {{ $assessment->status }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                        </path>
                                    </svg>
                                    <p class="mt-2">Нет проведенных оценок</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Опасная зона -->
                    @if($user->id !== auth()->id())
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6 border-2 border-red-200">
                            <div class="p-6">
                                <h3 class="text-lg font-medium text-red-600 mb-4">Опасная зона</h3>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm text-gray-600">Удаление пользователя</p>
                                        <p class="text-xs text-gray-500">Это действие нельзя отменить</p>
                                    </div>
                                    <form action="{{ route('users.destroy', $user) }}" method="POST"
                                        onsubmit="return confirm('Вы уверены, что хотите удалить пользователя {{ $user->name }}? Это действие нельзя отменить.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition ease-in-out duration-150">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Удалить пользователя
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>