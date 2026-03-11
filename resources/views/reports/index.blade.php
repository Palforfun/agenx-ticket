@extends('layouts.app')

@section('content')

<div class="container">
    <div class="glass-card section-card mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="lux-badge mb-3">Concert Report</div>
                <h2 class="section-heading mb-1">Laporan Check-In Penonton</h2>
                <p class="section-text mb-0">Pantau status kehadiran penonton.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="glass-card section-card h-100">
                <h4 class="fw-bold mb-3">Sudah Check-In</h4>
                <div class="table-responsive">
                    <table class="table table-lux">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Kode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($checkedIn as $item)
                                <tr>
                                    <td>{{ $item->full_name }}</td>
                                    <td>{{ $item->ticket_code }}</td>
                                    <td><span class="badge-success-lux">Checked In</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="glass-card section-card h-100">
                <h4 class="fw-bold mb-3">Belum Check-In</h4>
                <div class="table-responsive">
                    <table class="table table-lux">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Kode</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($notCheckedIn as $item)
                                <tr>
                                    <td>{{ $item->full_name }}</td>
                                    <td>{{ $item->ticket_code }}</td>
                                    <td><span class="badge-warning-lux">Pending</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-secondary">Semua sudah check-in.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection