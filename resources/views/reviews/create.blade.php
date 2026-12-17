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

    .rm-form-section {
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        border-top: 1px solid var(--rm-border);
    }

    .rm-form-section-title {
        font-family: 'Bricolage Grotesque', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--rm-ink);
        margin-bottom: 0.2rem;
    }

    .rm-form-section-desc {
        font-size: 0.875rem;
        color: var(--rm-ink-muted);
        margin-bottom: 1.15rem;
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
            Bagikan pengalaman magangmu beserta informasi syarat &amp; kualifikasi serta bukti magang. Ulasan akan ditinjau Admin sebelum ditayangkan.
        </p>
    </header>

    <div class="rm-card p-4 p-md-4">
        <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Bagian 1: Informasi Dasar & Rating --}}
            <div>
                <h2 class="rm-form-section-title">Informasi Umum &amp; Penilaian</h2>
                <p class="rm-form-section-desc">Pilih perusahaan tempat magang dan beri penilaian keseluruhan.</p>

                <div class="mb-3">
                    <label for="company_id" class="form-label">Perusahaan</label>
                    <select id="company_id" name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
                        <option value="">Pilih perusahaan tempat magang</option>
                        @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ (string) old('company_id', $selectedCompanyId ?? '') === (string) $company->id ? 'selected' : '' }}>
                                {{ $company->name }} ({{ $company->city }})
                            </option>
                        @endforeach
                    </select>
                    @error('company_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                <div class="mb-3">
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

                <div class="mb-3">
                    <label for="title" class="form-label">Judul Ulasan</label>
                    <input type="text"
                           id="title"
                           name="title"
                           maxlength="150"
                           value="{{ old('title') }}"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="Mentoring tim engineering sangat terstruktur"
                           required>
                    <div class="form-text">Ringkas poin utama pengalamanmu dalam satu kalimat (maks. 150 karakter).</div>
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-0">
                    <label for="content" class="form-label">Isi Ulasan</label>
                    <textarea id="content"
                              name="content"
                              rows="4"
                              class="form-control @error('content') is-invalid @enderror"
                              placeholder="Tulis pengalaman magangmu — budaya kerja, tugas harian, interview, hingga benefit..."
                              required>{{ old('content') }}</textarea>
                    <div class="form-text">Minimal 20 karakter. Tulis secara objektif dan spesifik.</div>
                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            {{-- Bagian 2: Informasi Syarat & Kualifikasi Magang --}}
            <div class="rm-form-section">
                <h2 class="rm-form-section-title">Informasi Syarat &amp; Kualifikasi Magang</h2>
                <p class="rm-form-section-desc">Bantu pelamar berikutnya memahami posisi, skema kerja, dan persyaratan yang diminta perusahaan.</p>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label for="position" class="form-label">Posisi Magang</label>
                        <input type="text"
                               id="position"
                               name="position"
                               maxlength="120"
                               value="{{ old('position') }}"
                               class="form-control @error('position') is-invalid @enderror"
                               placeholder="Backend Engineer Intern"
                               required>
                        @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="work_scheme" class="form-label">Skema Kerja</label>
                        <select id="work_scheme" name="work_scheme" class="form-select @error('work_scheme') is-invalid @enderror" required>
                            <option value="">Pilih skema kerja</option>
                            @foreach (\App\Models\Review::WORK_SCHEMES as $scheme)
                                <option value="{{ $scheme }}" {{ old('work_scheme') === $scheme ? 'selected' : '' }}>
                                    {{ $scheme }}
                                </option>
                            @endforeach
                        </select>
                        @error('work_scheme') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="academic_requirements" class="form-label">Syarat Akademik</label>
                        <textarea id="academic_requirements"
                                  name="academic_requirements"
                                  rows="2"
                                  class="form-control @error('academic_requirements') is-invalid @enderror"
                                  placeholder="Min. semester 5, jurusan Informatika, IPK 3.0"
                                  required>{{ old('academic_requirements') }}</textarea>
                        @error('academic_requirements') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="required_documents" class="form-label">Dokumen / Portofolio</label>
                        <textarea id="required_documents"
                                  name="required_documents"
                                  rows="2"
                                  class="form-control @error('required_documents') is-invalid @enderror"
                                  placeholder="CV, transkrip nilai, GitHub atau portofolio"
                                  required>{{ old('required_documents') }}</textarea>
                        @error('required_documents') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="hard_skills" class="form-label">Hard Skill yang Dibutuhkan</label>
                        <textarea id="hard_skills"
                                  name="hard_skills"
                                  rows="2"
                                  class="form-control @error('hard_skills') is-invalid @enderror"
                                  placeholder="Laravel, REST API, SQL, Git"
                                  required>{{ old('hard_skills') }}</textarea>
                        @error('hard_skills') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="selection_stages" class="form-label">Tahapan Seleksi</label>
                        <textarea id="selection_stages"
                                  name="selection_stages"
                                  rows="2"
                                  class="form-control @error('selection_stages') is-invalid @enderror"
                                  placeholder="Seleksi CV, tes teknis, interview user, offering"
                                  required>{{ old('selection_stages') }}</textarea>
                        @error('selection_stages') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- Bagian 4: Unggah Bukti Magang --}}
            <div class="rm-form-section">
                <h2 class="rm-form-section-title">Bukti Pengalaman Magang</h2>
                <p class="rm-form-section-desc">
                    Unggah sertifikat magang, ID card magang, atau undangan interview untuk verifikasi keaslian ulasan oleh Admin.
                </p>

                <div class="mb-4">
                    <label for="proof" class="form-label">File Bukti Magang</label>
                    <input type="file"
                           id="proof"
                           name="proof"
                           accept=".jpg,.jpeg,.png,.pdf"
                           class="form-control @error('proof') is-invalid @enderror"
                           required>
                    <div class="form-text">Format yang didukung: JPG, PNG, atau PDF. Ukuran maksimal 2 MB.</div>
                    @error('proof') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top" style="border-color: var(--rm-surface-subtle) !important;">
                <button type="submit" class="btn btn-rm-primary">Kirim Ulasan untuk Verifikasi</button>
                <a href="{{ route('reviews.index') }}" class="btn btn-rm-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
