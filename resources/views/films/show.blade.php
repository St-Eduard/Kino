@extends('layouts.app')

@section('title', $film->title)

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Хлебные крошки -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Главная</a></li>
                <li><i class="fas fa-chevron-right text-gray-400"></i></li>
                <li class="text-gray-500">{{ $film->title }}</li>
            </ol>
        </nav>

        <!-- Информация о фильме -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="md:flex">
                @if($film->poster_url)
                    <div class="md:w-1/3">
                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <div class="{{ $film->poster_url ? 'md:w-2/3' : 'w-full' }} p-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $film->title }}</h1>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-gray-600 mb-1">Жанр</p>
                            <p class="font-medium">{{ $film->genre }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Режиссер</p>
                            <p class="font-medium">{{ $film->director }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Длительность</p>
                            <p class="font-medium">{{ $film->duration }} минут</p>
                        </div>
                        <div>
                            <p class="text-gray-600 mb-1">Статус</p>
                            <p class="font-medium">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $film->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $film->is_active ? 'В прокате' : 'Не в прокате' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <p class="text-gray-600 mb-2">Описание</p>
                        <p class="text-gray-800 leading-relaxed">{{ $film->description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Сеансы -->
            <!-- В блоке с сеансами (примерно строка 60-80) -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Доступные сеансы</h2>
        
        @if($sessions->isEmpty())
            <div class="text-center py-8">
                <i class="fas fa-film text-gray-300 text-6xl mb-4"></i>
                <p class="text-gray-600 text-lg">На данный момент нет доступных сеансов</p>
                <a href="{{ route('home') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
                    ← Вернуться на главную
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach($sessions->groupBy(function($session) {
                    return $session->start_time->format('d.m.Y');
                }) as $date => $dateSessions)
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold text-gray-700 mb-4 border-b pb-2">
                            <i class="far fa-calendar-alt mr-2"></i>{{ $date }}
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($dateSessions as $session)
                                <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition">
                                    <div class="flex justify-between items-start mb-3">
                                        <div>
                                            <div class="text-lg font-bold text-gray-800">
                                                {{ $session->start_time->format('H:i') }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                до {{ $session->end_time->format('H:i') }}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-xl font-bold text-blue-600">
                                                {{ number_format($session->price, 0) }} ₽
                                            </div>
                                            @php
                                                $availableSeats = $session->seats()->where('status', 'available')->count();
                                                $totalSeats = $session->seats()->count();
                                            @endphp
                                            <div class="text-xs text-gray-500 mt-1">
                                                {{ $availableSeats }} из {{ $totalSeats }} мест
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm text-gray-600">
                                            <i class="fas fa-chair mr-1"></i>Зал 1
                                        </div>
                                        <a href="{{ route('sessions.show', $session->id) }}" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                                            Выбрать место
                                        </a>
                                    </div>
                                    
                                    @if($availableSeats < 10)
                                        <div class="mt-3 text-xs text-yellow-600 bg-yellow-50 p-2 rounded">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            Осталось мало мест
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    </div>
@endsection