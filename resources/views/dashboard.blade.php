@extends('layouts.app', ['title' => 'Dashboard'])

@php
    $total = $metrics->totalCollectedKg();
    $categories = $metrics->byCategory();
    $fullPoints = $points->filter(fn ($p) => $p->active && $p->isFull());
    $residualAlerts = $metrics->residualAlerts();
    $sources = $metrics->bySource();
    $topSource = $sources->first();
    $topMaterial = $categories->sortByDesc('sold_amount')->first();
    $meterClass = fn (string $name) => 'meter--'.(collect(['organik', 'plastik', 'kertas', 'logam', 'kaca'])
        ->first(fn ($m) => str_contains(strtolower($name), $m)) ?? 'lainnya');
    $user = auth()->user();
@endphp

@section('content')
{{-- Sambutan --}}
<section class="app-hello" aria-labelledby="judul-halaman">
    <div class="app-hello__text">
        <p class="lp-eyebrow lp-eyebrow--plain">Dashboard Operasional</p>
        <h1 id="judul-halaman">Halo, {{ $user->name }}. Kelola sampah kampus dari sini.</h1>
        <p>Ringkasan 30 hari terakhir ({{ now()->subDays(29)->translatedFormat('d M') }}–{{ now()->translatedFormat('d M Y') }}). Semua angka dihitung langsung dari database.</p>
    </div>
    <div class="auth-art app-hello__art" aria-hidden="true">
        <span class="auth-art__leaf auth-art__leaf--a"></span>
        <span class="auth-art__leaf auth-art__leaf--b"></span>
        <span class="auth-art__leaf auth-art__leaf--c"></span>
        <span class="auth-art__core"><span class="ico">recycling</span></span>
    </div>
</section>

{{-- Indikator utama --}}
<section aria-labelledby="judul-kpi">
    <h2 id="judul-kpi" class="visually-hidden">Indikator utama</h2>
    <div class="lp-kpis">
        <article class="lp-kpi">
            <header class="lp-kpi__head"><h3>Total terkumpul</h3><span class="lp-kpi__icon app-tone--green ico" aria-hidden="true">inventory_2</span></header>
            <p class="lp-kpi__value">{{ num($total, 1) }} <small>kg</small></p>
            <p class="lp-kpi__note">{{ num($total / 30, 1) }} kg per hari · <span class="formula">Σ berat pengumpulan</span></p>
        </article>
        <article class="lp-kpi">
            <header class="lp-kpi__head"><h3>Waste diversion rate</h3><span class="lp-kpi__icon app-tone--blue ico" aria-hidden="true">eco</span></header>
            <p class="lp-kpi__value">{{ num($metrics->wasteDiversionRate(), 1) }} <small>%</small></p>
            <p class="lp-kpi__note formula">non-residu ÷ total terkumpul × 100</p>
            <meter class="lp-kpi__meter" min="0" max="100" value="{{ $metrics->wasteDiversionRate() }}">{{ pct($metrics->wasteDiversionRate()) }}</meter>
        </article>
        <article class="lp-kpi">
            <header class="lp-kpi__head"><h3>Economic recovery</h3><span class="lp-kpi__icon app-tone--orange ico" aria-hidden="true">payments</span></header>
            <p class="lp-kpi__value">{{ rp($metrics->economicRecovery()) }}</p>
            <p class="lp-kpi__note formula">Σ berat × harga (transaksi jual)</p>
        </article>
        @php($recovery = $metrics->recoveryRate())
        <article class="lp-kpi {{ $recovery < 70 ? 'lp-kpi--alert' : '' }}">
            <header class="lp-kpi__head">
                <h3>Recovery rate</h3>
                @if ($recovery < 70)
                    <span class="lp-chip lp-chip--bad">Perlu ditekan</span>
                @else
                    <span class="lp-kpi__icon app-tone--violet ico" aria-hidden="true">recycling</span>
                @endif
            </header>
            <p class="lp-kpi__value">{{ num($recovery, 1) }} <small>%</small></p>
            <p class="lp-kpi__note formula">terpilah ÷ (terpilah + residu) × 100</p>
        </article>
    </div>
</section>

