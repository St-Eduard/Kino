<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Билет №{{ $ticket->ticket_number }}</title>
    <style>
        /* Добавьте объявление шрифта */
        @font-face {
            font-family: 'Arial';
            font-style: normal;
            font-weight: normal;
            src: url('{{ storage_path('fonts/arialmt.ttf') }}') format('truetype');
        }
        
        body { 
            font-family: Arial, sans-serif; 
            font-size: 14px; 
        }
        
        /* Остальные стили остаются без изменений */
        .ticket { border: 2px solid black; padding: 20px; max-width: 600px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .cinema { font-size: 24px; font-weight: bold; color: #1a237e; }
        .title { font-size: 20px; font-weight: bold; margin: 10px 0; }
        .number { font-size: 16px; color: #666; }
        .section { margin: 15px 0; padding: 10px; background: #f5f5f5; }
        .section-title { font-weight: bold; color: #1a237e; margin-bottom: 10px; }
        .info-row { margin: 8px 0; }
        .label { font-weight: bold; display: inline-block; width: 150px; }
        .qr { text-align: center; margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="ticket">
        <!-- Заголовок -->
        <div class="header">
            <div class="cinema">КИНОТЕАТР</div>
            <div class="title">ЭЛЕКТРОННЫЙ БИЛЕТ</div>
            <div class="number">№ {{ $ticket->ticket_number }}</div>
        </div>
        
        <!-- Фильм -->
        <div class="section">
            <div class="section-title">ФИЛЬМ</div>
            <div class="info-row"><span class="label">Название:</span> {{ $ticket->session->film->title }}</div>
            <div class="info-row"><span class="label">Жанр:</span> {{ $ticket->session->film->genre }}</div>
            <div class="info-row"><span class="label">Длительность:</span> {{ $ticket->session->film->duration }} мин</div>
        </div>
        
        <!-- Сеанс -->
        <div class="section">
            <div class="section-title">СЕАНС</div>
            <div class="info-row"><span class="label">Дата:</span> {{ $ticket->session->start_time->format('d.m.Y') }}</div>
            <div class="info-row"><span class="label">Начало:</span> {{ $ticket->session->start_time->format('H:i') }}</div>
            <div class="info-row"><span class="label">Конец:</span> {{ $ticket->session->end_time->format('H:i') }}</div>
            <div class="info-row"><span class="label">Зал:</span> Зал 1</div>
        </div>
        
        <!-- Место -->
        <div class="section">
            <div class="section-title">МЕСТО</div>
            <div class="info-row"><span class="label">Секция:</span> {{ $ticket->seat->section }}</div>
            <div class="info-row"><span class="label">Ряд:</span> {{ $ticket->seat->row }}</div>
            <div class="info-row"><span class="label">Место:</span> {{ $ticket->seat->number }}</div>
        </div>
        
        <!-- Покупатель -->
        <div class="section">
            <div class="section-title">ПОКУПАТЕЛЬ</div>
            <div class="info-row"><span class="label">Имя:</span> {{ $ticket->user->name }}</div>
            <div class="info-row"><span class="label">Цена:</span> {{ number_format($ticket->price, 0) }} руб.</div>
            <div class="info-row"><span class="label">Статус:</span> {{ $ticket->isActive() ? 'АКТИВЕН' : 'НЕАКТИВЕН' }}</div>
        </div>
        
        <!-- QR код -->
        <div class="qr">
            <div style="margin-bottom: 10px; font-weight: bold;">QR КОД ДЛЯ ПРОВЕРКИ</div>
            <div style="border: 1px solid black; width: 100px; height: 100px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
                <div style="text-align: center;">
                    <div style="font-size: 20px; font-weight: bold;">QR</div>
                    <div style="font-size: 10px;">{{ $ticket->ticket_number }}</div>
                </div>
            </div>
        </div>
        
        <!-- Футер -->
        <div class="footer">
            <div style="margin-bottom: 10px; font-weight: bold;">ПРИЯТНОГО ПРОСМОТРА!</div>
            <div>Билет сгенерирован: {{ now()->format('d.m.Y H:i:s') }}</div>
        </div>
    </div>
</body>
</html>