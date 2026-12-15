@extends('layouts.app')

@section('title', 'Edit Kategori Magang')

@section('content')
<div class="rm-card p-4 p-md-5" style="max-width: 650px; margin: 0 auto;">
    <h3 class="fw-bold mb-1">Edit Kategori</h3>
    <p class="text-muted mb-4">Perbarui informasi bidang magang.</p>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="form-label fw-semibold">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-rm-primary">Perbarui Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-rm-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection