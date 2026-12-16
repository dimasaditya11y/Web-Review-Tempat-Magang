@extends('layouts.app')

@section('title', 'Panel Admin')

@section('content')
<div class="rm-card p-4 p-md-5">
    <span class="badge bg-dark mb-2">Panel Admin</span>
    <h2 class="fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}!</h2>
    <p class="text-muted mb-4">Anda masuk sebagai administrator ReviewMagang.</p>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-rm-primary">Kelola Semua Ulasan</a>
        <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-primary">Kelola Data Perusahaan</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-rm-primary">Kelola Kategori Magang</a>
        <a href="{{ url('/') }}" class="btn btn-rm-ghost">Lihat Beranda Utama</a>
    </div>
</div>
@endsection