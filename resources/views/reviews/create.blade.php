@extends('layouts.app')

@section('title', 'Tulis Ulasan Magang')

@push('styles')
<style>
    .rm-form-wrap {
        width: 100%;
    }

    .rm-back-link {
        display: inline-block;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--rm-ink-muted);
        text-decoration: none;
        margin-bottom: 1rem;
    }

    .rm-back-link:hover {
        color: var(--rm-ink);
    }

    .rm-rating-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.5rem;
    }

    .rm-rating-option {
        position: relative;
        margin: 0;
    }

    .rm-rating-option input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .rm-rating-label {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        height: 100%;
        gap: 0.15rem;
        padding: 0.65rem 0.75rem;
        background-color: var(--rm-surface);
        border: 1px solid var(--rm-border-strong);
        border-radius: var(--rm-radius-sm);
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .rm-rating-label:hover {
        border-color: var(--rm-ink);
    }

    .rm-rating-option input:checked + .rm-rating-label {
        border-color: var(--rm-accent);
        background-color: var(--rm-accent-soft);
    }

    .rm-rating-option input:focus-visible + .rm-rating-label {
        outline: 2px solid var(--rm-ink);
        outline-offset: 2px;
    }

    .rm-rating-num {
        font-size: 1rem;
        font-weight: 600;
        color: var(--rm-ink);
        line-height: 1.1;
    }

    .rm-rating-option input:checked + .rm-rating-label .rm-rating-num {
        color: var(--rm-accent);
    }

    .rm-rating-text {
        font-size: 0.76rem;
        color: var(--rm-ink-muted);
        line-height: 1.2;
    }

    @media (max-width: 575.98px) {
        .rm-rating-grid {
            grid-template-columns: repeat(5, 1fr);
        }

        .rm-rating-label {
            align-items: center;
            padding: 0.6rem 0.25rem;
            text-align: center;
        }

        .rm-rating-text {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="rm-form-wrap">
    <a href="{{ route('reviews.index') }}" class="rm-back-link">&larr; Kembali ke daftar ulasan</a>

    <header class="mb-4">
        <h1 class="h2 fw-bold mb-1">Tulis Ulasan Magang</h1>
        <p class="mb-0" style="color: var(--rm-ink-muted);">
            Bagikan pengalaman nyatamu selama magang agar membantu mahasiswa lain memilih tempat magang yang tepat.
        </p>
    </header>

    <div class="rm-card p-4 p-md-4">
        <form action="{{ route('reviews.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="company_id" class="form-label">Perusahaan</label>
                <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
                    <option value="">Pilih perusahaan tempat magang</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }} ({{ $company->city }})
                        </option>
                    @endforeach
                </select>
                @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="form-text mt-1">
                    Perusahaan tempatmu magang belum ada di daftar?
                    <a href="{{ route('companies.create') }}" class="fw-semibold text-decoration-none" style="color: var(--rm-accent);">Ajukan profil perusahaan baru</a>.
                </div>
            </div>

            @php
                $ratingLabels = [
                    1 => 'Sangat kurang',
                    2 => 'Kurang',
                    3 => 'Cukup',
                    4 => 'Baik',
                    5 => 'Sangat baik',
                ];
                $selectedRating = (int) old('rating_overall', 5);
            @endphp
            <div class="mb-4">
                <label class="form-label d-block">Penilaian Keseluruhan</label>
                <div class="rm-rating-grid" role="radiogroup" aria-label="Penilaian Keseluruhan 1 sampai 5">
                    @foreach ($ratingLabels as $value => $label)
                        <div class="rm-rating-option">
                            <input type="radio"
                                   id="rating_{{ $value }}"
                                   name="rating_overall"
                                   value="{{ $value }}"
                                   {{ $selectedRating === $value ? 'checked' : '' }}
                                   required>
                            <label for="rating_{{ $value }}" class="rm-rating-label">
                                <span class="rm-rating-num rm-mono">{{ $value }}/5</span>
                                <span class="rm-rating-text">{{ $label }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>
                @error('rating_overall') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="title" class="form-label">Judul Ulasan</label>
                <input type="text"
                       id="title"
                       name="title"
                       maxlength="150"
                       value="{{ old('title') }}"
                       class="form-control @error('title') is-invalid @enderror"
                       placeholder="Contoh: Mentoring tim engineering sangat terstruktur"
                       required>
                <div class="form-text">Ringkas poin utama pengalamanmu dalam satu kalimat (maks. 150 karakter).</div>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label for="content" class="form-label">Isi Ulasan</label>
                <textarea id="content"
                          name="content"
                          rows="5"
                          class="form-control @error('content') is-invalid @enderror"
                          placeholder="Ceritakan proses wawancara, tugas harian, budaya tim, bimbingan mentor, atau fasilitas yang didapat..."
                          required>{{ old('content') }}</textarea>
                <div class="form-text">Minimal 20 karakter. Tulis secara objektif dan spesifik.</div>
                @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 pt-2 border-top" style="border-color: var(--rm-surface-subtle) !important;">
                <button type="submit" class="btn btn-rm-primary">Simpan Ulasan</button>
                <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection