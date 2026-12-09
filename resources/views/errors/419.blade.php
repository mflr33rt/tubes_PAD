<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>419 — Sesi kedaluwarsa · CampusWaste</title>
</head>
<body class="lp app-bg">
<main class="error-page">
    <div class="error-page__card">
        <p class="error-page__code">419</p>
        <h1>Sesi kedaluwarsa</h1>
        <p>Token keamanan (CSRF) form tidak valid atau sesi sudah habis. Muat ulang halaman lalu coba lagi.</p>
        <a class="lp-btn lp-btn--primary" href="{{ url('/') }}">Kembali ke dashboard <span class="ico" aria-hidden="true">arrow_forward</span></a>
    </div>
</main>
</body>
</html>
