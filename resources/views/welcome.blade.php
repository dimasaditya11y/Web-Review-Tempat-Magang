@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .rm-hero {
        padding: 1.5rem 0 2rem;
        border-bottom: 1px solid var(--rm-border);
    }

    .rm-hero-title {
        font-size: clamp(1.9rem, 4vw, 2.55rem);
        font-weight: 700;
        line-height: 1.12;
        letter-spacing: -0.03em;
        margin-bottom: 0.75rem;
    }

    .rm-hero-desc {
        color: var(--rm-ink-muted);
        font-size: 1rem;
        max-width: 58ch;
        margin-bottom: 1.5rem;
    }

    .rm-stat-card {
        padding: 1rem 1.25rem;
    }

    .rm-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.15;
        color: var(--rm-ink);
    }

    .rm-stat-label {
        font-size: 0.85rem;
        color: var(--rm-ink-muted);
    }

    .rm-category-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        background-color: var(--rm-surface);
        border: 1px solid var(--rm-border);
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 500;
        color: var(--rm-ink);
        text-decoration: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .rm-category-chip:hover {
        border-color: var(--rm-ink);
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink);
    }

    .rm-category-chip span {
        color: var(--rm-ink-muted);
        font-size: 0.78rem;
    }

    .rm-company-card {
        padding: 1.25rem;
        transition: border-color 0.15s ease;
    }

    .rm-company-card:hover {
        border-color: var(--rm-border-strong);
    }

    .rm-section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 0.15rem;
    }
</style>
@endpush

@section('content')
{{-- Hero & Pencarian Cepat --}}
<section class="rm-hero mb-4">
    <h1 class="rm-hero-title">Cari tempat magang berdasarkan pengalaman nyata.</h1>
    <p class="rm-hero-desc">
        Telusuri profil perusahaan, bandingkan bidang industri dan lokasi, lalu baca ulasan jujur dari mahasiswa serta alumni sebelum kamu melamar.
    </p>

    <form method="GET" action="{{ route('companies.index') }}" class="rm-card p-3 mb-3">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari nama perusahaan atau kota..."
                       aria-label="Cari nama perusahaan atau kota">
            </div>
            <div class="col-sm-7 col-md-4">
                <select name="category_id" class="form-select" aria-label="Pilih kategori bidang">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-5 col-md-3 d-grid">
                <button type="submit" class="btn btn-rm-primary">Cari Perusahaan</button>
            </div>
        </div>
    </form>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('companies.index') }}" class="btn btn-sm btn-rm-ghost">Jelajahi Semua Perusahaan</a>
        @guest
            <a href="{{ route('login') }}" class="btn btn-sm btn-rm-ghost">Tulis Ulasan Magang</a>
        @endguest
        @auth
            @if (!auth()->user()->isAdmin())
                <a href="{{ route('reviews.create') }}" class="btn btn-sm btn-rm-ghost">Tulis Ulasan Magang</a>
            @endif
        @endauth
    </div>
</section>

{{-- Ringkasan Data --}}
<section class="row g-3 mb-4">
    <div class="col-4">
        <div class="rm-card rm-stat-card h-100">
            <div class="rm-stat-value rm-mono">{{ $stats['companies'] }}</div>
            <div class="rm-stat-label">Perusahaan</div>
        </div>
    </div>
    <div class="col-4">
        <div class="rm-card rm-stat-card h-100">
            <div class="rm-stat-value rm-mono">{{ $stats['reviews'] }}</div>
            <div class="rm-stat-label">Ulasan Magang</div>
        </div>
    </div>
    <div class="col-4">
        <div class="rm-card rm-stat-card h-100">
            <div class="rm-stat-value rm-mono">{{ $stats['categories'] }}</div>
            <div class="rm-stat-label">Kategori Bidang</div>
        </div>
    </div>
</section>

