@extends('layouts.purple')

@section('title', 'Dashboard')

@section('content')
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title mb-1">Dashboard</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Selamat datang</h5>
            <p class="card-text">
                Ini halaman utama yang sudah memakai layout Purple (navbar + sidebar).
            </p>
        </div>
    </div>
@endsection
