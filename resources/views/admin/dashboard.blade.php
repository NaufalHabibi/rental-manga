@extends('layouts.admin')

@section('content')
<div class="row">

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Kategori</h6>
                <h2 class="fw-bold">{{ \App\Models\Category::count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Komik</h6>
                <h2 class="fw-bold">{{ \App\Models\Comic::count() }}</h2>
            </div>
        </div>
    </div>

</div>
@endsection
