@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-6 text-center">Вход в систему</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-6">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email адрес
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autocomplete="email" 
                       autofocus
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('email') border-red-500 @enderror">
                
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                    Пароль
                </label>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('password') border-red-500 @enderror">
                
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <input id="remember" 
                           name="remember" 
                           type="checkbox" 
                           {{ old('remember') ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <label for="remember" class="ml-2 text-sm text-gray-700">
                        Запомнить меня
                    </label>
                </div>
            </div>

            <button type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition mb-4">
                Войти
            </button>

            @if (Route::has('password.request'))
                <div class="text-center">
                    <a class="text-sm text-blue-600 hover:text-blue-800" href="{{ route('password.request') }}">
                        Забыли пароль?
                    </a>
                </div>
            @endif
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="text-center text-gray-600">
                Нет аккаунта? 
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    Зарегистрироваться
                </a>
            </p>
        </div>
    </div>

    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Почему нужна регистрация?</h3>
        <ul class="space-y-3 text-gray-600">
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                <span>Покупка и бронирование билетов</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                <span>История заказов</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                <span>Электронные билеты в формате PDF</span>
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                <span>Бронирование мест на 15 минут</span>
            </li>
        </ul>
    </div>
</div>
@endsection