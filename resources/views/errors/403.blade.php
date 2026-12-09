<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>403 — Akses ditolak · CampusWaste</title>
</head>
<body class="lp app-bg">
<main class="error-page">
    <div class="error-page__card">
        <p class="error-page__code">403</p>
        <h1>Akses ditolak</h1>
        <p>Peran Anda tidak memiliki izin untuk membuka halaman atau melakukan aksi ini.</p>
        <a class="lp-btn lp-btn--primary" href="{{ url('/') }}">Kembali ke dashboard <span class="ico" aria-hidden="true">arrow_forward</span></a>
    </div>
</main>
</body>
</html>
