@extends('layouts.app')

@section('title', 'Edit & Verifikasi Perusahaan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="rm-card p-4 p-md-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 fw-bold mb-1">Edit & Verifikasi Data Perusahaan</h1>
                    <p class="text-muted mb-0">Periksa kelengkapan informasi profil perusahaan sebelum menyimpan pembaruan.</p>
                </div>
                <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-ghost">Kembali</a>
            </div>

            <form action="{{ route('admin.companies.update', $company) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $company->name) }}"
                           class="form-control @error('name') is-invalid @enderror">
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
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $company->category_id) === (string) $category->id ? 'selected' : '' }}>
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
                               value="{{ old('city', $company->city) }}"
                               class="form-control @error('city') is-invalid @enderror">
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
                           value="{{ old('website', $company->website) }}"
                           class="form-control @error('website') is-invalid @enderror"
                           placeholder="https://www.perusahaan.com">
                    @error('website')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="form-label fw-semibold">Deskripsi Perusahaan <span class="text-danger">*</span></label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description', $company->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4 p-3 rounded" style="background-color: var(--rm-surface-subtle); border: 1px solid var(--rm-border);">
                    <div class="form-check mb-0">
                        <input type="hidden" name="is_verified" value="0">
                        <input class="form-check-input"
                               type="checkbox"
                               value="1"
                               id="is_verified"
                               name="is_verified"
                               {{ old('is_verified', $company->is_verified) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_verified">
                            Verifikasi perusahaan ini agar tampil di katalog publik
                        </label>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-ghost">Batal</a>
                    <button type="submit" class="btn btn-rm-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection