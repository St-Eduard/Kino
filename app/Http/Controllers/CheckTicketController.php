<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class CheckTicketController extends Controller
{
    public function check(Request $request)
    {
        $ticketNumber = $request->input('ticket_number');
        
        if (!$ticketNumber) {
            return view('tickets.check');
        }
        
        $result = Ticket::checkTicket($ticketNumber);
        
        return view('tickets.check', [
            'ticketNumber' => $ticketNumber,
            'result' => $result
        ]);
    }
}