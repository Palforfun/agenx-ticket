<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class ReportController extends Controller
{
    public function index()
    {
        $checkedIn = Ticket::where('status', 'checked_in')->latest()->get();
        $notCheckedIn = Ticket::where('status', 'booked')->latest()->get();

        return view('reports.index', compact('checkedIn', 'notCheckedIn'));
    }
}