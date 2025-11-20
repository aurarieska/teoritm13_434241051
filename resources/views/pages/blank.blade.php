@extends('layouts.purple')

@section('title', 'Blank Page')

@section('content')
    <div class="page-header mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="page-title mb-1">Blank Page</h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Blank Page</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Main Content</h5>
            <p class="card-text">
                Ini contoh konten blank page. Sudah ada title, breadcrumb, dan card.
            </p>
        </div>
    </div>
@endsection
