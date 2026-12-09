<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Masuk — CampusWaste</title>
</head>
<body class="lp auth-page">
<main class="auth" id="konten">
    {{-- Panel kiri: identitas sistem --}}
    <aside class="auth-hero" aria-label="Tentang CampusWaste">
        <a class="auth-brand" href="{{ route('home') }}">
            <span class="lp-brand__mark" aria-hidden="true">CW</span>
            <span>CampusWaste</span>
        </a>

        <div class="auth-hero__body">
            <p class="auth-eyebrow">Campus Waste Management</p>
            <p class="auth-hero__title">Operasional kampus yang lebih sirkular.</p>
            <p class="auth-hero__lead">Kelola pengumpulan, pemilahan, dan pemulihan nilai sampah dari satu sistem.</p>
        </div>

        <div class="auth-art" aria-hidden="true">
            <span class="auth-art__leaf auth-art__leaf--a"></span>
            <span class="auth-art__leaf auth-art__leaf--b"></span>
            <span class="auth-art__leaf auth-art__leaf--c"></span>
            <span class="auth-art__core"><span class="ico">recycling</span></span>
        </div>

        <p class="auth-hero__foot"><span class="app-side__dot" aria-hidden="true"></span>Satu langkah kecil untuk lingkungan kampus yang lebih baik.</p>
    </aside>

    {{-- Panel kanan: form masuk --}}
    <section class="auth-panel" aria-labelledby="judul-masuk">
        <div class="auth-panel__top">
            <p>Portal operasional</p>
            <p class="auth-secure"><span class="auth-secure__dot" aria-hidden="true"></span>Akses aman</p>
        </div>

        <div class="auth-panel__body">
            <p class="auth-eyebrow auth-eyebrow--dark">Selamat datang kembali</p>
            <h1 id="judul-masuk">Masuk ke akun Anda</h1>
            <p class="auth-lead">Gunakan akun terdaftar untuk membuka dashboard dan fitur sesuai peran Anda.</p>

            @if (session('ok'))
                <p class="auth-alert auth-alert--show" role="status">{{ session('ok') }}</p>
            @endif
            @error('email')
                <p class="auth-alert auth-alert--bad" role="alert">{{ $message }}</p>
            @enderror

            <form class="form auth-form" method="post" action="{{ route('login') }}" novalidate>
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@campus.ac.id"
                           autocomplete="username" required autofocus>
                </div>
                <div class="field @error('password') has-error @enderror">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password"
                           autocomplete="current-password" required>
                    @include('partials.field-error', ['name' => 'password'])
                </div>
                <label class="auth-check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="lp-btn lp-btn--primary auth-submit" type="submit">Masuk ke dashboard <span class="ico" aria-hidden="true">arrow_forward</span></button>
            </form>

            <details class="auth-demo">
                <summary>Akun demo untuk mencoba sistem</summary>
                <div class="auth-demo__body">
                    <p>Tiap peran hanya melihat menu sesuai hak aksesnya.</p>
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
                </div>
            </details>

            <p class="auth-back"><a href="{{ route('home') }}">← Kembali ke beranda</a></p>
        </div>

        <footer class="auth-panel__foot">
            <p>Campus Waste Management <span aria-hidden="true">·</span> Sistem pengelolaan sampah kampus</p>
        </footer>
    </section>
</main>
</body>
</html>
