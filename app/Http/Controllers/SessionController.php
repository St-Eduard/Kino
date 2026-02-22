<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\Seat;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function show($id)
    {
        $session = Session::with('film')->findOrFail($id);
        
        // Проверяем, не прошел ли уже сеанс
        if ($session->start_time < now()) {
            return redirect()->back()->with('error', 'Этот сеанс уже прошел.');
        }
        
        $seats = Seat::getCachedSeats($session->id);
        
        return view('sessions.show', compact('session', 'seats'));
    }

    public function selectSeat(Request $request, $sessionId, $seatId)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Для бронирования места необходимо авторизоваться.');
        }

        // Проверяем рабочее время кинотеатра (08:00-23:00)
        $currentHour = now()->format('H');
        if ($currentHour < 8 || $currentHour >= 23) {
            return redirect()->route('home')->with('error', 'Кинотеатр работает с 08:00 до 23:00. Приходите в рабочее время.');
        }

        $seat = Seat::findOrFail($seatId);
        
        // Проверяем, не прошел ли уже сеанс
        $session = Session::findOrFail($sessionId);
        if ($session->start_time < now()) {
            return redirect()->back()->with('error', 'Этот сеанс уже прошел.');
        }
        
        // Проверяем рабочее время кинотеатра
        $sessionHour = (int)$session->start_time->format('H');
        if ($sessionHour < 8) {
            return redirect()->back()->with('error', 'Кинотеатр работает с 08:00. Этот сеанс начинается слишком рано.');
        }
        
        $action = $request->input('action', 'book');
        
        // Используем транзакцию для предотвращения гонок
        try {
            DB::beginTransaction();
            
            // Блокируем место для обновления
            $seat = Seat::where('id', $seatId)
                ->where('status', 'available')
                ->lockForUpdate()
                ->first();
                
            if (!$seat) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Это место уже занято.');
            }

            // Проверяем лимит билетов пользователя на сегодня
            $userTicketsToday = Auth::user()->tickets()
                ->whereDate('created_at', today())
                ->where('payment_status', '!=', 'cancelled')
                ->count();
                
            if ($userTicketsToday >= 5) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Вы не можете приобрести более 5 билетов в день.');
            }

            if ($action === 'book') {
                $result = $this->bookSeat($seat);
            } else {
                $result = $this->buySeat($seat);
            }
            
            DB::commit();
            return $result;
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Ошибка при выборе места: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Произошла ошибка при обработке запроса. Попробуйте еще раз.');
        }
    }

    private function bookSeat($seat)
    {
        $expiresAt = now()->addMinutes(15);
        
        // Создаем временный билет для брони
        $ticket = Auth::user()->tickets()->create([
            'ticket_number' => Ticket::generateTicketNumber(),
            'session_id' => $seat->session_id,
            'seat_id' => $seat->id,
            'price' => $seat->session->price,
            'status' => 'active',
            'payment_status' => 'pending',
            'valid_until' => $expiresAt,
        ]);

        // Обновляем статус места
        $seat->update(['status' => 'booked']);
        
        // Создаем бронь
        $ticket->booking()->create([
            'user_id' => Auth::id(),
            'expires_at' => $expiresAt,
        ]);

        // Очищаем кеш мест
        Seat::clearSeatsCache($seat->session_id);

        return redirect()->route('profile.bookings')
            ->with('success', 'Место успешно забронировано на 15 минут. Оплатите билет до истечения времени.');
    }

    private function buySeat($seat)
    {
        // Создаем билет
        $ticket = Auth::user()->tickets()->create([
            'ticket_number' => Ticket::generateTicketNumber(),
            'session_id' => $seat->session_id,
            'seat_id' => $seat->id,
            'price' => $seat->session->price,
            'status' => 'active',
            'payment_status' => 'paid',
            'valid_until' => $seat->session->end_time,
        ]);

        // Обновляем статус места
        $seat->update(['status' => 'sold']);

        // Очищаем кеш мест
        Seat::clearSeatsCache($seat->session_id);

        // Ставим задачу на генерацию PDF
        \App\Jobs\GenerateTicketPdf::dispatch($ticket);

        return redirect()->route('profile.tickets')
            ->with('success', 'Билет успешно приобретен. PDF билета будет доступен в истории заказов.');
    }
}