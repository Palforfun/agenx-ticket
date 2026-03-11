@extends('layouts.app')

@section('content')
<div class="container">
    <div class="glass-card section-card mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <div>
                <div class="lux-badge mb-3">Admin Control</div>
                <h1 class="hero-title" style="font-size:2.6rem; margin:0;">Dashboard <span class="gold">Management</span></h1>
                <p class="section-text mb-0">Kelola pemesanan tiket, proses check-in, dan lihat laporan event</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="dashboard-box">
                <div class="icon">🎫</div>
                <h4>Kelola Pemesan</h4>
                <p>Lihat, edit, dan hapus data pemesan tiket konser.</p>
                <a href="{{ route('tickets.index') }}" class="btn btn-gold">Masuk Menu</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-box">
                <div class="icon">✅</div>
                <h4>Check-In Tiket</h4>
                <p>Validasi tiket penonton saat hari acara dan cegah tiket digunakan lebih dari satu kali.</p>
                <a href="{{ route('checkin.index') }}" class="btn btn-gold">Proses Check-In</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-box">
                <div class="icon">📊</div>
                <h4>Laporan Event</h4>
                <p>Lihat daftar penonton yang sudah check-in dan yang belum check-in secara terstruktur.</p>
                <a href="{{ route('reports.index') }}" class="btn btn-gold">Lihat Laporan</a>
            </div>
        </div>
    </div>
</div>
@endsection