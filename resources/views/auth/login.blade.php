<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — Campus Waste &amp; Circular Economy</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-page">
<main class="login-card card">
    <header class="brand-mark">
        <h1>Campus Waste &amp; Circular Economy</h1>
        <p>Sistem pengelolaan sampah kampus Telkom University</p>
    </header>

    @if (session('ok'))
        <p class="alert alert--ok" role="status">{{ session('ok') }}</p>
    @endif
    @error('email')
        <p class="alert alert--bad" role="alert">{{ $message }}</p>
    @enderror

    <form class="form" method="post" action="{{ route('login') }}" novalidate>
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        </div>
        <div class="field @error('password') has-error @enderror">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            @include('partials.field-error', ['name' => 'password'])
        </div>
        <label class="checkbox"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="btn btn--primary btn--block" type="submit">Masuk</button>
    </form>

    <details class="demo-accounts">
        <summary>Akun demo</summary>
        <table>
            <caption class="visually-hidden">Akun demo per peran</caption>
            <tbody>
                <tr><th scope="row">Admin</th><td>admin@campus.ac.id</td><td>admin123</td></tr>
                <tr><th scope="row">Manajer</th><td>manager@campus.ac.id</td><td>manager123</td></tr>
                <tr><th scope="row">Pengumpul</th><td>collector@campus.ac.id</td><td>collector123</td></tr>
                <tr><th scope="row">Pemilah</th><td>sorter@campus.ac.id</td><td>sorter123</td></tr>
                <tr><th scope="row">Auditor</th><td>auditor@campus.ac.id</td><td>auditor123</td></tr>
            </tbody>
        </table>
    </details>
</main>
</body>
</html>
