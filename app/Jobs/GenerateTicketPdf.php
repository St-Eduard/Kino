<?php

namespace App\Jobs;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateTicketPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function handle()
    {
        $ticket = $this->ticket->load(['user', 'session.film', 'seat']);
        
        try {
            // Используем фасад для генерации PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('tickets.pdf', compact('ticket'));
            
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
            
        } catch (\Exception $e) {
            \Log::error('Ошибка генерации PDF в Job: ' . $e->getMessage());
            
            // Пробуем простой вариант
            $this->generateSimplePdf($ticket);
        }
    }

    private function generateSimplePdf(Ticket $ticket)
    {
        try {
            $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>';
            $html .= '<h1>КИНОТЕАТР</h1>';
            $html .= '<h2>Билет №' . $ticket->ticket_number . '</h2>';
            $html .= '<p><strong>Фильм:</strong> ' . $ticket->session->film->title . '</p>';
            $html .= '<p><strong>Дата:</strong> ' . $ticket->session->start_time->format('d.m.Y H:i') . '</p>';
            $html .= '<p><strong>Место:</strong> Секция ' . $ticket->seat->section . ', Ряд ' . $ticket->seat->row . ', Место ' . $ticket->seat->number . '</p>';
            $html .= '<p><strong>Цена:</strong> ' . number_format($ticket->price, 0) . ' руб.</p>';
            $html .= '<p><strong>Сгенерировано:</strong> ' . now()->format('d.m.Y H:i:s') . '</p>';
            $html .= '</body></html>';
            
            $dompdf = new \Dompdf\Dompdf();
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
            
        } catch (\Exception $e) {
            \Log::error('Ошибка генерации простого PDF в Job: ' . $e->getMessage());
        }
    }
}