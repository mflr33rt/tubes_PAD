<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>403 — Akses ditolak</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head>
<body>
<main class="error-page card">
    <p class="code">403</p>
    <h1>Akses ditolak</h1>
    <p>Peran Anda tidak memiliki izin untuk membuka halaman atau melakukan aksi ini.</p>
    <a class="btn btn--primary" href="{{ url('/') }}">Kembali ke dashboard</a>
</main>
</body>
</html>
