@extends('layouts.app')

@section('title', 'Direktori Perusahaan Magang')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3 pb-4 mb-4" style="border-bottom: 1px solid var(--rm-border);">
    <div>
        <h1 class="fw-bold mb-1" style="font-size: clamp(1.65rem, 3vw, 2.15rem);">Direktori Perusahaan</h1>
        <p class="mb-0" style="color: var(--rm-ink-muted); max-width: 56ch;">
            Jelajahi daftar perusahaan tempat magang beserta bidang industri, lokasi, dan penilaian dari mahasiswa maupun alumni.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @guest
            <a href="{{ route('login') }}" class="btn btn-rm-primary text-nowrap">+ Ajukan Perusahaan</a>
        @endguest

        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-ghost text-nowrap">Kelola Perusahaan (Admin)</a>
            @else
                <a href="{{ route('companies.create') }}" class="btn btn-rm-primary text-nowrap">+ Ajukan Perusahaan</a>
            @endif
        @endauth
    </div>
</div>

{{-- Filter, Pencarian & Pengurutan --}}
<form method="GET" action="{{ route('companies.index') }}" class="rm-card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama perusahaan atau kota...">
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori Bidang</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-3">
            @php $currentSort = request('sort') ?: 'name'; @endphp
            <select name="sort" class="form-select">
                <option value="name" {{ $currentSort === 'name' ? 'selected' : '' }}>Urutkan: Nama A–Z</option>
                <option value="highest" {{ $currentSort === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                <option value="most_reviewed" {{ $currentSort === 'most_reviewed' ? 'selected' : '' }}>Ulasan Terbanyak</option>
                <option value="latest" {{ $currentSort === 'latest' ? 'selected' : '' }}>Terbaru</option>
            </select>
        </div>
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2 pt-1">
            <div class="small" style="color: var(--rm-ink-muted);">
                @if ($companies->total() > 0)
                    Menampilkan <strong style="color: var(--rm-ink);">{{ $companies->firstItem() }}–{{ $companies->lastItem() }}</strong>
                    dari <strong style="color: var(--rm-ink);">{{ $companies->total() }}</strong> perusahaan
                @else
                    Tidak ada hasil yang cocok
                @endif
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('companies.index') }}" class="btn btn-sm btn-rm-ghost">Reset</a>
                <button type="submit" class="btn btn-sm btn-rm-primary">Cari</button>
            </div>
        </div>
    </div>
</form>

{{-- Daftar Kartu Perusahaan --}}
<div class="row g-3">
    @forelse ($companies as $company)
        <div class="col-md-6 col-lg-4">
            <div class="rm-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        @if ($company->category)
                            <span class="badge rounded-pill" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink); font-weight: 500;">
                                {{ $company->category->name }}
                            </span>
                        @endif
                        <span class="rm-mono fw-semibold" style="font-size: 0.9rem; color: var(--rm-ink);">
                            {{ number_format($company->reviews_avg_rating_overall ?? 0, 1) }}<span style="color: var(--rm-ink-muted);">/5</span>
                        </span>
                    </div>

                    <h2 class="h5 fw-bold mb-1">
                        <a href="{{ route('companies.show', $company) }}" class="text-decoration-none" style="color: var(--rm-ink);">
                            {{ $company->name }}
                        </a>
                    </h2>
                    <p class="small mb-3" style="color: var(--rm-ink-muted);">{{ $company->city }}</p>

                    <p class="small mb-3" style="color: #2B2A27;">
                        {{ \Illuminate\Support\Str::limit($company->description, 120) }}
                    </p>
                </div>

                <div class="pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid var(--rm-surface-subtle);">
                    <span class="small" style="color: var(--rm-ink-muted);">
                        {{ $company->reviews_count }} ulasan
                    </span>
                    <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-rm-ghost">
                        Lihat Profil
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="rm-card p-4 p-md-5 text-center">
                <h2 class="h5 fw-bold mb-2">Belum ada data perusahaan</h2>
                <p class="mb-3 mx-auto" style="color: var(--rm-ink-muted); max-width: 48ch;">
                    Data perusahaan yang dicari tidak ditemukan atau belum ada profil perusahaan yang ditambahkan.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @if (request()->hasAny(['search', 'category_id', 'sort']))
                        <a href="{{ route('companies.index') }}" class="btn btn-rm-ghost">Reset Filter</a>
                    @endif
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-rm-primary">Ajukan Perusahaan Pertama</a>
                    @endguest
                    @auth
                        @if (!auth()->user()->isAdmin())
                            <a href="{{ route('companies.create') }}" class="btn btn-rm-primary">Ajukan Perusahaan Pertama</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @endforelse
</div>

@if ($companies->hasPages())
    <div class="mt-4 pt-2">
        {{ $companies->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection