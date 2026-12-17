@extends('layouts.app')

@section('title', $company->name . ' - Profil Perusahaan')

@push('styles')
<style>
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

    .btn-rm-dark {
        background-color: var(--rm-ink);
        border: 1px solid var(--rm-ink);
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        border-radius: var(--rm-radius-sm);
    }

    .btn-rm-dark:hover {
        background-color: #31312D;
        border-color: #31312D;
        color: #FFFFFF;
    }

    .rm-action-link {
        background: none;
        border: none;
        padding: 0.2rem 0.45rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--rm-ink-muted);
        text-decoration: none;
    }

    .rm-action-link:hover {
        color: var(--rm-ink);
        background-color: var(--rm-surface-subtle);
    }

    .rm-action-link.is-danger:hover {
        color: var(--rm-danger);
        background-color: var(--rm-danger-soft);
    }
</style>
@endpush

@section('content')
<div class="mb-3">
    <a href="{{ route('companies.index') }}" class="btn btn-sm btn-rm-ghost">&larr; Kembali ke Daftar Perusahaan</a>
</div>

@if (! $company->is_verified)
    <div class="alert rm-alert mb-4" style="background-color: #FEF9C3; border-color: #FDE047; color: #854D0E;">
        Perusahaan ini belum terverifikasi dan hanya terlihat oleh Admin.
    </div>
@endif

{{-- Kartu Detail Perusahaan --}}
<div class="rm-card p-4 p-md-5 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                @if ($company->category)
                    <a href="{{ route('companies.index', ['category_id' => $company->category->id]) }}"
                       class="badge text-decoration-none"
                       style="background-color: var(--rm-surface-subtle); color: var(--rm-ink); font-weight: 500;">
                        {{ $company->category->name }}
                    </a>
                @endif
                <span class="small" style="color: var(--rm-ink-muted);">{{ $company->city }}</span>
            </div>
            <h1 class="h2 fw-bold mb-2">{{ $company->name }}</h1>

            @if ($company->website)
                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none" style="color: var(--rm-accent);">
                    {{ $company->website }} &#8599;
                </a>
            @endif
        </div>

        <div class="rm-card px-3 py-2 text-md-end flex-shrink-0" style="background-color: var(--rm-surface-subtle);">
            <div class="small" style="color: var(--rm-ink-muted);">Rata-rata Rating</div>
            <div class="h4 fw-bold rm-mono mb-0">
                {{ number_format($averageRating ?? 0, 1) }}<span class="fs-6 fw-normal" style="color: var(--rm-ink-muted);">/5</span>
            </div>
            <div class="small" style="color: var(--rm-ink-muted);">Dari {{ $company->reviews_count }} ulasan terverifikasi</div>
        </div>
    </div>

    <hr style="border-color: var(--rm-border);">

    <h2 class="h6 fw-bold mb-2">Tentang Perusahaan</h2>
    <p class="mb-0" style="color: #2B2A27; white-space: pre-line; max-width: 72ch;">{{ $company->description }}</p>
</div>

{{-- Header & Filter Ulasan Magang untuk Perusahaan Ini --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0">Ulasan Magang di {{ $company->name }} ({{ $company->reviews_count }})</h2>

    @guest
        <a href="{{ route('login') }}" class="btn btn-sm btn-rm-primary">Tulis Ulasan</a>
    @endguest
    @auth
        @if (!auth()->user()->isAdmin() && $company->is_verified)
            <a href="{{ route('reviews.create', ['company_id' => $company->id]) }}" class="btn btn-sm btn-rm-primary">Tulis Ulasan</a>
        @endif
    @endauth
</div>

{{-- Filter Ulasan pada Halaman Detail Perusahaan --}}
<form method="GET" action="{{ route('companies.show', $company) }}" class="rm-card p-3 mb-3" aria-label="Filter ulasan perusahaan">
    <div class="row g-2">
        <div class="col-sm-6 col-md-3">
            <select name="sort" class="form-select form-select-sm" aria-label="Urutkan rating ulasan">
                <option value="">Urutkan: Terbaru</option>
                <option value="highest" {{ request('sort') === 'highest' ? 'selected' : '' }}>Rating Tertinggi</option>
                <option value="lowest" {{ request('sort') === 'lowest' ? 'selected' : '' }}>Rating Terendah</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-3">
            <select name="rating" class="form-select form-select-sm" aria-label="Filter nilai bintang">
                <option value="">Semua Rating</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" {{ (string) request('rating') === (string) $i ? 'selected' : '' }}>
                        {{ $i }} Bintang
                    </option>
                @endfor
            </select>
        </div>
        <div class="col-sm-6 col-md-3">
            <select name="role" class="form-select form-select-sm" aria-label="Filter status penulis">
                <option value="">Semua Penulis</option>
                <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="alumni" {{ request('role') === 'alumni' ? 'selected' : '' }}>Alumni</option>
            </select>
        </div>
        <div class="col-sm-6 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-rm-dark flex-grow-1">Terapkan</button>
            <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-rm-ghost">Reset</a>
        </div>
    </div>
</form>

@php
    $hasCompanyReviewFilter = request()->anyFilled(['sort', 'rating', 'role']);
@endphp

<div class="d-flex flex-column gap-3">
    @forelse ($reviews as $review)
        <article class="rm-card p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2 mb-2">
                <h3 class="h6 fw-bold mb-0">{{ $review->title }}</h3>
                <div class="d-flex flex-column align-items-start align-items-sm-end gap-1 flex-shrink-0">
                    <span class="rm-mono fw-semibold" style="line-height: 1;">
                        {{ $review->rating_overall }}<span style="color: var(--rm-ink-muted); font-weight: 500;">/5</span>
                    </span>
                    <div class="rm-rating-bars" aria-hidden="true">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="rm-rating-bar {{ $i <= $review->rating_overall ? 'is-filled' : '' }}"></span>
                        @endfor
                    </div>
                </div>
            </div>

            <p class="mb-3" style="color: #2B2A27; white-space: pre-line;">{{ $review->content }}</p>

            @include('reviews._details', ['review' => $review])

            <div class="small d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2"
                 style="border-top: 1px solid var(--rm-surface-subtle); color: var(--rm-ink-muted);">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span>Oleh <strong style="color: var(--rm-ink); font-weight: 500;">{{ $review->user?->name ?? 'Anonim' }}</strong></span>
                    @if ($review->user?->role)
                        <span class="badge" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink); font-weight: 500;">
                            {{ ucfirst($review->user->role) }}
                        </span>
                    @endif
                    @if ($review->created_at)
                        <span>&middot; {{ $review->created_at->diffForHumans() }}</span>
                    @endif
                </div>

                @if (auth()->check() && auth()->id() === $review->user_id)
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
            </div>
        </article>
    @empty
        <div class="rm-card p-4" style="color: var(--rm-ink-muted);">
            @if ($hasCompanyReviewFilter)
                Tidak ada ulasan yang cocok dengan filter yang dipilih.
                <a href="{{ route('companies.show', $company) }}" class="ms-1 text-decoration-none fw-medium" style="color: var(--rm-accent);">Reset filter</a>
            @else
                Belum ada ulasan magang terverifikasi untuk perusahaan ini.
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
