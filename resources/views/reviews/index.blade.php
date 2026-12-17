@extends('layouts.app')

@section('title', 'Eksplorasi Ulasan Magang')

@push('styles')
<style>
    .rm-page-header {
        border-bottom: 1px solid var(--rm-border);
        padding-bottom: 1.5rem;
        margin-bottom: 1.75rem;
    }

    .rm-page-title {
        font-size: clamp(1.65rem, 3vw, 2.15rem);
        font-weight: 700;
        line-height: 1.15;
        margin-bottom: 0.4rem;
    }

    .rm-page-desc {
        color: var(--rm-ink-muted);
        font-size: 0.975rem;
        max-width: 56ch;
        margin-bottom: 0;
    }

    .rm-section-heading {
        font-size: 0.95rem;
        font-weight: 600;
        color: var(--rm-ink);
        margin-bottom: 0.85rem;
    }

    /* Ringkasan Perusahaan */
    .rm-company-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        padding: 1rem 1.1rem;
        text-decoration: none;
        color: inherit;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .rm-company-card:hover {
        border-color: var(--rm-border-strong);
        color: inherit;
    }

    .rm-company-card.is-active {
        border-color: var(--rm-accent);
        background-color: var(--rm-accent-soft);
    }

    .rm-company-card-name {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        line-height: 1.3;
        color: var(--rm-ink);
        margin-bottom: 0.15rem;
    }

    .rm-company-card-city {
        font-size: 0.825rem;
        color: var(--rm-ink-muted);
        margin-bottom: 0.85rem;
    }

    .rm-company-card-meta {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 0.5rem;
        padding-top: 0.65rem;
        border-top: 1px solid var(--rm-surface-subtle);
    }

    .rm-company-avg {
        font-size: 0.925rem;
        font-weight: 600;
        color: var(--rm-ink);
    }

    .rm-company-avg span {
        color: var(--rm-ink-muted);
        font-weight: 500;
        font-size: 0.8rem;
    }

    .rm-company-count {
        font-size: 0.8rem;
        color: var(--rm-ink-muted);
    }

    /* Form Filter */
    .rm-filter-card {
        padding: 1rem 1.15rem;
        margin-bottom: 1.5rem;
    }

    .rm-filter-card .form-control {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }

    .rm-filter-card .form-select {
        padding: 0.5rem 2.25rem 0.5rem 0.75rem;
        font-size: 0.9rem;
    }

    .btn-rm-dark {
        background-color: var(--rm-ink);
        border: 1px solid var(--rm-ink);
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        border-radius: var(--rm-radius-sm);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-rm-dark:hover,
    .btn-rm-dark:focus {
        background-color: #31312D;
        border-color: #31312D;
        color: #FFFFFF;
    }

    /* Kartu Ulasan */
    .rm-review-card {
        padding: 1.5rem;
        transition: border-color 0.15s ease;
    }

    .rm-review-card:hover {
        border-color: var(--rm-border-strong);
    }

    .rm-company-line {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.4rem 0.55rem;
        font-size: 0.875rem;
        color: var(--rm-ink-muted);
        margin-bottom: 0.55rem;
    }

    .rm-company-name {
        color: var(--rm-ink);
        font-weight: 600;
    }

    .rm-category-tag {
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink-muted);
        font-size: 0.8125rem;
        font-weight: 500;
        padding: 0.12rem 0.5rem;
        border-radius: 4px;
    }

    .rm-review-title {
        font-size: 1.2rem;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 0.65rem;
    }

    .rm-review-content {
        color: #2B2A27;
        max-width: 68ch;
        white-space: pre-line;
        margin-bottom: 1.25rem;
    }

    .rm-rating-box {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.35rem;
        flex-shrink: 0;
    }

    .rm-rating-score {
        font-size: 1rem;
        font-weight: 600;
        color: var(--rm-ink);
        line-height: 1;
    }

    .rm-rating-score span {
        color: var(--rm-ink-muted);
        font-weight: 500;
        font-size: 0.85rem;
    }

    .rm-rating-bars {
        display: flex;
        gap: 3px;
    }

    .rm-rating-bar {
        width: 14px;
        height: 4px;
        border-radius: 2px;
        background-color: var(--rm-border);
    }

    .rm-rating-bar.is-filled {
        background-color: var(--rm-accent);
    }

    .rm-review-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid var(--rm-surface-subtle);
        font-size: 0.85rem;
        color: var(--rm-ink-muted);
    }

    .rm-author-role {
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink);
        font-weight: 500;
        padding: 0.1rem 0.45rem;
        border-radius: 4px;
        font-size: 0.78rem;
    }

    .rm-action-link {
        background: none;
        border: none;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--rm-ink-muted);
        text-decoration: none;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .rm-action-link:hover {
        color: var(--rm-ink);
        background-color: var(--rm-surface-subtle);
    }

    .rm-action-link.is-danger:hover {
        color: var(--rm-danger);
        background-color: var(--rm-danger-soft);
    }

    @media (max-width: 575.98px) {
        .rm-review-card {
            padding: 1.15rem;
        }

        .rm-rating-box {
            align-items: flex-start;
        }
    }
