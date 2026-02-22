@extends('layouts.app')

@section('title', 'Проверка билета')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Проверка билета</h1>
            
            <form method="POST" action="{{ route('tickets.check') }}" class="mb-8">
                @csrf
                <div class="mb-6">
                    <label for="ticket_number" class="block text-sm font-medium text-gray-700 mb-2">
                        Номер билета
                    </label>
                    <input type="text" 
                           id="ticket_number" 
                           name="ticket_number" 
                           value="{{ $ticketNumber ?? '' }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                           placeholder="Введите номер билета (например, TICKET-ABC123)"
                           required>
                </div>
                
                <button type="submit" 
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition">
                    Проверить билет
                </button>
            </form>
            
            @if(isset($result))
                <div class="border rounded-lg p-6 {{ $result['valid'] ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            @if($result['valid'])
                                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
                            @else
                                <i class="fas fa-times-circle text-red-500 text-3xl"></i>
                            @endif
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold {{ $result['valid'] ? 'text-green-800' : 'text-red-800' }}">
                                {{ $result['message'] }}
                            </h3>
                            
                            @if(isset($result['ticket']))
                                <div class="mt-4 space-y-2">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-600">Номер билета</p>
                                            <p class="font-medium">{{ $result['ticket']->ticket_number }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Статус</p>
                                            <p class="font-medium {{ $result['valid'] ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $result['valid'] ? 'АКТУАЛЕН' : 'НЕАКТУАЛЕН' }}
                                            </p>
                                        </div>
                                    </div>
                                    
                                    @if($result['valid'])
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-sm text-gray-600">Фильм</p>
                                                <p class="font-medium">{{ $result['ticket']->session->film->title }}</p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">Время сеанса</p>
                                                <p class="font-medium">{{ $result['ticket']->session->start_time->format('d.m.Y H:i') }}</p>
                                            </div>
                                        </div>
                                        
                                        <div>
                                            <p class="text-sm text-gray-600">Место</p>
                                            <p class="font-medium">
                                                Секция {{ $result['ticket']->seat->section }}, 
                                                Ряд {{ $result['ticket']->seat->row }}, 
                                                Место {{ $result['ticket']->seat->number }}
                                            </p>
                                        </div>
                                        
                                        <div>
                                            <p class="text-sm text-gray-600">Действителен до</p>
                                            <p class="font-medium">{{ $result['ticket']->valid_until->format('d.m.Y H:i') }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Как найти номер билета?</h3>
                <ul class="space-y-3 text-gray-600">
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Номер указан в электронном билете (PDF)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Номер отправлен на email после покупки</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                        <span>Номер отображается в личном кабинете в истории заказов</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection