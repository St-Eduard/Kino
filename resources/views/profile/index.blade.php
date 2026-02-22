@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Личный кабинет</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Информация о пользователе -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex flex-col items-center mb-6">
                    <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                        <i class="fas fa-user text-blue-600 text-3xl"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">{{ auth()->user()->name }}</h2>
                    <p class="text-gray-600">{{ auth()->user()->email }}</p>
                    <span class="mt-2 px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                        {{ auth()->user()->role === 'admin' ? 'Администратор' : 'Пользователь' }}
                    </span>
                </div>

                <div class="space-y-4">
                    <a href="{{ route('profile.tickets') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-ticket-alt text-blue-600 mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-800">Мои билеты</p>
                            <p class="text-sm text-gray-600">История покупок</p>
                        </div>
                    </a>

                    <a href="{{ route('profile.bookings') }}" 
                       class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition">
                        <i class="fas fa-clock text-yellow-600 mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-800">Мои брони</p>
                            <p class="text-sm text-gray-600">Активные бронирования</p>
                        </div>
                    </a>

                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.films.index') }}" 
                           class="flex items-center p-3 rounded-lg hover:bg-gray-50 transition">
                            <i class="fas fa-film text-purple-600 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800">Админ-панель</p>
                                <p class="text-sm text-gray-600">Управление сайтом</p>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Статистика и быстрые действия -->
        <div class="md:col-span-2">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Билеты сегодня</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ auth()->user()->tickets()->whereDate('created_at', today())->count() }} из 5
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-ticket-alt text-blue-600"></i>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" 
                             style="width: {{ (auth()->user()->tickets()->whereDate('created_at', today())->count() / 5) * 100 }}%"></div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Активные брони</p>
                            <p class="text-2xl font-bold text-gray-800">
                                {{ auth()->user()->bookings()->where('expires_at', '>', now())->count() }}
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-clock text-yellow-600"></i>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">Брони действительны 15 минут</p>
                </div>
            </div>

            <!-- Последние билеты -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-gray-800">Последние билеты</h3>
                    <a href="{{ route('profile.tickets') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Все билеты →
                    </a>
                </div>

                @php
                    $recentTickets = auth()->user()->tickets()
                        ->with(['session.film', 'seat'])
                        ->orderBy('created_at', 'desc')
                        ->limit(3)
                        ->get();
                @endphp

                @if($recentTickets->isEmpty())
                    <div class="text-center py-8">
                        <i class="fas fa-ticket-alt text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-600">У вас пока нет билетов</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($recentTickets as $ticket)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                <div class="flex items-center">
                                    @if($ticket->session->film->poster_url)
                                        <img src="{{ $ticket->session->film->poster_url }}" 
                                             alt="{{ $ticket->session->film->title }}"
                                             class="w-16 h-24 object-cover rounded mr-4">
                                    @else
                                        <div class="w-16 h-24 bg-gray-200 rounded flex items-center justify-center mr-4">
                                            <i class="fas fa-film text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $ticket->session->film->title }}</p>
                                        <p class="text-sm text-gray-600">
                                            {{ $ticket->session->start_time->format('d.m.Y H:i') }}
                                        </p>
                                        <p class="text-sm text-gray-600">
                                            Место: {{ $ticket->seat->section }}-{{ $ticket->seat->row }}-{{ $ticket->seat->number }}
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        {{ $ticket->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $ticket->isActive() ? 'Активен' : 'Неактивен' }}
                                    </span>
                                    @if($ticket->pdf_path)
                                        <a href="{{ route('tickets.download-pdf', $ticket->id) }}"
                                           class="block mt-2 text-blue-600 hover:text-blue-800 text-sm">
                                            <i class="fas fa-download mr-1"></i>Скачать
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Быстрые действия -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Быстрые действия</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('home') }}" 
                       class="bg-white border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition flex items-center">
                        <i class="fas fa-film text-blue-600 mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-800">Купить билеты</p>
                            <p class="text-sm text-gray-600">Выбрать фильм и места</p>
                        </div>
                    </a>
                    <a href="{{ route('tickets.check') }}" 
                       class="bg-white border border-gray-300 rounded-lg p-4 hover:bg-gray-50 transition flex items-center">
                        <i class="fas fa-search text-green-600 mr-3"></i>
                        <div>
                            <p class="font-medium text-gray-800">Проверить билет</p>
                            <p class="text-sm text-gray-600">По номеру билета</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection