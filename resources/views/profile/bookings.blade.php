@extends('layouts.app')

@section('title', 'Мои брони')

@section('content')
<div class="max-w-7xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Мои бронирования</h1>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($bookings->isEmpty())
        <div class="bg-white rounded-lg shadow-md p-8 text-center">
            <i class="fas fa-clock text-gray-300 text-6xl mb-4"></i>
            <h2 class="text-xl font-semibold text-gray-700 mb-2">У вас нет активных броней</h2>
            <p class="text-gray-600 mb-6">Забронируйте места на интересующие вас сеансы</p>
            <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded font-medium transition inline-block">
                Посмотреть сеансы
            </a>
        </div>
    @else
        <div class="space-y-6">
            @foreach($bookings as $booking)
                @php
                    $ticket = $booking->ticket;
                    $session = $ticket->session;
                    $film = $session->film;
                    $seat = $ticket->seat;
                    $isExpired = $booking->isExpired();
                    $remainingTime = $booking->expires_at->diff(now());
                @endphp

                <div class="bg-white rounded-lg shadow-md overflow-hidden {{ $isExpired ? 'border-2 border-red-300' : '' }}">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-start">
                            @if($film->poster_url)
                                <img src="{{ $film->poster_url }}" 
                                     alt="{{ $film->title }}"
                                     class="w-32 h-48 object-cover rounded-lg mr-6 mb-4 md:mb-0">
                            @else
                                <div class="w-32 h-48 bg-gray-200 rounded-lg flex items-center justify-center mr-6 mb-4 md:mb-0">
                                    <i class="fas fa-film text-gray-400 text-3xl"></i>
                                </div>
                            @endif

                            <div class="flex-1">
                                <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $film->title }}</h3>
                                        <div class="space-y-2">
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                <span>{{ $session->start_time->format('d.m.Y') }}</span>
                                            </div>
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-clock mr-2"></i>
                                                <span>{{ $session->start_time->format('H:i') }} - {{ $session->end_time->format('H:i') }}</span>
                                            </div>
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-chair mr-2"></i>
                                                <span>Секция {{ $seat->section }}, Ряд {{ $seat->row }}, Место {{ $seat->number }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 md:mt-0 md:text-right">
                                        <div class="text-2xl font-bold text-blue-600 mb-2">
                                            {{ number_format($ticket->price, 0) }} ₽
                                        </div>
                                        
                                        @if($isExpired)
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                                <i class="fas fa-exclamation-triangle mr-1"></i>Бронь истекла
                                            </span>
                                        @else
                                            <div class="space-y-2">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Действует до: {{ $booking->expires_at->format('H:i') }}
                                                </span>
                                                <div class="text-sm text-gray-500" data-expires-at="{{ $booking->expires_at->toISOString() }}">
                                                    Осталось: <span class="font-medium">{{ $remainingTime->format('%i мин %s сек') }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    @if($isExpired)
                                        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                                            <div class="flex">
                                                <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                                                <div>
                                                    <p class="text-red-800 font-medium">Время бронирования истекло</p>
                                                    <p class="text-red-600 text-sm mt-1">
                                                        Это место будет освобождено автоматически.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                                        <div class="mb-4 sm:mb-0">
                                            <p class="text-sm text-gray-600">Номер брони: {{ $ticket->ticket_number }}</p>
                                        </div>
                                        
                                        <div class="space-x-3">
                                            @if(!$isExpired)
                                                <form action="{{ route('bookings.confirm', $booking->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-medium transition">
                                                        <i class="fas fa-credit-card mr-2"></i>Оплатить
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded font-medium transition"
                                                            onclick="return confirm('Вы уверены, что хотите отменить бронь?')">
                                                        Отменить
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" 
                                                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded font-medium transition">
                                                        Удалить из списка
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($bookings->hasPages())
            <div class="mt-6">
                {{ $bookings->links() }}
            </div>
        @endif
    @endif

    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Как работает бронирование?</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-clock text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="font-medium text-gray-800">15 минут</h4>
                    <p class="text-sm text-gray-600 mt-1">Бронь действительна в течение 15 минут</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-credit-card text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="font-medium text-gray-800">Оплата</h4>
                    <p class="text-sm text-gray-600 mt-1">Оплатите бронь до истечения времени</p>
                </div>
            </div>
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-ticket-alt text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h4 class="font-medium text-gray-800">Билет</h4>
                    <p class="text-sm text-gray-600 mt-1">После оплаты получите электронный билет</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Обновляем таймер каждую секунду
function updateTimers() {
    document.querySelectorAll('[data-expires-at]').forEach(function(element) {
        const expiresAt = new Date(element.dataset.expiresAt);
        const now = new Date();
        const diff = expiresAt - now;
        
        if (diff > 0) {
            const minutes = Math.floor(diff / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            const timeElement = element.querySelector('span');
            if (timeElement) {
                timeElement.textContent = `${minutes} мин ${seconds} сек`;
            }
        } else {
            const timeElement = element.querySelector('span');
            if (timeElement) {
                timeElement.textContent = 'Истекло';
                timeElement.classList.remove('text-gray-500');
                timeElement.classList.add('text-red-600', 'font-medium');
            }
        }
    });
}

// Обновляем таймер каждую секунду
setInterval(updateTimers, 1000);
updateTimers(); // Первоначальный вызов
</script>
@endsection