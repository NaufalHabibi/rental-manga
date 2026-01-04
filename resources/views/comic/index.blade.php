@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Komik</h5>
        <a href="{{ route('comic.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comic as $comic)
                <tr>
                    <td>
                        @if($comic->cover)
                        <img src="{{ asset('storage/'.$comic->cover) }}" width="40">
                        @endif
                    </td>
                    <td>{{ $comic->judul }}</td>
                    <td>{{ $comic->category->nama_kategori }}</td>
                    <td>{{ $comic->stok }}</td>
                    <td>
                        <a href="{{ route('comic.edit',$comic->id) }}" class="btn btn-sm btn-warning">
                            <i class="bx bx-edit">edit</i>
                        </a>
                        <form method="POST" action="{{ route('comic.destroy',$comic->id) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bx bx-trash">hapus</i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
