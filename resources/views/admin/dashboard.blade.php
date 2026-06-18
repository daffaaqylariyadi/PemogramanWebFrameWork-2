@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('content')
<div class="card shadow-sm mt-4">
    <div class="card-body">
        <h1 class="card-title text-success">Selamat Datang di Dashboard Admin!</h1>
        <p class="card-text">Kamu sudah berhasil login dan sistem autentikasi Breeze + Route Bab 3 kamu sekarang sudah sinkron 100%.</p>
        <hr>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="bi bi-box-seam me-1"></i> Kelola Produk
        </a>
    </div>
</div>
@endsection
