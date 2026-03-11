@extends('layouts.app')

@section('content')

<div class="container">
    <div class="glass-card section-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="lux-badge mb-2">Admin Ticket Management</div>
                <h2 class="section-heading mb-1">Data Pemesan Tiket</h2>
                <p class="section-text mb-0">Kelola seluruh data pemesan tiket konser di halaman ini.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-lux">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Tiket</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $index => $ticket)
                        <tr>
                            <td>{{ $tickets->firstItem() + $index }}</td>
                            <td>{{ $ticket->ticket_code }}</td>
                            <td>{{ $ticket->full_name }}</td>
                            <td>{{ $ticket->email }}</td>
                            <td>{{ $ticket->phone }}</td>
                            <td>
                                @if($ticket->status == 'checked_in')
                                    <span class="badge-success-lux">Checked In</span>
                                @else
                                    <span class="badge-warning-lux">Booked</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm btn-dark-lux">Edit</a>

                                <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $tickets->links() }}
        </div>
    </div>
</div>

@endsection