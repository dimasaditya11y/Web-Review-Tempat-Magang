@extends('layouts.app')

@section('title', $company->name . ' - Profil Perusahaan')

@section('content')
<div class="mb-3">
    <a href="{{ route('companies.index') }}" class="btn btn-sm btn-rm-ghost">&larr; Kembali ke Daftar Perusahaan</a>
</div>

{{-- Kartu Detail Perusahaan --}}
<div class="rm-card p-4 p-md-5 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                @if ($company->category)
                    <span class="badge rounded-pill" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink); font-weight: 500;">
                        {{ $company->category->name }}
                    </span>
                @endif
                <span class="text-muted small">{{ $company->city }}</span>
            </div>
            <h1 class="h2 fw-bold mb-2">{{ $company->name }}</h1>

            @if ($company->website)
                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="small text-decoration-none">
                    {{ $company->website }} &#8599;
                </a>
            @endif
        </div>

        <div class="rm-card px-3 py-2 text-md-end" style="background-color: var(--rm-surface-subtle);">
            <div class="small text-muted">Rata-rata Rating</div>
            <div class="h4 fw-bold rm-mono mb-0">
                {{ number_format($company->averageRating(), 1) }}<span class="fs-6 text-muted fw-normal">/5</span>
            </div>
            <div class="small text-muted">Dari {{ $company->reviews->count() }} ulasan</div>
        </div>
    </div>

    <hr style="border-color: var(--rm-border);">

    <h2 class="h6 fw-bold mb-2">Tentang Perusahaan</h2>
    <p class="mb-0" style="color: #2B2A27; white-space: pre-line; max-width: 72ch;">{{ $company->description }}</p>
</div>

{{-- Daftar Ulasan Magang untuk Perusahaan Ini --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h5 fw-bold mb-0">Ulasan Magang di {{ $company->name }} ({{ $company->reviews->count() }})</h2>

    @guest
        <a href="{{ route('login') }}" class="btn btn-sm btn-rm-primary">Tulis Ulasan</a>
    @endguest
    @auth
        @if (!auth()->user()->isAdmin())
            <a href="{{ route('reviews.create') }}" class="btn btn-sm btn-rm-primary">Tulis Ulasan</a>
        @endif
    @endauth
</div>

<div class="d-flex flex-column gap-3">
    @forelse ($company->reviews as $review)
        <article class="rm-card p-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                <h3 class="h6 fw-bold mb-0">{{ $review->title }}</h3>
                <span class="rm-mono fw-semibold">{{ $review->rating_overall }}/5</span>
            </div>
            <p class="mb-3" style="color: #2B2A27; white-space: pre-line;">{{ $review->content }}</p>
            <div class="small text-muted d-flex flex-wrap align-items-center gap-2 pt-2" style="border-top: 1px solid var(--rm-surface-subtle);">
                <span>Oleh <strong class="text-dark">{{ $review->user->name ?? 'Anonim' }}</strong></span>
                @if ($review->user?->role)
                    <span class="badge" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink);">
                        {{ ucfirst($review->user->role) }}
                    </span>
                @endif
                @if ($review->created_at)
                    <span>&middot; {{ $review->created_at->diffForHumans() }}</span>
                @endif
            </div>
        </article>
    @empty
        <div class="rm-card p-4 text-center text-muted">
            Belum ada ulasan magang untuk perusahaan ini.
        </div>
    @endforelse
</div>
@endsection