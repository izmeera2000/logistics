<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') · MBL Logistics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/vendors/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/vendors/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('easyadmin/content/demo/EasyAdmin/assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body>
<header class="header">
    <div class="header-left">
        <a href="{{ route('dashboard') }}" class="header-logo">
            <i class="bi bi-box-seam brand-icon"></i>
            <span>MBL Logistics</span>
        </a>
        <button class="sidebar-toggle" type="button" title="Toggle sidebar" aria-label="Toggle sidebar">
            <i class="bi bi-list"></i>
        </button>
    </div>

    @can('view shipments')
        <div class="header-search">
            <form class="search-form collapsed" action="{{ route('shipments.index') }}" method="GET">
                <button class="search-toggle-btn" type="button" aria-label="Search shipments"><i class="bi bi-search"></i></button>
                <input type="search" name="search" placeholder="Search shipments..." autocomplete="off">
            </form>
        </div>
    @endcan

    <div class="header-right">
        <div class="header-actions-desktop">
            <button class="header-action theme-toggle" type="button" title="Toggle theme" aria-label="Toggle theme">
                <i class="bi bi-moon icon-dark"></i>
                <i class="bi bi-sun icon-light"></i>
            </button>
            <div class="header-action dropdown user-dropdown">
                <button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Open account menu">
                    <span class="account-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li class="dropdown-header account-dropdown-header">
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->email }}</span>
                        <small>{{ auth()->user()->getRoleNames()->first() ?? 'Team member' }}</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item dropdown-item-danger" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Sign out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
        <div class="header-actions-mobile">
            <button class="header-action theme-toggle" type="button" title="Toggle theme" aria-label="Toggle theme">
                <i class="bi bi-moon icon-dark"></i>
                <i class="bi bi-sun icon-light"></i>
            </button>
        </div>
    </div>
</header>

<aside class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="sidebar-logo">
            <i class="bi bi-box-seam brand-icon"></i>
            <span class="sidebar-logo-text">
                <span class="sidebar-logo-name">MBL Logistics</span>
                <span class="sidebar-logo-tagline">Operations</span>
            </span>
        </a>
        <button class="sidebar-close" type="button" aria-label="Close sidebar"><i class="bi bi-x-lg"></i></button>
    </div>

    <nav class="sidebar-nav" aria-label="Main navigation">
        <ul class="nav-menu">
            <li class="nav-heading"><span>Workspace</span></li>
            @can('view dashboard')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}" data-tooltip="Overview">
                        <i class="bi bi-grid-1x2"></i><span>Overview</span>
                    </a>
                </li>
            @endcan
            @can('view shipments')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('shipments.*') ? 'active' : '' }}" href="{{ route('shipments.index') }}" data-tooltip="Shipments">
                        <i class="bi bi-truck"></i><span>Shipments</span>
                    </a>
                </li>
            @endcan
            @can('view invoices')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}" href="{{ route('invoices.index') }}" data-tooltip="Invoices">
                        <i class="bi bi-receipt"></i><span>Invoices</span>
                    </a>
                </li>
            @endcan
            @can('manage users')
                <li class="nav-heading"><span>Administration</span></li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}" data-tooltip="Users and roles">
                        <i class="bi bi-people"></i><span>Users &amp; roles</span>
                    </a>
                </li>
            @endcan
        </ul>
    </nav>
</aside>
<div class="sidebar-overlay"></div>

<main class="main">
    <div class="main-content">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @yield('content')
    </div>
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-copyright">© {{ now()->year }} <a href="{{ route('dashboard') }}">MBL Logistics</a></div>
            <div class="footer-credits">Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a></div>
        </div>
    </footer>
</main>
<a href="#" class="back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>

<script src="{{ asset('easyadmin/content/vendors/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('easyadmin/content/demo/EasyAdmin/assets/js/theme.js') }}"></script>
<script src="{{ asset('easyadmin/content/demo/EasyAdmin/assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
