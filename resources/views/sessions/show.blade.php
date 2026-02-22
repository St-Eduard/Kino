@extends('layouts.app')

@section('title', 'Выбор места - ' . $session->film->title)

@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Хлебные крошки -->
        <nav class="mb-6">
            <ol class="flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-800">Главная</a></li>
                <li><i class="fas fa-chevron-right text-gray-400"></i></li>
                <li><a href="{{ route('films.show', $session->film_id) }}" class="text-blue-600 hover:text-blue-800">{{ $session->film->title }}</a></li>
                <li><i class="fas fa-chevron-right text-gray-400"></i></li>
                <li class="text-gray-500">Выбор места</li>
            </ol>
        </nav>

        <!-- Информация о сеансе -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $session->film->title }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span>{{ $session->start_time->format('d.m.Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2"></i>
                            <span>{{ $session->start_time->format('H:i') }} - {{ $session->end_time->format('H:i') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-ticket-alt mr-2"></i>
                            <span class="font-bold text-blue-600">{{ number_format($session->price, 0) }} ₽</span>
                        </div>
                    </div>
                </div>
                
                @if(auth()->check())
                    <div class="mt-4 md:mt-0">
                        <div class="text-sm text-gray-600 mb-2">Ваш лимит на сегодня:</div>
                        @php
                            $userTicketsToday = auth()->user()->tickets()->whereDate('created_at', today())->count();
                            $remainingSeats = 5 - $userTicketsToday;
                        @endphp
                        <div class="flex items-center">
                            <div class="w-48 bg-gray-200 rounded-full h-2.5 mr-3">
                                <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($userTicketsToday / 5) * 100 }}%"></div>
                            </div>
                            <span class="text-sm font-medium">{{ $userTicketsToday }} из 5</span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="limit-display">
                            Вы можете выбрать до {{ $remainingSeats }} мест
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Карта зала -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6 text-center">Выберите места в зале</h2>
            
            <!-- Легенда -->
            <div class="flex justify-center space-x-6 mb-8">
                <div class="flex items-center">
                    <div class="w-6 h-6 bg-green-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-600">Свободно</span>
                </div>
                <div class="flex items-center">
                    <div class="w-6 h-6 bg-red-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-600">Занято</span>
                </div>
                <div class="flex items-center">
                    <div class="w-6 h-6 bg-yellow-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-600">Забронировано</span>
                </div>
                <div class="flex items-center">
                    <div class="w-6 h-6 border-2 border-blue-500 rounded mr-2"></div>
                    <span class="text-sm text-gray-600">Выбрано</span>
                </div>
            </div>

            <!-- Экран -->
            <div class="mb-8">
                <div class="bg-gray-800 text-white text-center py-4 rounded-lg mx-auto max-w-2xl">
                    <i class="fas fa-film mr-2"></i>
                    ЭКРАН
                </div>
            </div>

            <!-- Секции зала -->
            <div class="space-y-8">
                @foreach($seats as $sectionNumber => $rows)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4 text-center">Секция {{ $sectionNumber }}</h3>
                        
                        @foreach($rows as $rowNumber => $rowSeats)
                            <div class="flex justify-center items-center mb-6">
                                <div class="mr-4 text-sm text-gray-500 font-medium">Ряд {{ $rowNumber }}</div>
                                <div class="flex flex-wrap justify-center gap-2 max-w-2xl">
                                    @foreach($rowSeats as $seat)
                                        @php
                                            $isAvailable = $seat->status === 'available';
                                            $isBooked = $seat->status === 'booked';
                                            $isSold = $seat->status === 'sold';
                                        @endphp
                                        
                                        <form action="{{ route('sessions.select-seat', ['sessionId' => $session->id, 'seatId' => $seat->id]) }}" 
                                              method="POST" 
                                              class="seat-form"
                                              data-seat-id="{{ $seat->id }}">
                                            @csrf
                                            
                                            <button type="button"
                                                    class="seat w-12 h-12 flex items-center justify-center rounded transition-all duration-200
                                                           {{ $isAvailable ? 'bg-green-500 hover:bg-green-600 cursor-pointer' : '' }}
                                                           {{ $isBooked ? 'bg-yellow-500 cursor-not-allowed' : '' }}
                                                           {{ $isSold ? 'bg-red-500 cursor-not-allowed' : '' }}
                                                           text-white font-medium"
                                                    {{ !$isAvailable ? 'disabled' : '' }}
                                                    data-seat-number="{{ $seat->number }}"
                                                    onclick="selectSeat({{ $seat->id }}, {{ $seat->number }})">
                                                {{ $seat->number }}
                                            </button>
                                            
                                            <!-- Скрытые поля для выбора действия -->
                                            <input type="hidden" name="action" id="action-{{ $seat->id }}" value="buy">
                                        </form>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <!-- Выбранные места и действия -->
            <div id="selected-seats" class="mt-8 p-6 bg-gray-50 rounded-lg hidden">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Выбранные места</h3>
                <div id="selected-seats-list" class="mb-4"></div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="mb-4 sm:mb-0">
                        <div class="text-sm text-gray-600">Общая стоимость:</div>
                        <div id="total-price" class="text-2xl font-bold text-blue-600">0 ₽</div>
                    </div>
                    <div class="space-x-4">
                        <button type="button" 
                                onclick="confirmBooking()"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded font-medium transition">
                            <i class="fas fa-clock mr-2"></i>Забронировать (15 мин)
                        </button>
                        <button type="button" 
                                onclick="confirmPurchase()"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded font-medium transition">
                            <i class="fas fa-shopping-cart mr-2"></i>Купить сейчас
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Информация о покупке -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Как купить билет?</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-chair text-blue-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-700 mb-2">1. Выберите место</h4>
                    <p class="text-sm text-gray-600">Нажмите на свободное место (зеленый квадрат)</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shopping-cart text-blue-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-700 mb-2">2. Подтвердите выбор</h4>
                    <p class="text-sm text-gray-600">Выберите бронирование или покупку</p>
                </div>
                <div class="text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-ticket-alt text-blue-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-700 mb-2">3. Получите билет</h4>
                    <p class="text-sm text-gray-600">Билет будет доступен в личном кабинете</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    let selectedSeats = [];
    const seatPrice = {{ $session->price }};
    const maxSeats = 5;
    const userTicketsToday = {{ auth()->check() ? auth()->user()->tickets()->whereDate('created_at', today())->count() : 0 }};
    const remainingSeats = maxSeats - userTicketsToday;

    function selectSeat(seatId, seatNumber) {
        const seatIndex = selectedSeats.findIndex(seat => seat.id === seatId);
        const seatElement = document.querySelector(`[data-seat-id="${seatId}"] .seat`);
        
        if (seatIndex === -1) {
            // Проверяем лимит
            if (selectedSeats.length >= remainingSeats) {
                alert(`Вы не можете выбрать более ${remainingSeats} мест. Ваш лимит на сегодня: ${maxSeats} мест. Уже использовано: ${userTicketsToday} мест.`);
                return;
            }
            
            // Добавляем место
            selectedSeats.push({ id: seatId, number: seatNumber });
            seatElement.classList.remove('bg-green-500', 'hover:bg-green-600');
            seatElement.classList.add('border-2', 'border-blue-500', 'bg-blue-100');
            
            // Показываем панель выбранных мест
            document.getElementById('selected-seats').classList.remove('hidden');
        } else {
            // Удаляем место
            selectedSeats.splice(seatIndex, 1);
            seatElement.classList.remove('border-2', 'border-blue-500', 'bg-blue-100');
            seatElement.classList.add('bg-green-500', 'hover:bg-green-600');
            
            // Скрываем панель, если мест нет
            if (selectedSeats.length === 0) {
                document.getElementById('selected-seats').classList.add('hidden');
            }
        }
        
        updateSelectedSeatsList();
        updateTotalPrice();
    }

    function updateSelectedSeatsList() {
        const listElement = document.getElementById('selected-seats-list');
        
        if (selectedSeats.length === 0) {
            listElement.innerHTML = '<p class="text-gray-500">Выберите места, нажав на них</p>';
            return;
        }
        
        listElement.innerHTML = `
            <div class="flex flex-wrap gap-2">
                ${selectedSeats.map(seat => `
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                        Место ${seat.number}
                    </span>
                `).join('')}
            </div>
            <p class="text-sm text-gray-600 mt-2">
                Выбрано мест: ${selectedSeats.length} из ${remainingSeats} доступных
            </p>
        `;
    }

    function updateTotalPrice() {
        const total = selectedSeats.length * seatPrice;
        document.getElementById('total-price').textContent = total.toLocaleString('ru-RU') + ' ₽';
    }

    function confirmBooking() {
        if (selectedSeats.length === 0) {
            alert('Пожалуйста, выберите хотя бы одно место');
            return;
        }
        
        if (confirm(`Забронировать ${selectedSeats.length} место(а) на 15 минут?\nСтоимость: ${selectedSeats.length * seatPrice} ₽`)) {
            // Отправляем форму для первого выбранного места
            const form = document.querySelector(`form[data-seat-id="${selectedSeats[0].id}"]`);
            document.getElementById(`action-${selectedSeats[0].id}`).value = 'book';
            
            // Удаляем обработчик beforeunload
            window.removeEventListener('beforeunload', beforeUnloadHandler);
            
            // Отправляем форму
            form.submit();
        }
    }

    function confirmPurchase() {
        if (selectedSeats.length === 0) {
            alert('Пожалуйста, выберите хотя бы одно место');
            return;
        }
        
        if (confirm(`Купить ${selectedSeats.length} билет(а) за ${selectedSeats.length * seatPrice} ₽?`)) {
            // Отправляем форму для первого выбранного места
            const form = document.querySelector(`form[data-seat-id="${selectedSeats[0].id}"]`);
            document.getElementById(`action-${selectedSeats[0].id}`).value = 'buy';
            
            // Удаляем обработчик beforeunload
            window.removeEventListener('beforeunload', beforeUnloadHandler);
            
            // Отправляем форму
            form.submit();
        }
    }

    // Обработчик beforeunload
    const beforeUnloadHandler = function(e) {
        if (selectedSeats.length > 0) {
            e.preventDefault();
            e.returnValue = 'Вы выбрали места. Если вы уйдете, выбор будет сброшен.';
        }
    };

    // Добавляем обработчик при выборе мест
    window.addEventListener('beforeunload', beforeUnloadHandler);

    // Удаляем обработчик при отправке формы
    document.addEventListener('submit', function() {
        window.removeEventListener('beforeunload', beforeUnloadHandler);
    });
</script>
@endsection