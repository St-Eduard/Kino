<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Кинотеатр - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Навигация -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-2xl font-bold">Кинотеатр</a>
                    <div class="hidden md:flex space-x-6">
                        <a href="{{ route('home') }}" class="hover:text-blue-200 transition">Главная</a>
                        <a href="{{ route('tickets.check') }}" class="hover:text-blue-200 transition">Проверка билета</a>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <div class="relative group">
                                    <a href="#" class="hover:text-blue-200 transition flex items-center">
                                        <i class="fas fa-cog mr-1"></i> Админ-панель
                                    </a>
                                    <div class="absolute left-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                        <a href="{{ route('admin.films.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                            <i class="fas fa-film mr-2 text-blue-600"></i>Фильмы
                                        </a>
                                        <a href="{{ route('admin.sessions.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                            <i class="fas fa-clock mr-2 text-green-600"></i>Сеансы
                                        </a>
                                        <a href="{{ route('admin.tickets.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                            <i class="fas fa-ticket-alt mr-2 text-purple-600"></i>Билеты
                                        </a>
                                        <a href="{{ route('admin.bookings.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                            <i class="fas fa-hourglass-half mr-2 text-yellow-600"></i>Брони
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2 hover:text-blue-200">
                                <i class="fas fa-user"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <span class="text-xs px-2 py-1 bg-blue-500 rounded">
                                    {{ auth()->user()->role === 'admin' ? 'Админ' : 'Пользователь' }}
                                </span>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 hover:bg-gray-100">Профиль</a>
                                <a href="{{ route('profile.tickets') }}" class="block px-4 py-2 hover:bg-gray-100">Мои билеты</a>
                                <a href="{{ route('profile.bookings') }}" class="block px-4 py-2 hover:bg-gray-100">Мои брони</a>
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100">Выйти</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-blue-200 transition">Войти</a>
                        <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded transition">Регистрация</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="container mx-auto px-4 py-8">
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
        
        @yield('content')
    </main>

    <!-- Футер -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <p class="text-lg font-bold mb-2">Кинотеатр</p>
                <p class="text-gray-400">Работаем ежедневно с 08:00 до 23:00</p>
                <p class="text-gray-400 mt-1">Длительность каждого сеанса: 3 часа</p>
                <p class="text-gray-400 mt-1">80 мест в зале (4 секции по 20 мест)</p>
                <p class="text-gray-400 mt-2">© {{ date('Y') }} Кинотеатр. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script>
        // Скрипт для выпадающего меню
        document.addEventListener('DOMContentLoaded', function() {
            const dropdowns = document.querySelectorAll('.relative.group');
            
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', function() {
                    const menu = this.querySelector('.absolute');
                    menu.classList.remove('invisible', 'opacity-0');
                    menu.classList.add('visible', 'opacity-100');
                });
                
                dropdown.addEventListener('mouseleave', function() {
                    const menu = this.querySelector('.absolute');
                    menu.classList.remove('visible', 'opacity-100');
                    menu.classList.add('invisible', 'opacity-0');
                });
            });
            
            // Автоматически скрываем сообщения через 5 секунд
            setTimeout(function() {
                const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100');
                alerts.forEach(alert => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
        });
    </script>
    
    @yield('scripts')
</body>
</html>