<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>404 — Halaman tidak ditemukan · CampusWaste</title>
</head>
<body class="lp app-bg">
<main class="error-page">
    <div class="error-page__card">
        <p class="error-page__code">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p>Data atau halaman yang Anda cari tidak ada atau sudah dihapus.</p>
        <a class="lp-btn lp-btn--primary" href="{{ url('/') }}">Kembali ke dashboard <span class="ico" aria-hidden="true">arrow_forward</span></a>
    </div>
</main>
</body>
</html>
