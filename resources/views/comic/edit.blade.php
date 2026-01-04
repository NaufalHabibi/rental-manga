@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Komik</h5>
            </div>

            <div class="card-body">
                <form method="POST"
                      enctype="multipart/form-data"
                      action="{{ route('comic.update', $comic->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Judul --}}
                    <div class="mb-3">
                        <label class="form-label">Judul Komik</label>
                        <input type="text"
                               name="judul"
                               value="{{ $comic->judul }}"
                               class="form-control"
                               required>
                    </div>

                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ $comic->category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Stok --}}
                    <div class="mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="stok"
                               value="{{ $comic->stok }}"
                               class="form-control"
                               required>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  rows="3">{{ $comic->deskripsi }}</textarea>
                    </div>

                    {{-- Cover Lama --}}
                    <div class="mb-3">
                        <label class="form-label">Cover Saat Ini</label><br>
                        @if($comic->cover)
                            <img src="{{ asset('storage/'.$comic->cover) }}"
                                 width="120"
                                 class="rounded shadow">
                        @else
                            <span class="text-muted">Tidak ada cover</span>
                        @endif
                    </div>

                    {{-- Upload Cover Baru --}}
                    <div class="mb-3">
                        <label class="form-label">Ganti Cover (Opsional)</label>
                        <input type="file"
                               name="cover"
                               class="form-control">
                        <small class="text-muted">
                            Kosongkan jika tidak ingin mengganti cover
                        </small>
                    </div>

                    {{-- Button --}}
                    <div class="d-flex gap-2">
                        <button class="btn btn-warning">
                            <i class="bx bx-save"></i> Update
                        </button>

                        <a href="{{ route('comic.index') }}"
                           class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>
@endsection
