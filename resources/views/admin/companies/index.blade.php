@extends('layouts.app')

@section('title', 'Kelola Data Perusahaan')

@section('content')
<div class="rm-card p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Kelola Data Perusahaan</h1>
            <p class="text-muted mb-0">Tinjau pengajuan profil perusahaan baru, perbarui informasi, atau hapus data perusahaan.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-rm-ghost">Kembali</a>
            <a href="{{ route('admin.companies.create') }}" class="btn btn-rm-primary">+ Tambah Perusahaan</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Filter Admin --}}
    <form method="GET" action="{{ route('admin.companies.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama perusahaan atau kota...">
        </div>
        <div class="col-md-6">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                    Menunggu Verifikasi ({{ $pendingCount ?? 0 }})
                </option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>
                    Terverifikasi
                </option>
            </select>
        </div>
        <div class="col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-rm-primary flex-grow-1">Terapkan Filter</button>
            <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-ghost text-nowrap">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Kategori</th>
                    <th>Kota</th>
                    <th>Status</th>
                    <th class="text-center">Ulasan</th>
                    <th class="text-end" style="width: 260px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $index => $company)
                    <tr>
                        <td>{{ $companies->firstItem() + $index }}</td>
                        <td class="fw-semibold">{{ $company->name }}</td>
                        <td>
                            <span class="badge" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink);">
                                {{ $company->category->name ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $company->city }}</td>
                        <td>
                            @if ($company->is_verified)
                                <span class="badge" style="background-color: var(--rm-success-soft); color: var(--rm-success); border: 1px solid #BBF7D0; font-weight: 500;">
                                    Terverifikasi
                                </span>
                            @else
                                <span class="badge" style="background-color: #FEF9C3; color: #854D0E; border: 1px solid #FDE047; font-weight: 500;">
                                    Menunggu Verifikasi
                                </span>
                            @endif
                        </td>
                        <td class="text-center">{{ $company->reviews_count }}</td>
                        <td class="text-end text-nowrap">
                            @if (! $company->is_verified)
                                <form action="{{ route('admin.companies.verify', $company) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Verifikasi perusahaan {{ $company->name }} agar tampil di katalog publik?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
                                </form>
                            @endif
                            <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-rm-ghost">Lihat</a>
                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm btn-rm-ghost">Edit</a>
                            <form action="{{ route('admin.companies.destroy', $company) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus perusahaan {{ $company->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-rm-danger-ghost">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data perusahaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($companies->hasPages())
        <div class="mt-3">
            {{ $companies->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection