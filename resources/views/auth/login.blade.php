@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="mx-auto py-3 py-md-4" style="max-width: 460px;">
    <div class="rm-card p-4 p-md-5">
        <header class="mb-4">
            <h1 class="h3 fw-bold mb-0">Masuk ke ReviewMagang</h1>
        </header>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="nama@kampus.ac.id"
                       required
                       autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password"
                       name="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Masukkan password"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox"
                       name="remember"
                       id="remember"
                       class="form-check-input">
                <label for="remember" class="form-check-label small" style="color: var(--rm-ink-muted);">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-rm-primary w-100">Login</button>
        </form>

        <div class="mt-4 pt-3 text-center small border-top" style="border-color: var(--rm-surface-subtle) !important; color: var(--rm-ink-muted);">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: var(--rm-accent);">
                Daftar sekarang
            </a>
        </div>
    </div>
</div>
@endsection
