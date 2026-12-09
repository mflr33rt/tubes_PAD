@php
    $menu = [
        ['dashboard', 'Dashboard', 'dashboard.view', 'dashboard', 'dashboard'],
        ['collections.index', 'Pengumpulan', 'collection.view', 'collections.*', 'local_shipping'],
        ['sortings.index', 'Pemilahan', 'sorting.view', 'sortings.*', 'scale'],
        ['transactions.index', 'Transaksi', 'transaction.view', 'transactions.*', 'receipt_long'],
        ['sources.index', 'Master Data', 'masterdata.view', ['sources.*', 'points.*', 'categories.*', 'vendors.*'], 'category'],
        ['reports.index', 'Laporan', 'report.view', 'reports.*', 'monitoring'],
    ];
    $user = auth()->user();
    $initials = collect(preg_split('/\s+/', trim(preg_replace('/[^\pL\s]/u', '', $user->name))))
        ->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>{{ $title ?? 'Dashboard' }} — CampusWaste</title>
</head>
<body class="lp app">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<aside class="app-side" aria-label="Navigasi aplikasi">
    <a class="app-side__brand" href="{{ route('home') }}">
        <span class="lp-brand__mark" aria-hidden="true">CW</span>
        <span>Campus<span class="app-side__light">Waste</span></span>
    </a>
    <nav class="app-nav" aria-label="Menu utama">
        <p class="app-nav__label">Menu utama</p>
        <ul>
            @foreach ($menu as [$route, $label, $permission, $pattern, $icon])
                @can($permission)
                    <li>
                        <a href="{{ route($route) }}" @if (request()->routeIs(...(array) $pattern)) aria-current="page" @endif>
                            <span class="ico" aria-hidden="true">{{ $icon }}</span>{{ $label }}
                        </a>
                    </li>
                @endcan
            @endforeach
        </ul>
    </nav>
    <p class="app-side__status">
        <span class="app-side__dot" aria-hidden="true"></span>Sistem operasional<br>
        <small>Data langsung dari database · {{ now()->translatedFormat('d M Y') }}</small>
    </p>
</aside>

<div class="app-body">
    <header class="app-top">
        <div>
            <p class="app-top__crumb">Campus Waste Management</p>
            <p class="app-top__title">{{ $title ?? 'Dashboard' }}</p>
        </div>
        <div class="app-user">
            <span class="app-user__avatar" aria-hidden="true">{{ $initials }}</span>
            <span class="app-user__who">
                <span class="app-user__name">{{ $user->name }}</span>
                <span class="app-user__role">{{ $user->role->label() }}</span>
            </span>
            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="app-user__out" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main class="app-main" id="konten">
        @include('partials.flash')
        @yield('content')
    </main>

    <footer class="app-foot">
        <p>CampusWaste · Kelompok 4 · Project IV Perancangan Aplikasi Dinamis · Laravel + MySQL (XAMPP)</p>
    </footer>
</div>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
