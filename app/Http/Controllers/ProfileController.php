<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }
    
    public function tickets()
    {
        $tickets = Auth::user()->tickets()
            ->with(['session.film', 'seat'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('profile.tickets', compact('tickets'));
    }
    
    public function bookings()
    {
        $bookings = Auth::user()->bookings()
            ->with(['ticket.session.film', 'ticket.seat'])
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('profile.bookings', compact('bookings'));
    }
}