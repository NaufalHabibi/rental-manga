@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-6">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Edit Kategori</h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('categories.update', $category->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input
                            type="text"
                            name="nama_kategori"
                            class="form-control"
                            value="{{ $category->nama_kategori }}"
                            required
                        >
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bx bx-save"></i> Update
                        </button>

                        <a href="{{ route('categories.index') }}"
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
