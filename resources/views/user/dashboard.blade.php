@extends('layouts.user')

@section('content')
<h4 class="fw-bold mb-4">Dashboard User</h4>

<div class="row">

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar Komik</h5>
                <p>Lihat dan pinjam komik yang tersedia</p>
                <a href="{{ route('user.comic.index') }}" class="btn btn-primary">
                    Lihat Komik
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Riwayat Peminjaman</h5>
                <p>Lihat status peminjaman komik</p>
                <a href="{{ route('user.loan.index') }}" class="btn btn-secondary">
                    Riwayat
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
