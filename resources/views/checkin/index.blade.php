@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card section-card">
                <div class="mb-4 text-center">
                    <div class="lux-badge mb-3">Gate Validation</div>
                    <h2 class="section-heading">Check-In Penonton</h2>
                    <p class="section-text mb-0">Masukkan kode tiket untuk memvalidasi akses masuk konser.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('checkin.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Kode Tiket</label>
                        <input type="text" name="ticket_code" class="form-control" placeholder="Masukkan kode tiket" required autofocus>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Proses Check-In</button>
                </form>

                @if(session('ticket'))
                    <div class="soft-card p-4 mt-4">
                        <h5 class="fw-bold mb-3">Data Penonton</h5>
                        <div class="ticket-grid">
                            <div class="ticket-item">
                                <div class="label">Nama</div>
                                <div class="value">{{ session('ticket')->full_name }}</div>
                            </div>
                            <div class="ticket-item">
                                <div class="label">Email</div>
                                <div class="value">{{ session('ticket')->email }}</div>
                            </div>
                            <div class="ticket-item">
                                <div class="label">No HP</div>
                                <div class="value">{{ session('ticket')->phone }}</div>
                            </div>
                            <div class="ticket-item">
                                <div class="label">Status</div>
                                <div class="value"><span class="badge-success-lux">Sudah Check-in</span></div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection