<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function confirmPayment($bookingId)
    {

        $currentHour = now()->format('H');
        if ($currentHour < 8 || $currentHour >= 23) {
            return redirect()->route('home')->with('error', 'Кинотеатр работает с 08:00 до 23:00. Приходите в рабочее время.');
        }
        
        try {
            DB::beginTransaction();
            
            $booking = Booking::where('user_id', Auth::id())
                ->with(['ticket.seat', 'ticket.session'])
                ->findOrFail($bookingId);
            
            if ($booking->isExpired()) {
                // Отменяем бронь
                $booking->ticket->update(['payment_status' => 'cancelled', 'status' => 'inactive']);
                $booking->ticket->seat->update(['status' => 'available']);
                \App\Models\Seat::clearSeatsCache($booking->ticket->session_id);
                
                DB::commit();
                
                return redirect()->route('profile.bookings')
                    ->with('error', 'Время бронирования истекло. Место освобождено.');
            }
            
            // Проверяем рабочее время кинотеатра
            $sessionHour = (int)$booking->ticket->session->start_time->format('H');
            if ($sessionHour < 8) {
                DB::rollBack();
                return redirect()->route('profile.bookings')
                    ->with('error', 'Кинотеатр работает с 08:00. Сеанс этого билета начинается слишком рано.');
            }
            
            // Проверяем, что место еще доступно
            if ($booking->ticket->seat->status !== 'booked') {
                DB::rollBack();
                return redirect()->route('profile.bookings')
                    ->with('error', 'Это место больше не доступно для оплаты.');
            }
            
            // Подтверждаем оплату
            $booking->ticket->update([
                'payment_status' => 'paid',
                'valid_until' => $booking->ticket->session->end_time,
            ]);
            
            // Обновляем статус места
            $booking->ticket->seat->update(['status' => 'sold']);
            
            // Удаляем бронь
            $booking->delete();
            
            // Очищаем кеш мест
            \App\Models\Seat::clearSeatsCache($booking->ticket->session_id);
            
            DB::commit();
            
            // Ставим задачу на генерацию PDF
            \App\Jobs\GenerateTicketPdf::dispatch($booking->ticket);
            
            return redirect()->route('profile.tickets')
                ->with('success', 'Оплата подтверждена. Билет доступен в истории заказов.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Ошибка подтверждения оплаты: ' . $e->getMessage());
            return redirect()->route('profile.bookings')
                ->with('error', 'Произошла ошибка при подтверждении оплаты. Попробуйте еще раз.');
        }
    }
    
    public function cancelBooking($bookingId)
    {
        $currentHour = now()->format('H');
        if ($currentHour < 8 || $currentHour >= 23) {
            return redirect()->route('home')->with('error', 'Кинотеатр работает с 08:00 до 23:00. Приходите в рабочее время.');
        }
        try {
            DB::beginTransaction();
            
            $booking = Booking::where('user_id', Auth::id())
                ->with(['ticket.seat', 'ticket.session'])
                ->findOrFail($bookingId);
            
            // Проверяем, что место еще забронировано этим пользователем
            if ($booking->ticket->seat->status !== 'booked' || 
                $booking->ticket->user_id !== Auth::id()) {
                DB::rollBack();
                return redirect()->route('profile.bookings')
                    ->with('error', 'Нельзя отменить эту бронь.');
            }
            
            // Отменяем бронь
            $booking->ticket->update(['payment_status' => 'cancelled', 'status' => 'inactive']);
            $booking->ticket->seat->update(['status' => 'available']);
            
            // Очищаем кеш
            \App\Models\Seat::clearSeatsCache($booking->ticket->session_id);
            
            // Удаляем бронь
            $booking->delete();
            
            DB::commit();
            
            return redirect()->route('profile.bookings')
                ->with('success', 'Бронь успешно отменена.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Ошибка отмены брони: ' . $e->getMessage());
            return redirect()->route('profile.bookings')
                ->with('error', 'Произошла ошибка при отмене брони. Попробуйте еще раз.');
        }
    }
}