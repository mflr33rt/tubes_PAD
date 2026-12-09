@php
    $menu = [
        ['dashboard', 'Dashboard', 'dashboard.view', 'dashboard'],
        ['collections.index', 'Pengumpulan', 'collection.view', 'collections.*'],
        ['sortings.index', 'Pemilahan', 'sorting.view', 'sortings.*'],
        ['transactions.index', 'Transaksi', 'transaction.view', 'transactions.*'],
        ['sources.index', 'Master Data', 'masterdata.view', ['sources.*', 'points.*', 'categories.*', 'vendors.*']],
        ['reports.index', 'Laporan', 'report.view', 'reports.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Campus Waste' }} — Campus Waste &amp; Circular Economy</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="no-js">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<header class="site-header">
    <div class="container">
        <a class="brand" href="{{ route('dashboard') }}">
            <strong>Campus Waste &amp; Circular Economy</strong>
            <small>Management System — Kelompok 4, Telkom University</small>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-utama">Menu</button>

        <nav class="main-nav" id="menu-utama" aria-label="Menu utama">
            <ul>
                @foreach ($menu as [$route, $label, $permission, $pattern])
                    @can($permission)
                        <li><a href="{{ route($route) }}" @if (request()->routeIs(...(array) $pattern)) aria-current="page" @endif>{{ $label }}</a></li>
                    @endcan
                @endforeach
            </ul>
        </nav>

        <div class="user-box">
            <span><strong>{{ auth()->user()->name }}</strong><br><small>{{ auth()->user()->role->label() }}</small></span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn--ghost btn--sm" type="submit">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="site-main" id="konten">
    <div class="container">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <span>Campus Waste &amp; Circular Economy Management System</span>
        <span>Project IV — Perancangan Aplikasi Dinamis, Kelompok 4</span>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
