@php
    $loginUrl = auth()->check() ? route('dashboard') : route('login');
    $loginLabel = auth()->check() ? 'Buka dashboard' : 'Masuk';
    $total = $metrics->totalCollectedKg();
    $diverted = $total * $metrics->wasteDiversionRate() / 100;
    $topSources = $sources->take(3);
    $maxSource = max(1, (float) $topSources->max('collected_kg'));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>CampusWaste — Pengelolaan Sampah Kampus Telkom University</title>
    <meta name="description" content="Sistem pencatatan sampah kampus dari sumber, pemilahan, sampai penjualan material ke vendor. Kelompok 4 Perancangan Aplikasi Dinamis.">
</head>
<body class="lp">
<a class="skip-link" href="#konten">Lewati ke konten utama</a>

<header class="lp-header">
    <div class="lp-wrap lp-header__bar">
        <a class="lp-brand" href="{{ route('home') }}">
            <span class="lp-brand__mark" aria-hidden="true">CW</span>
            <span class="lp-brand__name">CampusWaste</span>
            <span class="lp-chip lp-chip--mint lp-brand__chip">Telkom University</span>
        </a>
        <nav class="lp-nav" aria-label="Navigasi beranda">
            <ul>
                <li><a href="#masalah">Masalah</a></li>
                <li><a href="#fitur">Fitur</a></li>
                <li><a href="#alur">Alur Kerja</a></li>
                <li><a href="#peran">Peran</a></li>
            </ul>
        </nav>
        <a class="lp-btn lp-btn--primary lp-btn--sm" href="{{ $loginUrl }}">{{ $loginLabel }} <span class="ico" aria-hidden="true">arrow_forward</span></a>
    </div>
</header>

