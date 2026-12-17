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
        max-width: 58ch;
        margin-bottom: 0;
    }

    .rm-stat-card {
        padding: 1rem 1.15rem;
        height: 100%;
    }

    .rm-stat-label {
        font-size: 0.825rem;
        color: var(--rm-ink-muted);
        margin-bottom: 0.3rem;
    }

    .rm-stat-value {
        font-size: 1.45rem;
        font-weight: 600;
        color: var(--rm-ink);
        line-height: 1.1;
    }

    .rm-stat-value span {
        font-size: 0.9rem;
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

    .rm-search-card .form-select {
        padding: 0.5rem 2.25rem 0.5rem 0.75rem;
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

    .rm-mod-card {
        padding: 1.35rem;
    }

    .rm-mod-card.is-pending {
        border-left: 3px solid #D97706;
    }

    .rm-status-tag {
        display: inline-block;
        font-size: 0.76rem;
        font-weight: 600;
        padding: 0.14rem 0.55rem;
        border-radius: 4px;
        border: 1px solid transparent;
    }

    .rm-status-approved {
        background-color: var(--rm-success-soft);
        border-color: #BBF7D0;
        color: var(--rm-success);
    }

    .rm-status-pending {
        background-color: #FEF9C3;
        border-color: #FDE047;
        color: #854D0E;
    }

    .rm-status-rejected {
        background-color: var(--rm-danger-soft);
        border-color: #FECACA;
        color: var(--rm-danger);
    }

    .rm-author-role {
        display: inline-block;
        background-color: var(--rm-surface-subtle);
        color: var(--rm-ink);
        font-weight: 500;
        padding: 0.1rem 0.45rem;
        border-radius: 4px;
        font-size: 0.75rem;
    }

    .rm-btn-approve {
        background-color: var(--rm-success);
        border: 1px solid var(--rm-success);
        color: #FFFFFF;
        font-size: 0.825rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: var(--rm-radius-sm);
    }

    .rm-btn-approve:hover {
        background-color: #14532D;
        border-color: #14532D;
        color: #FFFFFF;
    }

    .rm-btn-reject {
        background-color: transparent;
        border: 1px solid var(--rm-border-strong);
        color: #92400E;
        font-size: 0.825rem;
        font-weight: 500;
        padding: 0.35rem 0.75rem;
        border-radius: var(--rm-radius-sm);
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .rm-btn-reject:hover {
        background-color: #FEF9C3;
        border-color: #EAB308;
    }

    .rm-delete-btn {
        background: transparent;
        border: 1px solid var(--rm-border-strong);
        color: var(--rm-danger);
        font-size: 0.825rem;
        font-weight: 500;
        padding: 0.35rem 0.75rem;
        border-radius: var(--rm-radius-sm);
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
            Verifikasi bukti magang dan tinjau ulasan yang masuk.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-rm-ghost text-nowrap">Dashboard Admin</a>
        <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost text-nowrap">Halaman Publik</a>
    </div>
</header>

{{-- Ringkasan Moderasi --}}
<section class="row g-3 mb-4" aria-label="Ringkasan moderasi">
    <div class="col-6 col-md-3">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Menunggu verifikasi</div>
            <div class="rm-stat-value rm-mono" style="color: #854D0E;">{{ $stats['pending_reviews'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Ulasan disetujui</div>
            <div class="rm-stat-value rm-mono" style="color: var(--rm-success);">{{ $stats['approved_reviews'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Ulasan ditolak</div>
            <div class="rm-stat-value rm-mono" style="color: var(--rm-danger);">{{ $stats['rejected_reviews'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="rm-card rm-stat-card">
            <div class="rm-stat-label">Rata-rata terverifikasi</div>
            <div class="rm-stat-value rm-mono">
                {{ number_format($stats['average_rating'], 1) }}<span>/5</span>
            </div>
        </div>
    </div>
</section>

{{-- Filter & Pencarian Moderasi --}}
<form method="GET" action="{{ route('admin.reviews.index') }}" class="rm-card rm-search-card">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari judul, posisi, penulis, atau perusahaan..."
                   aria-label="Cari ulasan untuk moderasi">
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="status" class="form-select" aria-label="Filter status moderasi">
                <option value="">Semua Status ({{ $stats['total_reviews'] }})</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Menunggu Verifikasi ({{ $stats['pending_reviews'] }})
                </option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                    Disetujui ({{ $stats['approved_reviews'] }})
                </option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                    Ditolak ({{ $stats['rejected_reviews'] }})
                </option>
            </select>
        </div>
        <div class="col-sm-6 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-rm-dark flex-grow-1">Filter</button>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-rm-ghost">Reset</a>
        </div>
    </div>
</form>

{{-- Daftar Ulasan untuk Moderasi --}}
<div class="d-flex flex-column gap-3">
    @forelse ($reviews as $review)
        <article class="rm-card rm-mod-card {{ $review->status === \App\Models\Review::STATUS_PENDING ? 'is-pending' : '' }}">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 small mb-2" style="color: var(--rm-ink-muted);">
                        <strong style="color: var(--rm-ink);">{{ $review->company->name }}</strong>
                        <span>&middot;</span>
                        <span>{{ $review->user->name }}</span>
                        <span class="rm-author-role">{{ ucfirst($review->user->role) }}</span>
                        <span class="rm-status-tag rm-status-{{ $review->status ?? 'pending' }}">
                            {{ $review->statusLabel() }}
                        </span>
                    </div>
                    <h2 class="h5 fw-bold mb-0">{{ $review->title }}</h2>
                </div>

                <div class="text-sm-end flex-shrink-0">
                    <div class="rm-mono fw-semibold">
                        {{ $review->rating_overall }}<span style="color: var(--rm-ink-muted); font-weight: 500; font-size: 0.85rem;">/5</span>
                    </div>
                    @if ($review->created_at)
                        <div class="rm-mono" style="color: var(--rm-ink-muted); font-size: 0.78rem;">
                            {{ $review->created_at->format('d M Y') }}
                        </div>
                    @endif
                </div>
            </div>

            <p class="small mb-3" style="color: #2B2A27; white-space: pre-line;">{{ $review->content }}</p>

            @include('reviews._details', ['review' => $review])

            @if ($review->status === \App\Models\Review::STATUS_REJECTED && $review->rejection_reason)
                <div class="p-2 px-3 rounded mb-3 small" style="background-color: var(--rm-danger-soft); border: 1px solid #FECACA; color: var(--rm-danger);">
                    <strong>Alasan ditolak:</strong> {{ $review->rejection_reason }}
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top" style="border-color: var(--rm-surface-subtle) !important;">
                <div>
                    @if ($review->proof_path)
                        <a href="{{ asset('storage/' . $review->proof_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-rm-ghost">
                            Lihat Bukti Magang &#8599;
                        </a>
                    @else
                        <span class="small" style="color: var(--rm-ink-muted);">Tidak ada file bukti terunggah</span>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    @if ($review->status !== \App\Models\Review::STATUS_APPROVED)
                        <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rm-btn-approve">Setujui</button>
                        </form>
                    @endif

                    @if ($review->status !== \App\Models\Review::STATUS_REJECTED)
                        <button type="button"
                                class="rm-btn-reject"
                                data-bs-toggle="collapse"
                                data-bs-target="#rejectForm{{ $review->id }}"
                                aria-expanded="false"
                                aria-controls="rejectForm{{ $review->id }}">
                            Tolak
                        </button>
                    @endif

                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Hapus ulasan ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rm-delete-btn">Hapus</button>
                    </form>
                </div>
            </div>

            @if ($review->status !== \App\Models\Review::STATUS_REJECTED)
                <div class="collapse mt-3" id="rejectForm{{ $review->id }}">
                    <form action="{{ route('admin.reviews.reject', $review) }}" method="POST"
                          class="p-3 rounded"
                          style="background-color: var(--rm-surface-subtle); border: 1px solid var(--rm-border);">
                        @csrf
                        @method('PATCH')
                        <label for="reason_{{ $review->id }}" class="form-label small mb-1">
                            Alasan Penolakan (Opsional, ditampilkan ke penulis ulasan)
                        </label>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                            <input type="text"
                                   id="reason_{{ $review->id }}"
                                   name="rejection_reason"
                                   maxlength="500"
                                   class="form-control form-control-sm"
                                   placeholder="Contoh: Bukti magang tidak terbaca atau tidak sesuai perusahaan.">
                            <button type="submit" class="btn btn-sm btn-danger text-nowrap">Konfirmasi Tolak</button>
                        </div>
                    </form>
                </div>
            @endif
        </article>
    @empty
        <div class="rm-card p-4 p-md-5" style="color: var(--rm-ink-muted);">
            @if (request()->anyFilled(['search', 'status']))
                Tidak ada ulasan yang cocok dengan filter moderasi saat ini.
            @else
                Belum ada data ulasan untuk dimoderasi.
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
