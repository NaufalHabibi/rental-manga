@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header"><h5>Tambah Komik</h5></div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" action="{{ route('comic.store') }}">
            @csrf

            <input name="judul" class="form-control mb-3" placeholder="Judul">

            <select name="category_id" class="form-select mb-3">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                @endforeach
            </select>

            <input name="stok" type="number" class="form-control mb-3" placeholder="Stok">

            <textarea name="deskripsi" class="form-control mb-3" placeholder="Deskripsi"></textarea>

            <input type="file" name="cover" class="form-control mb-3">

            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
