<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class CleanExpiredBookings extends Command
{
    protected $signature = 'bookings:clean-expired';
    protected $description = 'Очистка устаревших бронирований';

    public function handle()
    {
        $expiredBookings = Booking::where('expires_at', '<', now())->get();
        
        foreach ($expiredBookings as $booking) {
            if ($booking->ticket && $booking->ticket->seat) {
                // Освобождаем место
                $booking->ticket->seat->update(['status' => 'available']);
                
                // Обновляем статус билета
                $booking->ticket->update([
                    'status' => 'inactive',
                    'payment_status' => 'cancelled'
                ]);
                
                // Очищаем кеш мест
                \App\Models\Seat::clearSeatsCache($booking->ticket->session_id);
            }
            
            // Удаляем бронь
            $booking->delete();
        }
        
        $this->info('Очищено ' . $expiredBookings->count() . ' устаревших бронирований');
    }
}