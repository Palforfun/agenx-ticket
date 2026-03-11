<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    public function index()
    {
        return view('checkin.index');
    }

    public function process(Request $request)
    {
        $request->validate([
            'ticket_code' => 'required|string'
        ]);

        $ticket = Ticket::where('ticket_code', $request->ticket_code)->first();

        if (!$ticket) {
            return back()->with('error', 'Nomor tiket tidak valid.');
        }

        if ($ticket->status === 'checked_in') {
            return back()->with('error', 'Tiket ini sudah pernah digunakan untuk check-in.');
        }

        $ticket->update([
            'status' => 'checked_in',
            'checked_in_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Check-in berhasil.')->with('ticket', $ticket);
    }
}