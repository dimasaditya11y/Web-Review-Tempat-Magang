@extends('layouts.app')

@section('title', 'Panel Moderasi Ulasan')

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

    .rm-stat-card {
        padding: 1.1rem 1.25rem;
        height: 100%;
    }

    .rm-stat-label {
        font-size: 0.85rem;
        color: var(--rm-ink-muted);
        margin-bottom: 0.35rem;
    }

    .rm-stat-value {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--rm-ink);
        line-height: 1.1;
    }

    .rm-stat-value span {
        font-size: 0.95rem;
        font-weight: 500;
        color: var(--rm-ink-muted);
    }

    .rm-search-card {
        padding: 0.9rem 1rem;
        margin-bottom: 1.5rem;
    }

    .rm-search-card .form-control {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }

    .btn-rm-dark {
        background-color: var(--rm-ink);
        border: 1px solid var(--rm-ink);
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.5rem 1.05rem;
        border-radius: var(--rm-radius-sm);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-rm-dark:hover,
    .btn-rm-dark:focus {
        background-color: #31312D;
        border-color: #31312D;
        color: #FFFFFF;
    }

    .rm-table-wrap {
        overflow: hidden;
    }

    .rm-table {
        margin-bottom: 0;
        font-size: 0.9rem;
        color: var(--rm-ink);
    }

    .rm-table thead th {
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink-muted);
        font-weight: 600;
        font-size: 0.825rem;
        border-bottom: 1px solid var(--rm-border);
        padding: 0.75rem 0.9rem;
        white-space: nowrap;
    }

    .rm-table tbody td {
        padding: 0.9rem;
        border-bottom: 1px solid var(--rm-surface-subtle);
        vertical-align: top;
    }

    .rm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rm-table tbody tr:hover td {
        background-color: #FAF9F6;
    }

    .rm-author-role {
        display: inline-block;
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink);
        font-weight: 500;
        padding: 0.1rem 0.45rem;
        border-radius: 4px;
        font-size: 0.75rem;
        margin-top: 0.2rem;
    }

    .rm-rating-pill {
        display: inline-block;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--rm-ink);
        white-space: nowrap;
    }

    .rm-rating-pill span {
        color: var(--rm-ink-muted);
        font-weight: 500;
        font-size: 0.78rem;
    }

    .rm-delete-btn {
        background: transparent;
        border: 1px solid var(--rm-border-strong);
        color: var(--rm-danger);
        font-size: 0.825rem;
        font-weight: 500;
        padding: 0.3rem 0.65rem;
        border-radius: var(--rm-radius-sm);
        transition: background-color 0.15s ease, border-color 0.15s ease;
        white-space: nowrap;
    }

    .rm-delete-btn:hover {
        background-color: var(--rm-danger-soft);
        border-color: #FECACA;
    }
</style>
@endpush

@section('content')
<header class="rm-page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end gap-3">
    <div>
        <h1 class="rm-page-title">Panel Moderasi Ulasan</h1>
        <p class="rm-page-desc">
            Pantau ulasan magang yang masuk dan hapus konten spam atau tidak pantas.
        </p>
    </div>
    <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost text-nowrap">Lihat Halaman Publik</a>
</header>

{{-- Ringkasan Data --}}
<section class="row g-3 mb-4" aria-label="Ringkasan moderasi">
    <div class="col-sm-4">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Total ulasan masuk</div>
            <div class="rm-stat-value rm-mono">{{ $stats['total_reviews'] }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Perusahaan terdaftar</div>
            <div class="rm-stat-value rm-mono">{{ $stats['total_companies'] }}</div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Rata-rata rating keseluruhan</div>
            <div class="rm-stat-value rm-mono">
                {{ number_format($stats['average_rating'], 1) }}<span>/5</span>
            </div>
        </div>
    </div>
</section>

{{-- Pencarian Moderasi --}}
<form method="GET" action="{{ route('admin.reviews.index') }}" class="rm-card rm-search-card">
    <div class="d-flex flex-column flex-sm-row gap-2">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Cari judul ulasan, penulis, atau nama perusahaan..."
               aria-label="Cari ulasan untuk moderasi">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-rm-dark text-nowrap">Cari</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-rm-ghost text-nowrap">Reset</a>
        </div>
    </div>
</form>

{{-- Tabel Moderasi Ulasan --}}
<div class="rm-card rm-table-wrap">
    <div class="table-responsive">
        <table class="table rm-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Perusahaan</th>
                    <th>Penulis</th>
                    <th>Rating</th>
                    <th>Judul &amp; Isi Ulasan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $index => $review)
                    <tr>
                        <td class="rm-mono" style="color: var(--rm-ink-muted); font-size: 0.825rem;">
                            {{ $reviews->firstItem() + $index }}
                        </td>
                        <td class="fw-semibold" style="min-width: 140px;">
                            {{ $review->company->name }}
                        </td>
                        <td style="min-width: 130px;">
                            <div class="fw-medium">{{ $review->user->name }}</div>
                            <span class="rm-author-role">{{ ucfirst($review->user->role) }}</span>
                        </td>
                        <td>
                            <span class="rm-rating-pill rm-mono">
                                {{ $review->rating_overall }}<span>/5</span>
                            </span>
                        </td>
                        <td style="min-width: 240px; max-width: 340px;">
                            <div class="fw-semibold mb-1">{{ $review->title }}</div>
                            <p class="mb-0" style="color: var(--rm-ink-muted); font-size: 0.84rem; line-height: 1.5;">
                                {{ Str::limit($review->content, 100) }}
                            </p>
                        </td>
                        <td class="rm-mono text-nowrap" style="color: var(--rm-ink-muted); font-size: 0.8rem;">
                            {{ $review->created_at?->format('d M Y') }}
                        </td>
                        <td>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                  onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rm-delete-btn">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 px-4" style="color: var(--rm-ink-muted);">
                            @if (request()->filled('search'))
                                Tidak ada ulasan yang cocok dengan kata kunci "{{ request('search') }}".
                            @else
                                Belum ada data ulasan untuk dimoderasi.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($reviews->hasPages())
    <div class="mt-4 pt-2">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection