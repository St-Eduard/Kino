@extends('layouts.app')

@section('title', 'Мои билеты')

@section('content')
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Мои билеты</h1>
        
        @if($tickets->isEmpty())
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <i class="fas fa-ticket-alt text-gray-300 text-6xl mb-4"></i>
                <h2 class="text-xl font-semibold text-gray-700 mb-2">У вас пока нет билетов</h2>
                <p class="text-gray-600 mb-6">Купите билеты на интересующие вас сеансы</p>
                <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded font-medium transition inline-block">
                    Посмотреть сеансы
                </a>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Билет</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Фильм</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Сеанс</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Место</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Действия</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($tickets as $ticket)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $ticket->ticket_number }}</div>
                                        <div class="text-sm text-gray-500">{{ $ticket->created_at->format('d.m.Y H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $ticket->session->film->title }}</div>
                                        <div class="text-sm text-gray-500">{{ $ticket->session->film->genre }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $ticket->session->start_time->format('d.m.Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $ticket->session->start_time->format('H:i') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            Секция {{ $ticket->seat->section }}, Ряд {{ $ticket->seat->row }}, Место {{ $ticket->seat->number }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $isActive = $ticket->isActive();
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $isActive ? 'Актуален' : 'Неактуален' }}
                                        </span>
                                        <div class="text-xs text-gray-500 mt-1">
                                            {{ $ticket->payment_status === 'paid' ? 'Оплачен' : 'Не оплачен' }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if($ticket->pdf_path)
                                            <a href="{{ route('tickets.download-pdf', $ticket->id) }}" 
                                               class="text-blue-600 hover:text-blue-900 mr-4"
                                               target="_blank">
                                                <i class="fas fa-download mr-1"></i> PDF
                                            </a>
                                        @else
                                            <span class="text-gray-400" title="PDF генерируется">
                                                <i class="fas fa-spinner fa-spin mr-1"></i> Генерация
                                            </span>
                                        @endif
                                        
                                        @if($ticket->isActive())
                                            <span class="text-green-600 ml-4">
                                                <i class="fas fa-check mr-1"></i> Действителен до {{ $ticket->valid_until->format('H:i') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Пагинация -->
                @if($tickets->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $tickets->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
@endsection