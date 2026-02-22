@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Сегодня в кино</h1>
        <p class="text-gray-600">Выберите фильм и сеанс для покупки билетов</p>
        <div class="mt-4 flex items-center text-sm text-blue-600">
            <i class="fas fa-info-circle mr-2"></i>
            <span>Кинотеатр работает с 08:00 до 23:00. Последний сеанс начинается в 20:00</span>
        </div>
    </div>

    @if($films->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            На сегодня сеансов нет. Пожалуйста, зайдите позже.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($films as $film)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    @if($film->poster_url)
                        <img src="{{ $film->poster_url }}" alt="{{ $film->title }}" class="w-full h-64 object-cover">
                    @else
                        <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-film text-gray-400 text-6xl"></i>
                        </div>
                    @endif
                    
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $film->title }}</h2>
                        <p class="text-gray-600 text-sm mb-4">{{ $film->genre }} • {{ $film->duration }} мин</p>
                        <p class="text-gray-700 mb-4 line-clamp-3">{{ $film->description }}</p>
                        
                        <!-- Сеансы на сегодня -->
                        <div class="mt-4">
                            <h3 class="font-semibold text-gray-700 mb-2">Сеансы на сегодня:</h3>
                            <div class="space-y-2">
                                @foreach($film->sessions as $session)
                                    @php
                                        $availableSeats = $session->seats()->where('status', 'available')->count();
                                        $isAlmostFull = $availableSeats < 10;
                                    @endphp
                                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded hover:bg-gray-100 transition">
                                        <div>
                                            <span class="font-medium">{{ $session->start_time->format('H:i') }}</span>
                                            <span class="text-sm text-gray-500 ml-2">Зал 1</span>
                                            @if($isAlmostFull)
                                                <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Мало мест
                                                </span>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-4">
                                            <span class="font-bold text-blue-600">{{ number_format($session->price, 0) }} ₽</span>
                                            <a href="{{ route('sessions.show', $session->id) }}" 
                                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm transition">
                                                Выбрать место
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Кнопка "Все сеансы фильма" -->
                            <div class="mt-6 text-center">
                                <a href="{{ route('films.show', $film->id) }}" 
                                class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium px-6 py-3 rounded-lg transition duration-300">
                                    <i class="fas fa-film mr-2"></i>Все сеансы фильма
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Правила кинотеатра -->
    <div class="mt-12 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Правила кинотеатра</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex items-start space-x-3">
                <i class="fas fa-clock text-blue-600 mt-1"></i>
                <div>
                    <h3 class="font-semibold text-gray-700">Время работы</h3>
                    <p class="text-gray-600">Ежедневно с 08:00 до 23:00</p>
                    <p class="text-gray-600 text-sm">Последний сеанс начинается в 20:00</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <i class="fas fa-chair text-blue-600 mt-1"></i>
                <div>
                    <h3 class="font-semibold text-gray-700">Бронирование</h3>
                    <p class="text-gray-600">Максимум 5 билетов в день на одного пользователя</p>
                    <p class="text-gray-600 text-sm">Бронь действует 15 минут</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <i class="fas fa-ticket-alt text-blue-600 mt-1"></i>
                <div>
                    <h3 class="font-semibold text-gray-700">Билеты</h3>
                    <p class="text-gray-600">1 билет = 1 место. Покупка только для авторизованных пользователей</p>
                    <p class="text-gray-600 text-sm">PDF билет доступен после оплаты</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <i class="fas fa-hourglass-half text-blue-600 mt-1"></i>
                <div>
                    <h3 class="font-semibold text-gray-700">Длительность сеанса</h3>
                    <p class="text-gray-600">Каждый сеанс длится 3 часа</p>
                    <p class="text-gray-600 text-sm">80 мест в зале (4 секции по 20 мест)</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Быстрые ссылки -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('tickets.check') }}" 
           class="bg-white border border-gray-300 rounded-lg p-6 hover:shadow-md transition text-center">
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-search text-green-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Проверка билета</h3>
            <p class="text-gray-600 text-sm">Проверьте актуальность билета по номеру</p>
        </a>
        
        @auth
            <a href="{{ route('profile.tickets') }}" 
               class="bg-white border border-gray-300 rounded-lg p-6 hover:shadow-md transition text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Мои билеты</h3>
                <p class="text-gray-600 text-sm">Просмотр и скачивание билетов</p>
            </a>
        @else
            <a href="{{ route('login') }}" 
               class="bg-white border border-gray-300 rounded-lg p-6 hover:shadow-md transition text-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-sign-in-alt text-yellow-600 text-xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 mb-2">Войти в аккаунт</h3>
                <p class="text-gray-600 text-sm">Для покупки и бронирования билетов</p>
            </a>
        @endauth
        
        <a href="{{ route('register') }}" 
           class="bg-white border border-gray-300 rounded-lg p-6 hover:shadow-md transition text-center">
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-plus text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Регистрация</h3>
            <p class="text-gray-600 text-sm">Создайте аккаунт для покупки билетов</p>
        </a>
    </div>

    <!-- Информация о системе -->
    <div class="mt-8 bg-gray-100 border border-gray-300 rounded-lg p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">О системе онлайн-бронирования</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $films->count() }}</div>
                <p class="text-gray-700">Фильмов сегодня</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-green-600 mb-2">80</div>
                <p class="text-gray-700">Мест в зале</p>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-yellow-600 mb-2">5</div>
                <p class="text-gray-700">Максимум билетов в день</p>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Автоматическое обновление времени сеансов
    document.addEventListener('DOMContentLoaded', function() {
        function updateSessionTimes() {
            document.querySelectorAll('.session-time').forEach(function(element) {
                const sessionTime = element.dataset.time;
                const now = new Date();
                const sessionDate = new Date(sessionTime);
                const diff = sessionDate - now;
                
                if (diff > 0) {
                    const hours = Math.floor(diff / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    
                    if (hours > 0) {
                        element.textContent = `Через ${hours}ч ${minutes}м`;
                    } else if (minutes > 30) {
                        element.textContent = `Через ${minutes} минут`;
                    } else if (minutes > 0) {
                        element.textContent = `Скоро (${minutes}м)`;
                        element.classList.add('text-yellow-600', 'font-bold');
                    } else {
                        element.textContent = 'Сейчас';
                        element.classList.add('text-red-600', 'font-bold');
                    }
                } else {
                    element.textContent = 'Прошел';
                    element.classList.add('text-gray-400');
                }
            });
        }
        
        // Обновляем каждую минуту
        updateSessionTimes();
        setInterval(updateSessionTimes, 60000);
    });
</script>
@endsection