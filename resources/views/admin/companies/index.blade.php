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
        <div class="col-md-5">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama perusahaan atau kota...">
        </div>
        <div class="col-sm-6 col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-sm-6 col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-rm-primary flex-grow-1">Filter</button>
            <a href="{{ route('admin.companies.index') }}" class="btn btn-rm-ghost">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Nama Perusahaan</th>
                    <th>Kategori</th>
                    <th>Kota</th>
                    <th>Website</th>
                    <th class="text-center">Ulasan</th>
                    <th class="text-end" style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($companies as $index => $company)
                    <tr>
                        <td>{{ $companies->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $company->name }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($company->description, 55) }}</small>
                        </td>
                        <td>
                            <span class="badge" style="background-color: var(--rm-surface-subtle); color: var(--rm-ink);">
                                {{ $company->category->name ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $company->city }}</td>
                        <td>
                            @if ($company->website)
                                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="small">
                                    Kunjungi &#8599;
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $company->reviews_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('companies.show', $company) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.companies.destroy', $company) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus perusahaan {{ $company->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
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