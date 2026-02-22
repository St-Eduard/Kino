<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'session_id',
        'seat_id',
        'price',
        'status',
        'payment_status',
        'valid_until',
        'pdf_path',
    ];

    protected $casts = [
        'valid_until' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }

    public function seat()
    {
        return $this->belongsTo(Seat::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
            $this->payment_status === 'paid' &&
            $this->valid_until > now() &&
            $this->session->start_time > now(); // Добавляем проверку, что сеанс еще не начался
    }

    public static function generateTicketNumber(): string
    {
        return 'TICKET-' . strtoupper(uniqid());
    }

    public static function checkTicket($ticketNumber)
    {
        $ticket = self::with(['session.film', 'seat'])
            ->where('ticket_number', $ticketNumber)
            ->first();
        
        if (!$ticket) {
            return [
                'valid' => false,
                'message' => 'Билет не найден'
            ];
        }

        // Проверяем рабочее время кинотеатра
        $sessionHour = (int)$ticket->session->start_time->format('H');
        if ($sessionHour < 8) {
            return [
                'valid' => false,
                'ticket' => $ticket,
                'message' => 'Кинотеатр работает с 08:00. Сеанс этого билета начинается слишком рано.'
            ];
        }

        $isActive = $ticket->isActive();
        
        // Детальное сообщение о причине неактивности
        $message = 'Билет актуален';
        if (!$isActive) {
            if ($ticket->payment_status !== 'paid') {
                $message = 'Билет не оплачен';
            } elseif ($ticket->status !== 'active') {
                $message = 'Билет отменен или деактивирован';
            } elseif ($ticket->valid_until <= now()) {
                $message = 'Срок действия билета истек';
            } elseif ($ticket->session->start_time <= now()) {
                $message = 'Сеанс уже начался или завершился';
            } else {
                $message = 'Билет неактуален';
            }
        }

        return [
            'valid' => $isActive,
            'ticket' => $ticket,
            'message' => $message
        ];
    }
}