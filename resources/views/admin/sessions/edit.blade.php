@extends('layouts.app')

@section('title', 'Редактировать сеанс')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Редактировать сеанс</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.sessions.update', $session->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="film_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Фильм *
                    </label>
                    <select id="film_id" 
                            name="film_id" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            required>
                        <option value="">Выберите фильм</option>
                        @foreach($films as $film)
                            <option value="{{ $film->id }}" 
                                    {{ old('film_id', $session->film_id) == $film->id ? 'selected' : '' }}>
                                {{ $film->title }} ({{ $film->duration }} мин)
                            </option>
                        @endforeach
                    </select>
                    @error('film_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="start_time" class="block text-sm font-medium text-gray-700 mb-2">
                        Дата и время начала *
                    </label>
                    <input type="datetime-local" 
                           id="start_time" 
                           name="start_time" 
                           value="{{ old('start_time', $session->start_time->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('start_time')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                        Цена билета (₽) *
                    </label>
                    <input type="number" 
                           id="price" 
                           name="price" 
                           value="{{ old('price', $session->price) }}"
                           min="0"
                           step="0.01"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="flex items-center">
                        <input type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $session->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">Сеанс активен</span>
                    </label>
                </div>

                <div class="md:col-span-2">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <p class="text-sm text-blue-800">
                                    <strong>Внимание:</strong> Длительность каждого сеанса составляет 3 часа. 
                                    Конечное время будет рассчитано автоматически.
                                </p>
                                <p class="text-sm text-blue-800 mt-2">
                                    <strong>Места:</strong> В этом сеансе {{ $session->seats()->count() }} мест, 
                                    из них свободно: {{ $session->seats()->where('status', 'available')->count() }}.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.sessions.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition">
                    Отмена
                </a>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
                    Сохранить изменения
                </button>
            </div>
        </form>
    </div>
</div>
@endsection