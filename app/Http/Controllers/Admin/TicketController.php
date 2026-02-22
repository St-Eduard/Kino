<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    protected function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Доступ запрещен. Только для администраторов.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $tickets = Ticket::with(['user', 'session.film', 'seat'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        // Передаем статистику в шаблон
        $stats = [
            'total' => Ticket::count(),
            'active' => Ticket::where('status', 'active')->count(),
            'inactive' => Ticket::where('status', 'inactive')->count(),
        ];
            
        return view('admin.tickets.index', compact('tickets', 'stats'));
    }

    public function show($id)
    {
        $this->checkAdmin();
        $ticket = Ticket::with(['user', 'session.film', 'seat', 'booking'])
            ->findOrFail($id);
            
        return view('admin.tickets.show', compact('ticket'));
    }

    public function bookings()
    {
        $this->checkAdmin();
        $bookings = Booking::with(['user', 'ticket.session.film', 'ticket.seat'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        // Передаем статистику в шаблон
        $stats = [
            'total' => Booking::count(),
            'active' => Booking::where('expires_at', '>', now())->count(),
            'expired' => Booking::where('expires_at', '<', now())->count(),
        ];
            
        return view('admin.bookings.index', compact('bookings', 'stats'));
    }
}