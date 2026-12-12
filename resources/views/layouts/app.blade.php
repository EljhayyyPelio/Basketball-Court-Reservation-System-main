<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Book a Covered Court') · Court Reservation</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E🏀%3C/text%3E%3C/svg%3E">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --brand: #f97316; --brand-dark: #ea580c; --ink: #0f172a; --muted: #64748b; }
        body { font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: #f6f7fb; color: var(--ink); }
        a { color: var(--brand-dark); }
        .text-brand { color: var(--brand-dark) !important; }

        .app-nav { background: var(--ink); box-shadow: 0 2px 12px rgba(15, 23, 42, .25); }
        .app-nav .navbar-brand { font-weight: 700; letter-spacing: .2px; }
        .app-nav .nav-link { color: rgba(255, 255, 255, .75); font-weight: 500; }
        .app-nav .nav-link:hover, .app-nav .nav-link.active { color: #fff; }
        .app-nav .nav-link.active { box-shadow: inset 0 -3px 0 var(--brand); }

        .card { border: 0; border-radius: 14px; box-shadow: 0 1px 3px rgba(15, 23, 42, .06), 0 4px 14px rgba(15, 23, 42, .05); }
        .card-hover { transition: transform .15s ease, box-shadow .15s ease; }
        .card-hover:hover { transform: translateY(-3px); box-shadow: 0 .75rem 1.5rem rgba(15, 23, 42, .14); }

        .btn-brand { --bs-btn-color: #fff; --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: #c2410c; --bs-btn-active-border-color: #c2410c;
            --bs-btn-disabled-color: #fff; --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand);
            --bs-btn-focus-shadow-rgb: 249, 115, 22; }
        .btn-outline-brand { --bs-btn-color: var(--brand-dark); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-color: #fff; --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-color: #fff; --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-focus-shadow-rgb: 249, 115, 22; }

        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .2); }
        .form-check-input:checked { background-color: var(--brand); border-color: var(--brand); }
        .form-check-input:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(249, 115, 22, .2); }

        .hero { color: #fff; border-radius: 20px;
            background: radial-gradient(circle at 88% 15%, rgba(249, 115, 22, .55), transparent 45%), linear-gradient(135deg, #0f172a, #1e293b); }
        .icon-circle { width: 52px; height: 52px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center;
            background: #fff1e6; color: var(--brand-dark); font-size: 1.5rem; }
        .section-title { font-weight: 700; }

        .table > :not(caption) > * > * { padding: .85rem .9rem; }
        .table thead th { font-size: .74rem; text-transform: uppercase; letter-spacing: .05em; color: var(--muted); font-weight: 600; white-space: nowrap; }
        .badge { font-weight: 600; }

        .sticky-card { position: sticky; top: 90px; }
        footer { color: var(--muted); font-size: .9rem; }

        @@media print {
            .app-nav, footer, .no-print, .alert { display: none !important; }
            body { background: #fff !important; }
            main.container { max-width: 100% !important; padding: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
@php $active = fn ($pattern) => request()->routeIs($pattern) ? 'active' : ''; @endphp
<nav class="navbar navbar-expand-lg navbar-dark app-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🏀 Court Reservation</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @guest
                    <li class="nav-item"><a class="nav-link {{ $active('home') }}" href="{{ route('home') }}">Find a Covered Court</a></li>
                @endguest
                @auth
                    @if(auth()->user()->isClient())
                        <li class="nav-item"><a class="nav-link {{ $active('home') }}" href="{{ route('home') }}">Find a Covered Court</a></li>
                        <li class="nav-item"><a class="nav-link {{ $active('reservations.*') }}" href="{{ route('reservations.index') }}">My Reservations</a></li>
                    @elseif(auth()->user()->isOwner())
                        <li class="nav-item"><a class="nav-link {{ $active('owner.dashboard') }}" href="{{ route('owner.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link {{ $active('owner.courts.*') }}" href="{{ route('owner.courts.index') }}">My Courts</a></li>
                        <li class="nav-item"><a class="nav-link {{ $active('owner.reservations.*') }}" href="{{ route('owner.reservations.index') }}">Reservations</a></li>
                        <li class="nav-item"><a class="nav-link {{ $active('owner.gym.*') }}" href="{{ route('owner.gym.edit') }}">Covered Court Info</a></li>
                    @elseif(auth()->user()->isSuperAdmin())
                        <li class="nav-item"><a class="nav-link {{ $active('admin.gyms.*') }}" href="{{ route('admin.gyms.index') }}">Manage Covered Courts</a></li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center gap-lg-2">
                @auth
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                        $latestNotifications = auth()->user()->notifications()->limit(5)->get();
                    @endphp
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-label="Notifications">
                            <i class="bi bi-bell fs-5"></i>
                            @if($unreadCount > 0)
                                <span class="position-absolute badge rounded-pill bg-danger" style="top: 2px; right: 0; font-size: .65rem;">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 350px; max-width: 92vw;">
                            <li class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                                <strong>Notifications</strong>
                                @if($unreadCount > 0)
                                    <form method="POST" action="{{ route('notifications.readAll') }}">
                                        @csrf
                                        <button class="btn btn-link btn-sm p-0">Mark all as read</button>
                                    </form>
                                @endif
                            </li>
                            @forelse($latestNotifications as $n)
                                <li>
                                    <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                        @csrf
                                        <button class="dropdown-item d-flex gap-2 py-2 {{ $n->read_at ? '' : 'bg-warning-subtle' }}" style="white-space: normal;">
                                            <i class="bi bi-{{ $n->data['icon'] ?? 'bell' }} text-brand mt-1"></i>
                                            <span>
                                                <span class="d-block fw-semibold small">{{ $n->data['title'] ?? 'Notification' }}</span>
                                                <span class="d-block small text-muted">{{ \Illuminate\Support\Str::limit($n->data['message'] ?? '', 80) }}</span>
                                                <span class="d-block text-muted" style="font-size: .72rem;">{{ $n->created_at->diffForHumans() }}</span>
                                            </span>
                                        </button>
                                    </form>
                                </li>
                            @empty
                                <li class="px-3 py-4 text-center text-muted small">No notifications yet.</li>
                            @endforelse
                            <li class="border-top text-center"><a class="dropdown-item small py-2" href="{{ route('notifications.index') }}">View all notifications</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                            @include('partials.avatar', ['user' => auth()->user(), 'size' => 32])
                            <span>{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-circle me-2"></i>My Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link {{ $active('login') }}" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link {{ $active('register') }}" href="{{ route('register') }}">Register</a></li>
                    <li class="nav-item"><a class="btn btn-brand btn-sm ms-lg-2" href="{{ route('register.gym') }}">List your covered court</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="py-4 border-top bg-white">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>🏀 Court Reservation &middot; Book barangay covered courts online</span>
        <span>&copy; {{ date('Y') }}</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