{{-- Peringatan --}}
@if ($fullPoints->isNotEmpty() || $residualAlerts->isNotEmpty())
    <section class="app-card" aria-labelledby="judul-peringatan">
        <header class="app-card__head">
            <div>
                <p class="lp-eyebrow lp-eyebrow--plain">Perlu tindakan</p>
                <h2 id="judul-peringatan">Peringatan</h2>
            </div>
            <span class="app-pill">{{ $fullPoints->count() + $residualAlerts->count() }} peringatan</span>
        </header>
        <ul class="app-alerts">
            @foreach ($fullPoints as $p)
                <li class="app-alert app-alert--bad">
                    <span class="ico" aria-hidden="true">error</span>
                    <p><strong>{{ $p->name }} hampir penuh:</strong> utilisasi {{ pct($p->utilizationRate()) }}
                        ({{ kg($p->currentLoadKg()) }} dari {{ kg($p->capacity_kg, 0) }}). Jadwalkan pemilahan atau pengangkutan.</p>
                </li>
            @endforeach
            @foreach ($residualAlerts as $s)
                <li class="app-alert">
                    <span class="ico" aria-hidden="true">warning</span>
                    <p><strong>Residual Waste Alert:</strong> pemilahan #{{ $s->id }} ({{ $s->category->name }}, {{ $s->collectionPoint->name }},
                        {{ $s->sorted_at->format('d/m') }}) memiliki residu {{ pct($s->residualRate()) }}, melebihi ambang {{ pct($residualThreshold, 0) }}.</p>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- Jawaban pertanyaan keputusan --}}
<section class="app-card" aria-labelledby="judul-keputusan">
    <header class="app-card__head">
        <div>
            <p class="lp-eyebrow lp-eyebrow--plain">Pertanyaan keputusan</p>
            <h2 id="judul-keputusan">Jawaban periode ini</h2>
        </div>
        @can('report.view')
            <a class="app-link" href="{{ route('reports.index') }}">Laporan lengkap <span class="ico" aria-hidden="true">arrow_forward</span></a>
        @endcan
    </header>
    <dl class="app-answers">
        <div class="app-answer">
            <dt>Sumber dengan timbulan terbesar</dt>
            <dd class="app-answer__value">{{ kg($topSource?->collected_kg, 1) }}</dd>
            <dd class="app-answer__subject">{{ $topSource?->name ?? '–' }}</dd>
            <dd class="app-answer__note">{{ $total > 0 && $topSource ? pct($topSource->collected_kg / $total * 100).' dari total timbulan 30 hari.' : 'Belum ada data.' }}</dd>
        </div>
        <div class="app-answer">
            <dt>Material dengan nilai jual tertinggi</dt>
            <dd class="app-answer__value">{{ rp($topMaterial['sold_amount'] ?? 0) }}</dd>
            <dd class="app-answer__subject">{{ ($topMaterial['sold_amount'] ?? 0) > 0 ? $topMaterial['category']->name : '–' }}</dd>
            <dd class="app-answer__note">{{ $metrics->economicRecovery() > 0 ? pct(($topMaterial['sold_amount'] ?? 0) / $metrics->economicRecovery() * 100).' dari total economic recovery '.rp($metrics->economicRecovery()).'.' : 'Belum ada penjualan.' }}</dd>
        </div>
    </dl>
</section>

{{-- Menu operasional --}}
<section aria-labelledby="judul-menu">
    <p class="app-eyebrow">Akses cepat</p>
    <h2 id="judul-menu" class="app-section-title">Menu operasional</h2>
    <ul class="app-shortcuts">
        @foreach ([
            ['collections.index', 'collection.view', 'local_shipping', 'green', 'Pengumpulan', 'Catat sampah dari sumber'],
            ['sortings.index', 'sorting.view', 'scale', 'blue', 'Pemilahan', 'Terpilah vs residu'],
            ['transactions.index', 'transaction.view', 'receipt_long', 'orange', 'Transaksi', 'Penjualan ke vendor'],
            ['sources.index', 'masterdata.view', 'category', 'green', 'Master Data', 'Sumber, TPS, kategori, vendor'],
            ['reports.index', 'report.view', 'monitoring', 'violet', 'Laporan', 'Rekap, CSV & cetak'],
        ] as [$route, $permission, $icon, $tone, $label, $hint])
            @can($permission)
                <li><a href="{{ route($route) }}"><span class="lp-card__icon app-tone--{{ $tone }} ico" aria-hidden="true">{{ $icon }}</span><strong>{{ $label }}</strong><small>{{ $hint }}</small></a></li>
            @endcan
        @endforeach
    </ul>
</section>