<main id="konten">
    {{-- 1. Hero --}}
    <section class="lp-hero" aria-labelledby="judul-hero">
        <div class="lp-wrap lp-hero__grid">
            <div class="lp-hero__text">
                <p class="lp-eyebrow"><span class="lp-eyebrow__dot" aria-hidden="true"></span>Campus Waste Management</p>
                <h1 id="judul-hero">Operasional kampus yang lebih <em>sirkular</em>.</h1>
                <p class="lp-lead">Sistem pencatatan terpadu timbulan sampah dari {{ $sourceCount }} sumber di kampus Telkom University: dari pengumpulan, pemilahan di {{ $pointCount }} TPS, sampai penjualan material bernilai ke vendor.</p>
                <div class="lp-actions">
                    <a class="lp-btn lp-btn--primary" href="{{ $loginUrl }}">{{ auth()->check() ? 'Buka dashboard' : 'Masuk ke sistem' }} <span class="ico" aria-hidden="true">arrow_forward</span></a>
                    <a class="lp-btn lp-btn--ghost" href="#alur">Lihat alur kerja <span class="ico" aria-hidden="true">explore</span></a>
                </div>
                <p class="lp-period"><span class="lp-period__icon ico" aria-hidden="true">calendar_today</span><strong>Periode:</strong> 30 hari terakhir, sampai {{ now()->translatedFormat('d M Y') }}</p>
            </div>

            <figure class="lp-mock">
                <div class="lp-mock__frame" aria-hidden="true">
                    <div class="lp-mock__chrome">
                        <span class="lp-mock__dots"><i></i><i></i><i></i></span>
                        <span class="lp-mock__url"><span class="ico">lock</span>campuswaste/dashboard</span>
                    </div>
                    <div class="lp-mock__app">
                        <div class="lp-mock__side">
                            <p class="lp-mock__logo"><span>CW</span>CampusWaste</p>
                            <p class="lp-mock__item is-active"><span class="ico">dashboard</span>Dashboard</p>
                            <p class="lp-mock__item"><span class="ico">local_shipping</span>Pengumpulan</p>
                            <p class="lp-mock__item"><span class="ico">scale</span>Pemilahan</p>
                            <p class="lp-mock__item"><span class="ico">receipt_long</span>Transaksi</p>
                            <p class="lp-mock__item"><span class="ico">category</span>Master Data</p>
                            <p class="lp-mock__item"><span class="ico">monitoring</span>Laporan</p>
                        </div>
                        <div class="lp-mock__main">
                            <p class="lp-mock__title">Dashboard</p>
                            <p class="lp-mock__sub">30 hari terakhir · {{ $sourceCount }} sumber</p>
                            <div class="lp-mock__tiles">
                                <p class="lp-mock__tile"><span>Total timbulan</span><b>{{ num($total, 0) }} <small>kg</small></b></p>
                                <p class="lp-mock__tile"><span>Didaur ulang / dikompos</span><b>{{ num($diverted, 0) }} <small>kg</small></b></p>
                            </div>
                            <div class="lp-mock__chart">
                                <p class="lp-mock__chart-title">Timbulan per sumber (kg)</p>
                                <div class="lp-mock__bars">
                                    @foreach ($topSources as $s)
                                        <p class="lp-mock__bar"><i style="height: {{ round((float) $s->collected_kg / $maxSource * 86) }}%"></i><span>{{ \Illuminate\Support\Str::limit($s->name, 12, '') }}</span></p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <figcaption>Tampilan Dashboard dengan data dari database: {{ $topSources->map(fn ($s) => $s->name.' '.num($s->collected_kg, 0).' kg')->implode(', ') }}.</figcaption>
            </figure>
        </div>
    </section>

    {{-- 2. Indikator --}}
    <section class="lp-section lp-section--tight" aria-labelledby="judul-kpi">
        <div class="lp-wrap">
            <h2 id="judul-kpi" class="visually-hidden">Indikator utama 30 hari terakhir</h2>
            <div class="lp-kpis">
                <article class="lp-kpi">
                    <header class="lp-kpi__head"><h3>Total timbulan</h3><span class="lp-kpi__icon ico" aria-hidden="true">inventory_2</span></header>
                    <p class="lp-kpi__value">{{ num($total, 0) }} <small>kg</small></p>
                    <p class="lp-kpi__note">Rata-rata {{ num($total / 30, 1) }} kg per hari dari {{ $sourceCount }} sumber sampah.</p>
                    <p class="lp-kpi__foot lp-kpi__foot--ok"><span class="ico" aria-hidden="true">verified</span>{{ $sourceCount }} sumber tercatat</p>
                </article>
                <article class="lp-kpi">
                    <header class="lp-kpi__head"><h3>Diversion rate</h3><span class="lp-kpi__icon ico" aria-hidden="true">eco</span></header>
                    <p class="lp-kpi__value">{{ num($metrics->wasteDiversionRate(), 1) }} <small>%</small></p>
                    <p class="lp-kpi__note">{{ num($diverted, 1) }} kg sampah didaur ulang atau dikompos, tidak berakhir sebagai residu.</p>
                    <meter class="lp-kpi__meter" min="0" max="100" value="{{ $metrics->wasteDiversionRate() }}">{{ pct($metrics->wasteDiversionRate()) }}</meter>
                </article>
                <article class="lp-kpi">
                    <header class="lp-kpi__head"><h3>Economic recovery</h3><span class="lp-kpi__icon ico" aria-hidden="true">payments</span></header>
                    <p class="lp-kpi__value">{{ rp($metrics->economicRecovery()) }}</p>
                    <p class="lp-kpi__note">Σ berat × harga dari transaksi penjualan ke vendor.</p>
                    <p class="lp-kpi__foot"><span class="ico" aria-hidden="true">sell</span>Hanya vendor berizin</p>
                </article>
                <article class="lp-kpi">
                    <header class="lp-kpi__head"><h3>Recovery rate</h3><span class="lp-kpi__icon ico" aria-hidden="true">recycling</span></header>
                    <p class="lp-kpi__value">{{ num($metrics->recoveryRate(), 1) }} <small>%</small></p>
                    <p class="lp-kpi__note">Terpilah ÷ (terpilah + residu) saat pemilahan di TPS.</p>
                    <p class="lp-kpi__foot"><span class="ico" aria-hidden="true">warning</span>Alert bila residu &gt; 30%</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 3. Masalah --}}
    <section class="lp-section lp-section--alt" id="masalah" aria-labelledby="judul-masalah">
        <div class="lp-wrap">
            <header class="lp-head">
                <p class="lp-eyebrow lp-eyebrow--plain">Evaluasi sistem saat ini</p>
                <h2 id="judul-masalah">Masalah di lapangan sebelum digitalisasi</h2>
                <p>Temuan dari wawancara dan kunjungan ke lokasi pengelolaan sampah kampus.</p>
            </header>
            <ol class="lp-problems">
                <li class="lp-problem">
                    <p class="lp-problem__top"><span class="lp-problem__num">01</span><span class="lp-problem__icon ico" aria-hidden="true">history_edu</span></p>
                    <h3>Pencatatan manual seminggu sekali</h3>
                    <p>Sampah baru dicatat setiap Sabtu siang, sehingga timbulan harian tiap sumber tidak terlihat.</p>
                    <p class="lp-problem__tag"><span class="ico" aria-hidden="true">schedule</span>Data terlambat sampai 7 hari</p>
                </li>
                <li class="lp-problem">
                    <p class="lp-problem__top"><span class="lp-problem__num">02</span><span class="lp-problem__icon ico" aria-hidden="true">balance</span></p>
                    <h3>Berat sampah hanya ditaksir</h3>
                    <p>Berat diperkirakan dari muatan mobil, sekitar 700 kg sampai 1 ton per mobil, padahal volume mingguan berubah dari 2 hingga 4–6 ton.</p>
                    <p class="lp-problem__tag"><span class="ico" aria-hidden="true">error_outline</span>Tanpa timbangan</p>
                </li>
                <li class="lp-problem">
                    <p class="lp-problem__top"><span class="lp-problem__num">03</span><span class="lp-problem__icon ico" aria-hidden="true">local_fire_department</span></p>
                    <h3>Residu berakhir dibakar</h3>
                    <p>Sampah tercampur sejak sumber. Styrofoam dan plastik aluminium berlapis yang tidak laku terpaksa dibakar.</p>
                    <p class="lp-problem__tag"><span class="ico" aria-hidden="true">visibility_off</span>Residu tidak terpantau</p>
                </li>
                <li class="lp-problem">
                    <p class="lp-problem__top"><span class="lp-problem__num">04</span><span class="lp-problem__icon ico" aria-hidden="true">receipt_long</span></p>
                    <h3>Hasil penjualan belum tercatat</h3>
                    <p>Material yang dijual ke pengepul belum tercatat terpusat, jadi nilai ekonominya tidak pernah dihitung.</p>
                    <p class="lp-problem__tag"><span class="ico" aria-hidden="true">receipt</span>Tanpa catatan transaksi</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- 4. Modul --}}
    <section class="lp-section" id="fitur" aria-labelledby="judul-fitur">
        <div class="lp-wrap">
            <header class="lp-head lp-head--split">
                <div>
                    <p class="lp-eyebrow lp-eyebrow--plain">Modul terpadu</p>
                    <h2 id="judul-fitur">Enam modul operasional, satu alur data</h2>
                </div>
                <p>Setiap modul adalah halaman di aplikasi. Angka yang dicatat di satu halaman dipakai lagi di halaman berikutnya.</p>
            </header>
            <div class="lp-cards">
                @foreach ([
                    ['dashboard', 'Dashboard', 'Indikator utama, utilisasi TPS, residual alert, dan jawaban pertanyaan keputusan.', 'Ringkasan periode'],
                    ['local_shipping', 'Pengumpulan', 'Catat sampah dari tiap sumber ke TPS, lengkap dengan validasi sisa kapasitas TPS.', 'Input pengumpulan'],
                    ['scale', 'Pemilahan', 'Pisahkan berat terpilah dan residu per batch, dengan peringatan residu di atas 30%.', 'Terpilah vs residu'],
                    ['receipt_long', 'Transaksi', 'Penjualan material bernilai ke vendor berizin beserta total per periode.', 'Penjualan material'],
                    ['category', 'Master Data', 'Sumber sampah, TPS, kategori material dan harga acuan, serta vendor.', 'Katalog & harga acuan'],
                    ['monitoring', 'Laporan', 'Rekap harian, mingguan, bulanan per kategori dan sumber, ekspor CSV, versi cetak.', 'Laporan periode'],
                ] as [$icon, $name, $desc, $link])
                    <article class="lp-card">
                        <span class="lp-card__icon ico" aria-hidden="true">{{ $icon }}</span>
                        <h3>{{ $name }}</h3>
                        <p>{{ $desc }}</p>
                        <a class="lp-card__link" href="{{ $loginUrl }}">{{ $link }} <span class="ico" aria-hidden="true">arrow_forward</span></a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 5. Alur kerja --}}
    <section class="lp-section lp-section--alt" id="alur" aria-labelledby="judul-alur">
        <div class="lp-wrap">
            <header class="lp-head lp-head--center">
                <p class="lp-eyebrow lp-eyebrow--plain">Alur end-to-end</p>
                <h2 id="judul-alur">Alur kerja sirkular dari hulu ke hilir</h2>
                <p>Satu batch sampah melewati lima tahap, dan setiap tahap dicatat oleh peran yang berbeda.</p>
            </header>
            <ol class="lp-flow">
                <li class="lp-flow__step"><span class="lp-flow__num">01</span><h3>Sumber sampah</h3><p>Fakultas, asrama, dan kantin di lingkungan kampus.</p><span class="lp-chip lp-chip--mint">{{ $sourceCount }} sumber</span></li>
                <li class="lp-flow__step"><span class="lp-flow__num">02</span><h3>Pengumpulan</h3><p>Sampah diangkut dari sumber dan ditimbang di TPS.</p><span class="lp-chip lp-chip--mint">{{ $pointCount }} TPS aktif</span></li>
                <li class="lp-flow__step"><span class="lp-flow__num">03</span><h3>Pemilahan</h3><p>Berat terpilah per material dan residu dicatat per batch.</p><span class="lp-chip lp-chip--mint">Ambang 30%</span></li>
                <li class="lp-flow__step"><span class="lp-flow__num">04</span><h3>Transaksi</h3><p>Material bernilai dijual ke vendor berizin sesuai harga.</p><span class="lp-chip lp-chip--mint">Vendor berizin</span></li>
                <li class="lp-flow__step"><span class="lp-flow__num">05</span><h3>Laporan</h3><p>Rekap per kategori dan sumber, recovery rate, nilai ekonomi.</p><span class="lp-chip lp-chip--mint">CSV &amp; cetak</span></li>
            </ol>
        </div>
    </section>

    {{-- 6. Peran --}}
    <section class="lp-section" id="peran" aria-labelledby="judul-peran">
        <div class="lp-wrap">
            <header class="lp-head lp-head--center">
                <p class="lp-eyebrow lp-eyebrow--plain">Lima peran pengguna</p>
                <h2 id="judul-peran">Dirancang untuk petugas lapangan dan pimpinan</h2>
                <p>Semua peran masuk dari halaman yang sama, lalu hanya melihat menu sesuai hak aksesnya.</p>
            </header>
            <div class="lp-roles">
                <article class="lp-role">
                    <span class="lp-chip"><span class="ico" aria-hidden="true">admin_panel_settings</span>Sistem</span>
                    <h3>Administrator</h3>
                    <p>Mengelola data sumber, kategori material, TPS, vendor, dan harga acuan.</p>
                    <ul class="lp-checks"><li>Master data</li><li>Semua modul</li></ul>
                </article>
                <article class="lp-role">
                    <span class="lp-chip"><span class="ico" aria-hidden="true">local_shipping</span>Lapangan</span>
                    <h3>Petugas Pengumpul</h3>
                    <p>Mencatat sampah dari tiap sumber yang diangkut ke TPS.</p>
                    <ul class="lp-checks"><li>Input pengumpulan</li><li>Hasil timbang</li></ul>
                </article>
                <article class="lp-role">
                    <span class="lp-chip"><span class="ico" aria-hidden="true">scale</span>TPS</span>
                    <h3>Petugas Pemilah</h3>
                    <p>Mencatat berat terpilah serta residu dari muatan TPS.</p>
                    <ul class="lp-checks"><li>Input pemilahan</li><li>Terpilah vs residu</li></ul>
                </article>
                <article class="lp-role">
                    <span class="lp-chip"><span class="ico" aria-hidden="true">analytics</span>Manajerial</span>
                    <h3>Manajer Lingkungan</h3>
                    <p>Memantau dashboard, mencatat penjualan material, dan mengambil keputusan.</p>
                    <ul class="lp-checks"><li>Dashboard &amp; transaksi</li><li>Evaluasi laporan</li></ul>
                </article>
                <article class="lp-role">
                    <span class="lp-chip"><span class="ico" aria-hidden="true">verified_user</span>Asesmen</span>
                    <h3>Auditor</h3>
                    <p>Membaca seluruh data dan laporan per periode tanpa mengubah data.</p>
                    <ul class="lp-checks"><li>Hanya lihat</li><li>Ekspor &amp; cetak laporan</li></ul>
                </article>
                <aside class="lp-role lp-role--summary" aria-label="Ringkasan data">
                    <h3>Data siap ditinjau</h3>
                    <dl class="lp-facts">
                        <div><dt>Periode</dt><dd>30 hari terakhir</dd></div>
                        <div><dt>Sumber</dt><dd>{{ $sourceCount }} titik</dd></div>
                        <div><dt>Ambang residu</dt><dd>30%</dd></div>
                    </dl>
                </aside>
            </div>
        </div>
    </section>

    {{-- 7. Banner keputusan + ajakan --}}
    <section class="lp-section lp-section--alt" aria-labelledby="judul-cta">
        <div class="lp-wrap">
            <div class="lp-banner">
                <div class="lp-banner__text">
                    <p class="lp-chip lp-chip--dark"><span class="lp-eyebrow__dot" aria-hidden="true"></span>Data 30 hari terakhir</p>
                    <h2 id="judul-cta">Mulai catat sampah kampus berbasis data.</h2>
                    <p>Dari timbangan di TPS sampai laporan per periode: semua angka tercatat, terpilah, dan bisa ditelusuri.</p>
                    <p class="lp-banner__cta">
                        <a class="lp-btn lp-btn--light" href="{{ $loginUrl }}">{{ auth()->check() ? 'Buka dashboard' : 'Masuk ke sistem' }} <span class="ico" aria-hidden="true">arrow_forward</span></a>
                        <span>Masuk dengan email kampus dan peran Anda</span>
                    </p>
                </div>
                <dl class="lp-insights">
                    @if ($busiestPoint)
                        <div class="lp-insight {{ $busiestPoint->isFull() ? 'lp-insight--bad' : '' }}">
                            <dt><span class="ico" aria-hidden="true">report_problem</span>TPS paling padat</dt>
                            <dd class="lp-insight__subject">{{ $busiestPoint->name }}</dd>
                            <dd class="lp-insight__value">{{ pct($busiestPoint->utilizationRate()) }}</dd>
                            <dd class="lp-insight__note">{{ kg($busiestPoint->currentLoadKg(), 1) }} dari kapasitas {{ kg($busiestPoint->capacity_kg, 0) }}{{ $busiestPoint->isFull() ? ', di atas ambang 90%.' : '.' }}</dd>
                        </div>
                    @endif
                    @if ($topMaterial && $topMaterial['sold_amount'] > 0)
                        <div class="lp-insight">
                            <dt><span class="ico" aria-hidden="true">currency_exchange</span>Circular value tertinggi</dt>
                            <dd class="lp-insight__subject">{{ $topMaterial['category']->name }}</dd>
                            <dd class="lp-insight__value">{{ rp($topMaterial['sold_amount']) }}</dd>
                            <dd class="lp-insight__note">{{ pct($topMaterial['sold_amount'] / max(1, $metrics->economicRecovery()) * 100) }} dari total economic recovery {{ rp($metrics->economicRecovery()) }}.</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </section>
</main>

<footer class="lp-footer">
    <div class="lp-wrap lp-footer__bar">
        <p><strong>CampusWaste</strong> · Kelompok 4 · Perancangan Aplikasi Dinamis · Telkom University<br>© 2026 Project IV, data dari database MySQL.</p>
        <ul class="lp-footer__chips">
            <li class="lp-chip">{{ $sourceCount }} sumber sampah</li>
            <li class="lp-chip">{{ $pointCount }} TPS aktif</li>
            <li class="lp-chip">6 modul</li>
        </ul>
    </div>
</footer>
</body>
</html>
