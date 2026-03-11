@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row align-items-center g-4 mb-5">
        <div class="col-lg-7">
            <div class="hero-art glass-card">
                <div class="orb orb-1"></div>
                <div class="orb orb-2"></div>

                <div class="lux-badge">Exclusive Live Concert 2026</div>

                <h1 class="hero-title">
                    Rasakan malam konser paling <span class="gold">mewah</span> dan tak terlupakan.
                </h1>

                <p class="hero-desc">
                    Agen X Concert 2026 menghadirkan pengalaman musik premium dengan sistem pemesanan tiket yang modern,
                    cepat, dan elegan. Pesan tiketmu sekarang dan nikmati pengalaman konser yang eksklusif.
                </p>

                <div class="row g-3 mt-4">
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="label">Event</div>
                            <div class="value">Agen X Concert</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="label">Lokasi</div>
                            <div class="value">Jakarta</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mini-stat">
                            <div class="label">Tanggal</div>
                            <div class="value">12 Juli 2026</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="#booking-form" class="btn btn-gold">Pesan Tiket Sekarang</a>
                    <a href="#event-info" class="btn btn-dark-lux">Lihat Detail Event</a>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="glass-card section-card h-100" id="event-info">
                <div class="mb-3">
                    <div class="lux-badge mb-3">Event Information</div>
                </div>

                <div class="ticket-grid">
                    <div class="ticket-item">
                        <div class="label">Nama Event</div>
                        <div class="value">Agen X Concert 2026</div>
                    </div>
                    <div class="ticket-item">
                        <div class="label">Kategori</div>
                        <div class="value">Regular</div>
                    </div>
                    <div class="ticket-item">
                        <div class="label">Harga</div>
                        <div class="value">Rp 150.000</div>
                    </div>
                    <div class="ticket-item">
                        <div class="label">Akses</div>
                        <div class="value">E-Ticket</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card section-card mb-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="dashboard-box">
                    <div class="icon">🎵</div>
                    <h4>Live Performance</h4>
                    <p>Rasakan pengalaman konser langsung</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-box">
                    <div class="icon">🎫</div>
                    <h4>Digital Ticketing</h4>
                    <p>Sistem tiket digital yang cepat, aman, dan mudah divalidasi.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-box">
                    <div class="icon">✨</div>
                    <h4>Exclusive Experience</h4>
                    <p>pengalaman booking yang terasa premium.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center" id="booking-form">
        <div class="col-lg-8">
            <div class="glass-card section-card">
                <div class="mb-4 text-center">
                    <div class="lux-badge mb-3">Booking Form</div>
                    <h2 class="section-heading">Form Pemesanan Tiket</h2>
                    <p class="section-text mb-0">
                        Lengkapi data diri berikut untuk mendapatkan e-ticket resmi konser.
                    </p>
                <div class="mt-3">
                    <p class="section-text mb-1">Menuju hari konser</p>
                    <h4 class="fw-bold text-warning">12 Juli 2026 • 19:00 WIB</h4>
                 </div>
                 </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('public.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('full_name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No HP</label>
                            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="gender" class="form-select">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Identitas</label>
                            <input type="text" name="identity_number" class="form-control" placeholder="NIK / KTP / SIM" value="{{ old('identity_number') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control" placeholder="Masukkan alamat lengkap">{{ old('address') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 mt-4 flex-wrap">
                        <button type="submit" class="btn btn-gold">Pesan Tiket Sekarang</button>
                        <a href="{{ url('/') }}" class="btn btn-dark-lux">Reset Form</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection