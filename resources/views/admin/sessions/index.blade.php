@extends('layouts.app')

@section('title', 'Управление сеансами')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Управление сеансами</h1>
        <a href="{{ route('admin.sessions.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded font-medium transition">
            <i class="fas fa-plus mr-2"></i>Добавить сеанс
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Фильм</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата и время</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Цена</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Свободные места</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($sessions as $session)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $session->film->title }}</div>
                        <div class="text-sm text-gray-500">{{ $session->film->duration }} мин</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $session->start_time->format('d.m.Y') }}</div>
                        <div class="text-sm text-gray-500">
                            {{ $session->start_time->format('H:i') }} - {{ $session->end_time->format('H:i') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600">
                        {{ number_format($session->price, 0) }} ₽
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $availableSeats = $session->seats()->where('status', 'available')->count();
                            $totalSeats = $session->seats()->count();
                        @endphp
                        <div class="text-sm text-gray-900">{{ $availableSeats }} из {{ $totalSeats }}</div>
                        <div class="w-32 bg-gray-200 rounded-full h-2 mt-1">
                            <div class="bg-green-600 h-2 rounded-full" 
                                 style="width: {{ ($availableSeats / $totalSeats) * 100 }}%"></div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            {{ $session->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $session->is_active ? 'Активен' : 'Неактивен' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <a href="{{ route('admin.sessions.edit', $session->id) }}" 
                           class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-edit mr-1"></i>Редактировать
                        </a>
                        <form action="{{ route('admin.sessions.destroy', $session->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Вы уверены, что хотите деактивировать этот сеанс?')">
                                <i class="fas fa-trash mr-1"></i>Удалить
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($sessions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection