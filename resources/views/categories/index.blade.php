@extends('layouts.admin')

@section('content')
<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Kategori</h5>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            <i class="bx bx-plus"></i> Tambah
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $cat)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $cat->nama_kategori }}</td>
                    <td>
                        <a href="{{ route('categories.edit',$cat->id) }}"
                           class="btn btn-sm btn-warning">
                            <i class="bx bx-edit">edit</i>
                        </a>
                        <form action="{{ route('categories.destroy',$cat->id) }}"
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus kategori?')"
                                    class="btn btn-sm btn-danger">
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