</style>
@endpush

@section('content')
<header class="rm-page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3">
    <div>
        <h1 class="rm-page-title">Eksplorasi Ulasan Magang</h1>
        <p class="rm-page-desc">
            Baca pengalaman magang nyata dari mahasiswa, mulai dari budaya kerja, bimbingan mentor, hingga tugas harian di tiap perusahaan.
        </p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
        @guest
            <a href="{{ route('login') }}" class="btn btn-rm-primary text-nowrap">Tulis Ulasan</a>
        @endguest

        @auth
            @if (auth()->user()->isAdmin())
                @if (Route::has('admin.reviews.index'))
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-rm-ghost text-nowrap">Panel Moderasi Admin</a>
                @endif
            @else
                <a href="{{ route('reviews.create') }}" class="btn btn-rm-primary text-nowrap">Tulis Ulasan</a>
            @endif
        @endauth
    </div>
</header>

{{-- Ringkasan Rata-Rata Rating Perusahaan --}}
@if ($companies->isNotEmpty())
    <section class="mb-4" aria-label="Ringkasan rating perusahaan">
        <h2 class="rm-section-heading">Rata-rata rating per perusahaan</h2>
        <div class="row g-3">
            @foreach ($companies as $comp)
                @php
                    $isSelectedCompany = (string) request('company_id') === (string) $comp->id;
                    $companyFilterUrl = $isSelectedCompany
                        ? route('reviews.index', request()->except(['company_id', 'page']))
                        : route('reviews.index', array_merge(request()->except('page'), ['company_id' => $comp->id]));
                @endphp
                <div class="col-sm-6 col-md-4">
                    <a href="{{ $companyFilterUrl }}" class="rm-card rm-company-card {{ $isSelectedCompany ? 'is-active' : '' }}">
                        <div>
                            <div class="rm-company-card-name">{{ $comp->name }}</div>
                            <div class="rm-company-card-city">{{ $comp->city }}</div>
                        </div>
                        <div class="rm-company-card-meta">
                            <span class="rm-company-avg rm-mono">
                                {{ number_format($comp->reviews_avg_rating_overall ?? 0, 1) }}<span>/5</span>
                            </span>
                            <span class="rm-company-count">{{ $comp->reviews_count }} ulasan</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- Form Filter & Pencarian --}}
