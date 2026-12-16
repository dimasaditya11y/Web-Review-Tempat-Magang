@extends('layouts.app')

@section('title', 'Ajukan Profil Perusahaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="rm-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Ajukan Profil Perusahaan Baru</h1>
                    <p class="text-muted mb-0">Lengkapi informasi perusahaan tempat magang agar dapat diulas oleh mahasiswa lain.</p>
                </div>
                <a href="{{ route('companies.index') }}" class="btn btn-rm-ghost">Kembali</a>
            </div>

            <form action="{{ route('companies.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Contoh: PT Teknologi Nusantara Indonesia">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="category_id" class="form-label fw-semibold">Kategori Bidang <span class="text-danger">*</span></label>
                        <select id="category_id"
                                name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="city" class="form-label fw-semibold">Kota Lokasi <span class="text-danger">*</span></label>
                        <input type="text"
                               id="city"
                               name="city"
                               value="{{ old('city') }}"
                               class="form-control @error('city') is-invalid @enderror"
                               placeholder="Contoh: Jakarta Selatan">
                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="website" class="form-label fw-semibold">Website Resmi <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="url"
                           id="website"
                           name="website"
                           value="{{ old('website') }}"
                           class="form-control @error('website') is-invalid @enderror"
                           placeholder="https://www.perusahaan.co.id">
                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Deskripsi Singkat Perusahaan <span class="text-danger">*</span></label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror"
                              placeholder="Jelaskan profil singkat perusahaan, bidang usaha, atau divisi magang yang tersedia (minimal 15 karakter)...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('companies.index') }}" class="btn btn-rm-ghost">Batal</a>
                    <button type="submit" class="btn btn-rm-primary">Kirim Pengajuan Perusahaan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection