@extends('layouts.app')

@section('title', 'Доступ запрещен')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-red-500 text-6xl mb-6">
            <i class="fas fa-ban"></i>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Доступ запрещен</h1>
        <p class="text-gray-600 mb-6">
            У вас недостаточно прав для доступа к этой странице.
            @if(Auth::check() && Auth::user()->role !== 'admin')
                Только администраторы могут получить доступ к этой странице.
            @endif
        </p>
        <div class="space-x-4">
            <a href="{{ route('home') }}" 
               class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded font-medium transition inline-block">
                На главную
            </a>
            @if(Auth::check())
                <a href="{{ route('profile.index') }}" 
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded font-medium transition inline-block">
                    В личный кабинет
                </a>
            @else
                <a href="{{ route('login') }}" 
                   class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-3 rounded font-medium transition inline-block">
                    Войти
                </a>
            @endif
        </div>
    </div>
</div>
@endsection