<form method="GET" action="{{ route('reviews.index') }}" class="rm-card rm-filter-card" aria-label="Filter dan pencarian ulasan">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari judul atau isi ulasan..."
                   aria-label="Cari judul atau isi ulasan">
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="company_id" class="form-select" aria-label="Filter perusahaan">
                <option value="">Semua Perusahaan</option>
                @foreach ($companies as $comp)
                    <option value="{{ $comp->id }}" {{ (string) request('company_id') === (string) $comp->id ? 'selected' : '' }}>
                        {{ $comp->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-3">
            <select name="sort" class="form-select" aria-label="Urutkan ulasan">
                <option value="">Urutkan: Terbaru</option>
                <option value="highest" {{ request('sort') === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                <option value="lowest" {{ request('sort') === 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="rating" class="form-select" aria-label="Filter rating">
                <option value="">Semua Rating</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ (string) request('rating') === (string) $i ? 'selected' : '' }}>
                        {{ $i }} Bintang
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="role" class="form-select" aria-label="Filter peran penulis">
                <option value="">Semua Penulis</option>
                <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="alumni" {{ request('role') === 'alumni' ? 'selected' : '' }}>Alumni</option>
            </select>
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-rm-dark flex-grow-1">Terapkan Filter</button>
            <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost">Reset</a>
        </div>
    </div>
</form>

{{-- Daftar Ulasan --}}
@php
    $hasActiveFilter = request()->anyFilled(['search', 'company_id', 'rating', 'role', 'sort']);
@endphp

<div class="d-flex flex-column gap-3">
    @forelse ($reviews as $review)
        <article class="rm-card rm-review-card">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-3 mb-2">
                <div>
                    <div class="rm-company-line">
                        <span class="rm-company-name">{{ $review->company->name }}</span>
                        <span>&middot;</span>
                        <span>{{ $review->company->city }}</span>
                        @if ($review->company->category)
                            <span class="rm-category-tag">{{ $review->company->category->name }}</span>
                        @endif
                    </div>
                    <h2 class="rm-review-title">{{ $review->title }}</h2>
                </div>

                <div class="rm-rating-box" aria-label="Rating {{ $review->rating_overall }} dari 5">
                    <div class="rm-rating-score rm-mono">
                        {{ $review->rating_overall }}<span>/5</span>
                    </div>
                    <div class="rm-rating-bars" aria-hidden="true">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="rm-rating-bar {{ $i <= $review->rating_overall ? 'is-filled' : '' }}"></span>
                        @endfor
                    </div>
                </div>
            </div>

            <p class="rm-review-content">{{ $review->content }}</p>

            @include('reviews._details', ['review' => $review])

            <footer class="rm-review-footer">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span>Ditulis oleh <strong class="text-dark fw-medium">{{ $review->user->name }}</strong></span>
                    <span class="rm-author-role">{{ ucfirst($review->user->role) }}</span>
                    @if ($review->created_at)
                        <span>&middot;</span>
                        <time datetime="{{ $review->created_at->toDateString() }}" title="{{ $review->created_at->format('d M Y') }}">
                            {{ $review->created_at->diffForHumans() }}
                        </time>
                    @endif
                </div>

                @if (auth()->check() && $review->user_id === $currentUserId)
                    <div class="d-flex align-items-center gap-1">
                        <a href="{{ route('reviews.edit', $review) }}" class="rm-action-link">Edit</a>
                        <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rm-action-link is-danger">Hapus</button>
                        </form>
                    </div>
                @endif
            </footer>
        </article>
    @empty
        <div class="rm-card p-4 p-md-5">
            @if ($hasActiveFilter)
                <h2 class="h5 fw-bold mb-2">Tidak ada ulasan yang sesuai</h2>
                <p class="mb-3" style="color: var(--rm-ink-muted); max-width: 48ch;">
                    Coba ubah kata kunci atau hapus sebagian filter untuk melihat ulasan lainnya.
                </p>
                <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost">Reset Filter</a>
            @else
                <h2 class="h5 fw-bold mb-2">Belum ada ulasan magang</h2>
                <p class="mb-3" style="color: var(--rm-ink-muted); max-width: 48ch;">
                    Jadilah yang pertama membagikan pengalaman magangmu agar mahasiswa lain mendapat gambaran sebelum melamar.
                </p>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-rm-primary">Tulis Ulasan Pertama</a>
                @endguest
                @auth
                    @if (!auth()->user()->isAdmin())
                        <a href="{{ route('reviews.create') }}" class="btn btn-rm-primary">Tulis Ulasan Pertama</a>
                    @endif
                @endauth
            @endif
        </div>
    @endforelse
</div>

@if ($reviews->hasPages())
    <div class="mt-4 pt-2">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection