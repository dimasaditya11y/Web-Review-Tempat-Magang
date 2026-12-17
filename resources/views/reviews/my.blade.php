@extends('layouts.app')

@section('title', 'Ulasan Saya')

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

    .rm-status-tag {
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.15rem 0.55rem;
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
        margin-bottom: 1rem;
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
        <h1 class="rm-page-title">Ulasan Saya</h1>
        <p class="rm-page-desc">
            Riwayat semua ulasan pengalaman magang yang pernah kamu kirim beserta status verifikasinya ({{ $reviews->total() }} ulasan).
        </p>
    </div>
    <div>
        <a href="{{ route('reviews.create') }}" class="btn btn-rm-primary text-nowrap">Tulis Ulasan</a>
    </div>
</header>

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
                        <span class="rm-status-tag rm-status-{{ $review->status ?? 'pending' }}">
                            {{ $review->statusLabel() }}
                        </span>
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

            @if ($review->status === \App\Models\Review::STATUS_REJECTED && $review->rejection_reason)
                <div class="p-3 rounded mb-3 small" style="background-color: var(--rm-danger-soft); border: 1px solid #FECACA; color: var(--rm-danger);">
                    <strong>Alasan penolakan Admin:</strong> {{ $review->rejection_reason }}
                </div>
            @endif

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
                    @if ($review->proof_path)
                        <span>&middot;</span>
                        <a href="{{ asset('storage/' . $review->proof_path) }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-medium" style="color: var(--rm-accent);">
                            Bukti Magang &#8599;
                        </a>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-1">
                    <a href="{{ route('reviews.edit', $review) }}" class="rm-action-link">Edit</a>
                    <form action="{{ route('reviews.destroy', $review) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rm-action-link is-danger">Hapus</button>
                    </form>
                </div>
            </footer>
        </article>
    @empty
        <div class="rm-card p-4 p-md-5">
            <h2 class="h5 fw-bold mb-2">Kamu belum menulis ulasan magang</h2>
            <p class="mb-3" style="color: var(--rm-ink-muted); max-width: 48ch;">
                Bagikan pengalaman magangmu agar membantu mahasiswa lain mendapatkan gambaran nyata sebelum melamar.
            </p>
            <a href="{{ route('reviews.create') }}" class="btn btn-rm-primary">Tulis Ulasan Pertama</a>
        </div>
    @endforelse
</div>

@if ($reviews->hasPages())
    <div class="mt-4 pt-2">
        {{ $reviews->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
