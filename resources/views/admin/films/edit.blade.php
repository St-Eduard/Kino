@extends('layouts.app')

@section('title', 'Редактировать фильм')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Редактировать фильм</h1>

    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.films.update', $film->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Текущий постер
                        </label>
                        @if($film->poster_url)
                            <div class="flex items-start space-x-4">
                                <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" 
                                     class="w-48 h-64 object-cover rounded-lg">
                                <div class="text-sm text-gray-600">
                                    <p class="font-medium">Информация:</p>
                                    <p class="mt-1">Если загрузить новый файл, текущий будет заменен.</p>
                                    <p class="mt-1">Или можно указать новую ссылку.</p>
                                </div>
                            </div>
                        @else
                            <div class="w-48 h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-film text-gray-400 text-3xl"></i>
                                <span class="ml-2 text-gray-600">Постера нет</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Название фильма *
                    </label>
                    <input type="text" 
                           id="title" 
                           name="title" 
                           value="{{ old('title', $film->title) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Описание *
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                              required>{{ old('description', $film->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="duration" class="block text-sm font-medium text-gray-700 mb-2">
                        Длительность (минут) *
                    </label>
                    <input type="number" 
                           id="duration" 
                           name="duration" 
                           value="{{ old('duration', $film->duration) }}"
                           min="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('duration')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="genre" class="block text-sm font-medium text-gray-700 mb-2">
                        Жанр *
                    </label>
                    <input type="text" 
                           id="genre" 
                           name="genre" 
                           value="{{ old('genre', $film->genre) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('genre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="director" class="block text-sm font-medium text-gray-700 mb-2">
                        Режиссер *
                    </label>
                    <input type="text" 
                           id="director" 
                           name="director" 
                           value="{{ old('director', $film->director) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           required>
                    @error('director')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">
                        Новый постер (файл)
                    </label>
                    <input type="file" 
                           id="poster" 
                           name="poster" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">JPEG, PNG, JPG, GIF, WEBP до 2MB</p>
                    @error('poster')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="poster_url" class="block text-sm font-medium text-gray-700 mb-2">
                        Или новая ссылка
                    </label>
                    <input type="url" 
                           id="poster_url" 
                           name="poster_url" 
                           value="{{ old('poster_url', $film->poster_url) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="https://example.com/poster.jpg">
                    <p class="text-xs text-gray-500 mt-1">Оставьте пустым, чтобы удалить постер</p>
                    @error('poster_url')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="flex items-center">
                        <input type="checkbox" 
                               id="is_active" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $film->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">Фильм активен</span>
                    </label>
                    @error('is_active')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('admin.films.index') }}" 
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