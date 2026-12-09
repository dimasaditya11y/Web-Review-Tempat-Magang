<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ReviewMagang') — ReviewMagang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --rm-bg: #F6F5F0;
            --rm-surface: #FFFFFF;
            --rm-surface-subtle: #EFEDE6;
            --rm-border: #E2DFD5;
            --rm-border-strong: #C9C4B5;
            --rm-ink: #181816;
            --rm-ink-muted: #5F5D56;
            --rm-accent: #D9480F;
            --rm-accent-hover: #B83A09;
            --rm-accent-soft: #FFF1EB;
            --rm-danger: #B42318;
            --rm-danger-soft: #FEF3F2;
            --rm-success: #166534;
            --rm-success-soft: #F0FDF4;
            --rm-radius: 8px;
            --rm-radius-sm: 6px;
        }

        body {
            background-color: var(--rm-bg);
            color: var(--rm-ink);
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, .rm-heading {
            font-family: 'Bricolage Grotesque', sans-serif;
            letter-spacing: -0.02em;
            color: var(--rm-ink);
        }

        .rm-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .rm-container {
            max-width: 820px;
        }

        /* Navbar */
        .rm-navbar {
            background-color: var(--rm-surface);
            border-bottom: 1px solid var(--rm-border);
            padding: 0.75rem 0;
        }

        .rm-brand {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--rm-ink);
            text-decoration: none;
            letter-spacing: -0.03em;
        }

        .rm-brand:hover {
            color: var(--rm-accent);
        }

        .rm-navbar .nav-link {
            color: var(--rm-ink-muted);
            font-weight: 500;
            font-size: 0.9375rem;
            padding: 0.4rem 0.75rem;
            border-radius: var(--rm-radius-sm);
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .rm-navbar .nav-link:hover,
        .rm-navbar .nav-link.active {
            color: var(--rm-ink);
            background-color: var(--rm-surface-subtle);
        }

        /* Buttons */
        .btn-rm-primary {
            background-color: var(--rm-accent);
            border: 1px solid var(--rm-accent);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.9375rem;
            padding: 0.55rem 1.15rem;
            border-radius: var(--rm-radius-sm);
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-rm-primary:hover,
        .btn-rm-primary:focus {
            background-color: var(--rm-accent-hover);
            border-color: var(--rm-accent-hover);
            color: #FFFFFF;
        }

        .btn-rm-ghost {
            background-color: transparent;
            border: 1px solid var(--rm-border-strong);
            color: var(--rm-ink);
            font-weight: 500;
            font-size: 0.9375rem;
            padding: 0.55rem 1.05rem;
            border-radius: var(--rm-radius-sm);
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-rm-ghost:hover {
            background-color: var(--rm-surface-subtle);
            border-color: var(--rm-ink-muted);
            color: var(--rm-ink);
        }

        /* Surfaces & Cards */
        .rm-card {
            background-color: var(--rm-surface);
            border: 1px solid var(--rm-border);
            border-radius: var(--rm-radius);
        }

        /* Form controls */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--rm-ink);
            margin-bottom: 0.4rem;
        }

        .form-control,
        .form-select {
            background-color: var(--rm-surface);
            border: 1px solid var(--rm-border-strong);
            border-radius: var(--rm-radius-sm);
            color: var(--rm-ink);
            padding: 0.6rem 0.8rem;
            font-size: 0.95rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rm-ink);
            box-shadow: 0 0 0 3px rgba(24, 24, 22, 0.08);
        }

        .form-text {
            color: var(--rm-ink-muted);
            font-size: 0.84rem;
        }

        /* Alerts */
        .rm-alert {
            border-radius: var(--rm-radius-sm);
            padding: 0.85rem 2.75rem 0.85rem 1rem;
            font-size: 0.9375rem;
            border: 1px solid transparent;
        }

        .rm-alert .btn-close {
            top: 50%;
            right: 0.75rem;
            transform: translateY(-50%);
            padding: 0.5rem;
        }

        .rm-alert-success {
            background-color: var(--rm-success-soft);
            border-color: #BBF7D0;
            color: var(--rm-success);
        }

        .rm-alert-danger {
            background-color: var(--rm-danger-soft);
            border-color: #FECACA;
            color: var(--rm-danger);
        }

        /* Pagination override */
        .pagination {
            gap: 0.25rem;
        }

        .page-link {
            color: var(--rm-ink);
            background-color: var(--rm-surface);
            border: 1px solid var(--rm-border);
            border-radius: var(--rm-radius-sm) !important;
            font-size: 0.9rem;
            padding: 0.45rem 0.8rem;
        }

        .page-link:hover {
            color: var(--rm-ink);
            background-color: var(--rm-surface-subtle);
            border-color: var(--rm-border-strong);
        }

        .page-item.active .page-link {
            background-color: var(--rm-ink);
            border-color: var(--rm-ink);
            color: #FFFFFF;
        }

        .page-item.disabled .page-link {
            color: var(--rm-ink-muted);
            background-color: var(--rm-bg);
            border-color: var(--rm-border);
        }

        /* Footer */
        .rm-footer {
            border-top: 1px solid var(--rm-border);
            color: var(--rm-ink-muted);
            font-size: 0.875rem;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg rm-navbar">
        <div class="container rm-container">
            <a class="rm-brand me-4" href="{{ url('/') }}">ReviewMagang</a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reviews.*') ? 'active' : '' }}" href="{{ route('reviews.index') }}">Ulasan Magang</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="#">Ulasan Saya</a>
                        </li>
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="#">Panel Admin</a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    @guest
                        @if (Route::has('login'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                            </li>
                        @endif
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="btn btn-rm-ghost btn-sm ms-lg-1" href="{{ route('register') }}">Daftar</a>
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border" style="border-color: var(--rm-border) !important;">
                                @if (Route::has('logout'))
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">Keluar</button>
                                        </form>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="container rm-container my-4 my-md-5 flex-grow-1">
        @if (session('success'))
            <div class="alert rm-alert rm-alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert rm-alert rm-alert-danger alert-dismissible fade show mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="rm-footer py-4 mt-auto">
        <div class="container rm-container d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <span>&copy; {{ date('Y') }} ReviewMagang</span>
            <span>Catatan pengalaman magang mahasiswa Indonesia</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>