{{-- Filter Cepat Kategori --}}
@if ($categories->isNotEmpty())
    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="rm-section-title mb-0">Telusuri per Kategori</h2>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-2">
            @foreach ($categories as $category)
                <a href="{{ route('companies.index', ['category_id' => $category->id]) }}" class="rm-category-chip">
                    {{ $category->name }}
                    <span class="rm-mono">({{ $category->companies_count }})</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

{{-- Perusahaan Pilihan --}}
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="rm-section-title">Perusahaan Pilihan</h2>
            <p class="small mb-0" style="color: var(--rm-ink-muted);">Diurutkan berdasarkan rata-rata rating dan jumlah ulasan terbanyak.</p>
        </div>
        <a href="{{ route('companies.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--rm-accent);">
            Lihat katalog lengkap &rarr;
        </a>
    </div>

    <div class="row g-3">
        @forelse ($featuredCompanies as $company)
            <div class="col-md-6 col-lg-4">
                <div class="rm-card rm-company-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            @if ($company->category)
                                <span class="badge rounded-pill" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink); font-weight: 500;">
                                    {{ $company->category->name }}
                                </span>
                            @endif
                            <span class="rm-mono fw-semibold small" style="color: var(--rm-ink);">
                                {{ number_format($company->reviews_avg_rating_overall ?? 0, 1) }}<span style="color: var(--rm-ink-muted);">/5</span>
                            </span>
                        </div>

                        <h3 class="h6 fw-bold mb-1">
                            <a href="{{ route('companies.show', $company) }}" class="text-decoration-none" style="color: var(--rm-ink);">
                                {{ $company->name }}
                            </a>
                        </h3>
                        <p class="small mb-0" style="color: var(--rm-ink-muted);">{{ $company->city }}</p>
                    </div>

                    <div class="pt-3 mt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid var(--rm-surface-subtle);">
                        <span class="small" style="color: var(--rm-ink-muted);">{{ $company->reviews_count }} ulasan</span>
                        <a href="{{ route('companies.show', $company) }}" class="small fw-semibold text-decoration-none" style="color: var(--rm-ink);">
                            Detail &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rm-card p-4 text-center" style="color: var(--rm-ink-muted);">
                    Belum ada data perusahaan yang terdaftar.
                </div>
            </div>
        @endforelse
    </div>
</section>

{{-- Ulasan Magang Terbaru --}}
<section>
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h2 class="rm-section-title">Ulasan Terbaru</h2>
            <p class="small mb-0" style="color: var(--rm-ink-muted);">Cerita terbaru dari mahasiswa dan alumni.</p>
        </div>
        <a href="{{ route('reviews.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--rm-accent);">
            Semua ulasan &rarr;
        </a>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($latestReviews as $review)
            <article class="rm-card p-4">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                    <div>
                        <div class="small mb-1" style="color: var(--rm-ink-muted);">
                            @if ($review->company)
                                <a href="{{ route('companies.show', $review->company) }}" class="fw-semibold text-decoration-none" style="color: var(--rm-ink);">
                                    {{ $review->company->name }}
                                </a>
                                &middot; {{ $review->company->city }}
                            @endif
                        </div>
                        <h3 class="h6 fw-bold mb-0">{{ $review->title }}</h3>
                    </div>
                    <span class="rm-mono fw-semibold text-nowrap">{{ $review->rating_overall }}<span style="color: var(--rm-ink-muted); font-weight: 500;">/5</span></span>
                </div>
                <p class="small mb-2" style="color: #2B2A27;">
                    {{ \Illuminate\Support\Str::limit($review->content, 160) }}
                </p>
                <div class="small" style="color: var(--rm-ink-muted);">
                    Oleh <strong style="color: var(--rm-ink); font-weight: 500;">{{ $review->user?->name ?? 'Anonim' }}</strong>
                    @if ($review->created_at)
                        &middot; {{ $review->created_at->diffForHumans() }}
                    @endif
                </div>
            </article>
        @empty
            <div class="rm-card p-4 text-center" style="color: var(--rm-ink-muted);">
                Belum ada ulasan magang yang masuk.
            </div>
        @endforelse
    </div>
</section>
@endsection