@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="ticket-shell">
                <div class="ticket-top d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="lux-badge mb-3">Official Electronic Ticket</div>
                        <h2 class="fw-bold mb-1">{{ $ticket->concert_name }}</h2>
                        <div class="text-light opacity-75">Luxury Concert Admission Pass</div>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-light opacity-75 mb-2">Ticket Code</div>
                        <div class="ticket-code">{{ $ticket->ticket_code }}</div>
                    </div>
                </div>

                <div class="ticket-body">
                    <div class="ticket-grid mb-4">
                        <div class="ticket-item">
                            <div class="label">Nama Pemesan</div>
                            <div class="value">{{ $ticket->full_name }}</div>
                        </div>

                        <div class="ticket-item">
                            <div class="label">Email</div>
                            <div class="value">{{ $ticket->email }}</div>
                        </div>

                        <div class="ticket-item">
                            <div class="label">Nomor HP</div>
                            <div class="value">{{ $ticket->phone }}</div>
                        </div>

                        <div class="ticket-item">
                            <div class="label">Jenis Tiket</div>
                            <div class="value">{{ $ticket->ticket_type }}</div>
                        </div>

                        <div class="ticket-item">
                            <div class="label">Harga</div>
                            <div class="value">Rp {{ number_format($ticket->price, 0, ',', '.') }}</div>
                        </div>

                        <div class="ticket-item">
                            <div class="label">Status</div>
                            <div class="value">
                                @if($ticket->status == 'checked_in')
                                    <span class="badge-success-lux">Sudah Check-in</span>
                                @else
                                    <span class="badge-warning-lux">Belum Check-in</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <button onclick="window.print()" class="btn btn-gold">Print E-Ticket</button>
                        <a href="{{ url('/') }}" class="btn btn-dark-lux">Pesan Lagi</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection