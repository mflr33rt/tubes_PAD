<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>419 — Sesi kedaluwarsa</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body>
<main class="error-page card">
    <p class="code">419</p>
    <h1>Sesi kedaluwarsa</h1>
    <p>Token keamanan (CSRF) form tidak valid atau sesi sudah habis. Muat ulang halaman lalu coba lagi.</p>
    <a class="btn btn--primary" href="{{ url('/') }}">Kembali ke dashboard</a>
</main>
</body>
</html>