{{-- Utilisasi TPS --}}
<section class="app-card" aria-labelledby="judul-tps">
    <header class="app-card__head">
        <div>
            <p class="lp-eyebrow lp-eyebrow--plain">Muatan ÷ kapasitas × 100</p>
            <h2 id="judul-tps">Utilisasi TPS</h2>
        </div>
        <span class="app-pill">Rata-rata {{ pct($metrics->averageUtilization()) }}</span>
    </header>
    <div class="app-tps">
        @foreach ($points as $p)
            <article class="app-tps__item">
                <h3>{{ $p->name }} @unless ($p->active)<span class="badge badge--bad">Nonaktif</span>@endunless</h3>
                <p class="app-tps__loc">{{ $p->location }}</p>
                <p class="app-tps__value">{{ num($p->utilizationRate(), 1) }}<small>%</small></p>
                <meter min="0" max="100" low="70" high="90" optimum="0" value="{{ $p->utilizationRate() }}">{{ pct($p->utilizationRate()) }}</meter>
                <p class="app-tps__load">{{ kg($p->currentLoadKg()) }} dari {{ kg($p->capacity_kg, 0) }} · sisa {{ kg($p->remainingKg(), 0) }}</p>
            </article>
        @endforeach
    </div>
    <p class="legend">Hijau &lt; 70% · kuning 70–90% · merah ≥ 90%</p>
</section>

{{-- Timbulan per sumber + komposisi --}}
<div class="app-grid app-grid--wide">
    <section class="app-card" aria-labelledby="judul-sumber">
        <header class="app-card__head">
            <div>
                <p class="lp-eyebrow lp-eyebrow--plain">30 hari terakhir</p>
                <h2 id="judul-sumber">Timbulan per sumber</h2>
            </div>
        </header>
        <div class="table-wrap">
            <table class="app-table">
                <caption class="visually-hidden">Total berat sampah dari tiap sumber</caption>
                <thead><tr><th scope="col">Sumber</th><th scope="col" class="num">Total (kg)</th><th scope="col" class="num">kg/hari</th><th scope="col" class="num">Porsi</th></tr></thead>
                <tbody>
                    @foreach ($sources as $source)
                        <tr>
                            <th scope="row">{{ $source->name }}<small>{{ $source->type->label() }}</small></th>
                            <td class="num">{{ num($source->collected_kg, 1) }}</td>
                            <td class="num">{{ num($source->collected_kg / 30, 1) }}</td>
                            <td class="num">{{ $total > 0 ? pct($source->collected_kg / $total * 100) : '–' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot><tr><th scope="row">Total</th><td class="num">{{ num($total, 1) }}</td><td class="num">{{ num($total / 30, 1) }}</td><td class="num">100%</td></tr></tfoot>
            </table>
        </div>
    </section>

    <section class="app-card" aria-labelledby="judul-komposisi">
        <header class="app-card__head">
            <div>
                <p class="lp-eyebrow lp-eyebrow--plain">% dari {{ num($total, 0) }} kg</p>
                <h2 id="judul-komposisi">Komposisi sampah</h2>
            </div>
        </header>
        <ul class="bars">
            @foreach ($categories->sortByDesc('collected_kg')->filter(fn ($c) => $c['collected_kg'] > 0) as $c)
                @php($share = $total > 0 ? $c['collected_kg'] / $total * 100 : 0)
                <li><span>{{ $c['category']->name }}</span><meter class="{{ $meterClass($c['category']->name) }}" min="0" max="100" value="{{ round($share, 1) }}">{{ pct($share) }}</meter><span class="bars__value">{{ pct($share) }}</span></li>
            @endforeach
        </ul>
    </section>
</div>

{{-- Aktivitas terbaru --}}
<section class="app-card" aria-labelledby="judul-aktivitas">
    <header class="app-card__head">
        <div>
            <p class="lp-eyebrow lp-eyebrow--plain">Aktivitas</p>
            <h2 id="judul-aktivitas">Pengumpulan terbaru</h2>
        </div>
        @can('collection.view')
            <a class="app-link" href="{{ route('collections.index') }}">Lihat semua <span class="ico" aria-hidden="true">arrow_forward</span></a>
        @endcan
    </header>
    <ol class="app-feed">
        @forelse ($recentCollections as $c)
            <li>
                <span class="app-feed__icon ico" aria-hidden="true">local_shipping</span>
                <p><strong>{{ kg($c->weight_kg, 1) }} {{ $c->category->name }}</strong> dari {{ $c->source->name }} → {{ $c->collectionPoint->name }}
                    <time datetime="{{ $c->collected_at->toIso8601String() }}">{{ $c->collected_at->translatedFormat('d M Y, H:i') }}</time></p>
            </li>
        @empty
            <li><p>Belum ada pengumpulan.</p></li>
        @endforelse
    </ol>
</section>
@endsection
