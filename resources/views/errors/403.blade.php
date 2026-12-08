@extends('layouts.app')

@section('title', 'Akses Ditolak')

@section('content')
<div class="card">
    <h1>403 - Akses Ditolak</h1>
    <p>{{ $exception->getMessage() ?: 'Anda tidak berhak mengakses halaman ini.' }}</p>
    <p>
        <a class="btn" href="{{ route('home') }}">Kembali ke Beranda</a>
        @auth
            <a class="btn btn-secondary" href="{{ auth()->user()->role === 'admin' ? route('admin.index') : route('dashboard') }}">Ke Halaman Saya</a>
        @endauth
    </p>
</div>
@endsection