@extends('layouts.admin')

@section('content')
<h4 class="fw-bold mb-4">Data Peminjaman Komik</h4>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>User</th>
                    <th>Komik</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->comic->judul }}</td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>
                        <span class="badge bg-{{ $loan->status === 'dipinjam' ? 'warning' : 'success' }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                    <td>
                        @if ($loan->status === 'dipinjam')
                        <form method="POST" action="{{ route('loan.update', $loan->id) }}">
                            @csrf
                            @method('PUT')
                            <button class="btn btn-sm btn-success">
                                Kembalikan
                            </button>
                        </form>
                        @else
                            <span class="text-muted">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
