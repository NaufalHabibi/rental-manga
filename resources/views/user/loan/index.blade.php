@extends('layouts.user')

@section('content')
<h4 class="fw-bold mb-4">Riwayat Peminjaman</h4>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Komik</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                <tr>
                    <td>{{ $loan->comic->judul }}</td>
                    <td>{{ $loan->tanggal_pinjam }}</td>
                    <td>
                        <span class="badge bg-{{ $loan->status == 'dipinjam' ? 'warning' : 'success' }}">
                            {{ $loan->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
