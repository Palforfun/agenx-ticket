<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicTicketController extends Controller
{
    public function create()
    {
        return view('public.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'gender' => 'nullable|in:L,P',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'identity_number' => 'nullable|string|max:50',
        ]);

        do {
            $ticketCode = 'AGX-' . strtoupper(Str::random(8));
        } while (Ticket::where('ticket_code', $ticketCode)->exists());

        $ticket = Ticket::create([
            'ticket_code' => $ticketCode,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'birth_date' => $request->birth_date,
            'address' => $request->address,
            'identity_number' => $request->identity_number,
            'concert_name' => 'Konser Agen X 2026',
            'ticket_type' => 'Regular',
            'price' => 150000,
            'status' => 'booked',
        ]);

        return redirect()->route('public.ticket', $ticket->ticket_code)
            ->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function show($ticket_code)
    {
        $ticket = Ticket::where('ticket_code', $ticket_code)->firstOrFail();
        return view('public.ticket', compact('ticket'));
    }
}