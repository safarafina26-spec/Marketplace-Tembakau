<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TEMBAKAU MADURA — Platform Digital Jual Beli Tembakau Madura')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --tm-green: #1B4332;
            --tm-green-dark: #122D21;
            --tm-green-soft: #2D6A4F;
            --tm-cream: #F8F5EE;
            --tm-gold: #D4AF37;
            --tm-gold-dark: #B59024;
            --tm-white: #FFFFFF;
            --tm-border: #E5DFD3;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--tm-cream);
            color: #1F2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-tm {
            background-color: var(--tm-green);
            border-bottom: 3px solid var(--tm-gold);
        }
        .navbar-tm .navbar-brand {
            color: var(--tm-white);
            font-weight: 700;
            letter-spacing: 0.4px;
        }
        .navbar-tm .nav-link {
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
        }
        .navbar-tm .nav-link:hover,
        .navbar-tm .nav-link.active {
            color: var(--tm-gold);
        }
        .btn-tm-primary {
            background-color: var(--tm-green);
            border-color: var(--tm-green);
            color: var(--tm-white);
            font-weight: 600;
        }
        .btn-tm-primary:hover {
            background-color: var(--tm-green-dark);
            border-color: var(--tm-green-dark);
            color: var(--tm-white);
        }
        .btn-tm-gold {
            background-color: var(--tm-gold);
            border-color: var(--tm-gold);
            color: #1B241E;
            font-weight: 600;
        }
        .btn-tm-gold:hover {
            background-color: var(--tm-gold-dark);
            border-color: var(--tm-gold-dark);
            color: #111827;
        }
        .card-tm {
            background-color: var(--tm-white);
            border: 1px solid var(--tm-border);
            border-radius: 14px;
            box-shadow: 0 4px 18px rgba(27, 67, 50, 0.05);
        }
        .badge-gold {
            background-color: rgba(212, 175, 55, 0.18);
            color: #7D5E0D;
            border: 1px solid rgba(212, 175, 55, 0.45);
        }
        .text-tm-green { color: var(--tm-green) !important; }
        .text-tm-gold { color: var(--tm-gold) !important; }
        .bg-tm-green { background-color: var(--tm-green) !important; }
        footer.footer-tm {
            background-color: var(--tm-green-dark);
            color: rgba(255, 255, 255, 0.85);
            margin-top: auto;
            border-top: 3px solid var(--tm-gold);
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-tm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="rounded-circle bg-white text-tm-green d-inline-flex align-items-center justify-content-center" style="width:34px;height:34px;">
                    <i class="bi bi-leaf-fill"></i>
                </span>
                <span>TEMBAKAU MADURA</span>
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    @if(Route::has('marketplace.index'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('marketplace.*') ? 'active' : '' }}" href="{{ route('marketplace.index') }}">Marketplace</a>
                    </li>
                    @endif
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">Dashboard</a>
                        </li>
                        @if(Route::has('offers.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('offers.*') ? 'active' : '' }}" href="{{ route('offers.index') }}">Penawaran</a>
                        </li>
                        @endif
                        @if(Route::has('negotiations.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('negotiations.*') ? 'active' : '' }}" href="{{ route('negotiations.index') }}">Negosiasi</a>
                        </li>
                        @endif
                        @if(Route::has('orders.index'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Pesanan</a>
                        </li>
                        @endif
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-tm-gold btn-sm px-3">Daftar</a>
                    @else
                        @if(Route::has('notifications.index'))
                        <a href="{{ route('notifications.index') }}" class="btn btn-outline-light btn-sm position-relative" title="Notifikasi">
                            <i class="bi bi-bell"></i>
                            @php $unreadCount = auth()->user()->appNotifications()->whereNull('read_at')->count(); @endphp
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        @endif
                        <div class="dropdown">
                            <button class="btn btn-tm-gold btn-sm dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ Str::limit(auth()->user()->name, 18) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                                    <span class="badge badge-gold small">{{ auth()->user()->roleLabel() }}</span>
                                </li>
                                @if(Route::has('profile.edit'))
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear me-2"></i>Profil Saya</a></li>
                                @endif
                                @if(Route::has('transactions.index'))
                                <li><a class="dropdown-item" href="{{ route('transactions.index') }}"><i class="bi bi-receipt me-2"></i>Riwayat Transaksi</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4 flex-grow-1">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Periksa kembali input Anda:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="footer-tm py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <div>
                <strong class="text-tm-gold">TEMBAKAU MADURA</strong> — Platform Digital Jual Beli Tembakau Madura
            </div>
            <div class="small opacity-75">
                Kabupaten Pamekasan, Jawa Timur &copy; {{ date('Y') }}
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
