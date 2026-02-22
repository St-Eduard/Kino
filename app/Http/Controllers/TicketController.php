<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function downloadPdf($id)
    {
        $ticket = Ticket::where('user_id', Auth::id())->findOrFail($id);
        
        if (!$ticket->pdf_path || !file_exists(storage_path('app/public/' . $ticket->pdf_path))) {
            // Если PDF еще не сгенерирован, генерируем прямо сейчас
            $this->generatePdf($ticket);
            $ticket->refresh();
        }
        
        if (!$ticket->pdf_path || !file_exists(storage_path('app/public/' . $ticket->pdf_path))) {
            return redirect()->route('profile.tickets')
                ->with('error', 'Не удалось сгенерировать билет. Попробуйте позже.');
        }
        
        return response()->download(storage_path('app/public/' . $ticket->pdf_path));
    }
    
    private function generatePdf(Ticket $ticket)
    {
        try {
            // Загружаем данные
            $ticket->load(['user', 'session.film', 'seat']);
            
            // Конфигурируем DomPDF для поддержки кириллицы
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'fontDir' => storage_path('fonts/'),
                'fontCache' => storage_path('fonts/'),
                'tempDir' => storage_path('tmp/'),
                'chroot' => realpath(base_path()),
                'logOutputFile' => storage_path('logs/dompdf.html'),
                'enableFontSubsetting' => true,
            ]);
            
            // Загружаем представление
            $pdf = $pdf->loadView('tickets.pdf', compact('ticket'));
            
            // Сохраняем PDF
            $filename = 'tickets/ticket_' . $ticket->ticket_number . '_' . time() . '.pdf';
            $pdfPath = storage_path('app/public/' . $filename);
            
            // Создаем директорию если не существует
            if (!file_exists(dirname($pdfPath))) {
                mkdir(dirname($pdfPath), 0755, true);
            }
            
            $pdf->save($pdfPath);
            
            // Обновляем путь к PDF в билете
            $ticket->update(['pdf_path' => $filename]);
            
            return true;
            
        } catch (\Exception $e) {
            \Log::error('Ошибка генерации PDF: ' . $e->getMessage());
            
            // Пробуем альтернативный способ
            return $this->generateSimplePdf($ticket);
        }
    }
    
    private function generateSimplePdf(Ticket $ticket)
    {
        try {
            // Самый простой HTML с явным указанием кодировки и шрифта
            $html = '<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        @font-face {
            font-family: "DejaVu Sans";
            font-style: normal;
            font-weight: normal;
            src: url("' . base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf') . '") format("truetype");
        }
        * {
            font-family: "DejaVu Sans", sans-serif;
        }
        body {
            font-family: "DejaVu Sans", sans-serif;
        }
    </style>
</head>
<body>
    <h1>КИНОТЕАТР</h1>
    <h2>Билет №' . $ticket->ticket_number . '</h2>
    <p><strong>Фильм:</strong> ' . htmlspecialchars($ticket->session->film->title, ENT_QUOTES, 'UTF-8') . '</p>
    <p><strong>Дата:</strong> ' . $ticket->session->start_time->format('d.m.Y H:i') . '</p>
    <p><strong>Место:</strong> Секция ' . $ticket->seat->section . ', Ряд ' . $ticket->seat->row . ', Место ' . $ticket->seat->number . '</p>
    <p><strong>Цена:</strong> ' . number_format($ticket->price, 0) . ' руб.</p>
</body>
</html>';
            
            $dompdf = new \Dompdf\Dompdf([
                'defaultFont' => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'fontDir' => storage_path('fonts/'),
                'fontCache' => storage_path('fonts/'),
                'tempDir' => storage_path('tmp/'),
                'chroot' => realpath(base_path()),
                'logOutputFile' => storage_path('logs/dompdf.html'),
                'enableFontSubsetting' => true,
            ]);
            
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            
            $filename = 'tickets/ticket_' . $ticket->ticket_number . '_simple.pdf';
            $pdfPath = storage_path('app/public/' . $filename);
            
            if (!file_exists(dirname($pdfPath))) {
                mkdir(dirname($pdfPath), 0755, true);
            }
            
            file_put_contents($pdfPath, $dompdf->output());
            $ticket->update(['pdf_path' => $filename]);
            
            return true;
            
        } catch (\Exception $e) {
            \Log::error('Ошибка генерации простого PDF: ' . $e->getMessage());
            return false;
        }
    }
}