@extends('layouts.user')

@section('content')
<h4 class="fw-bold mb-4">Daftar Komik</h4>

<div class="card">
    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comics as $comic)
                <tr>
                    <td>{{ $comic->judul }}</td>
                    <td>{{ $comic->category->nama_kategori }}</td>
                    <td>{{ $comic->stok }}</td>
                    <td>
                        @if($comic->stok > 0)
                        <form method="POST" action="{{ route('user.loan.store', $comic->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-success">Pinjam</button>
                        </form>
                        @else
                            <span class="badge bg-danger">Habis</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
