@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card section-card">
                <div class="mb-4">
                    <div class="lux-badge mb-3">Admin Ticket Editor</div>
                    <h2 class="section-heading">Edit Data Pemesan</h2>
                    <p class="section-text mb-0">Perbarui data pemesan tiket konser di form berikut.</p>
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

                <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kode Tiket</label>
                            <input type="text" class="form-control" value="{{ $ticket->ticket_code }}" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $ticket->full_name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $ticket->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">No HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $ticket->phone) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="gender" class="form-select">
                                <option value="">Pilih jenis kelamin</option>
                                <option value="L" {{ old('gender', $ticket->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('gender', $ticket->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $ticket->birth_date) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Identitas</label>
                            <input type="text" name="identity_number" class="form-control" value="{{ old('identity_number', $ticket->identity_number) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Tiket</label>
                            <input type="text" name="ticket_type" class="form-control" value="{{ old('ticket_type', $ticket->ticket_type) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Harga</label>
                            <input type="number" name="price" class="form-control" value="{{ old('price', $ticket->price) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="booked" {{ old('status', $ticket->status) == 'booked' ? 'selected' : '' }}>Booked</option>
                                <option value="checked_in" {{ old('status', $ticket->status) == 'checked_in' ? 'selected' : '' }}>Checked In</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="address" class="form-control">{{ old('address', $ticket->address) }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-gold">Update Data</button>
                        <a href="{{ route('tickets.index') }}" class="btn btn-dark-lux">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection