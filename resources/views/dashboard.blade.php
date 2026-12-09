@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<header class="page-header">
    <div>
        <h1>Dashboard Operasional</h1>
        <p>Ringkasan 30 hari terakhir. Semua angka dihitung langsung dari database.</p>
    </div>
</header>

<div class="stack">
    <section aria-labelledby="judul-kpi">
        <h2 id="judul-kpi" class="visually-hidden">Indikator utama</h2>
        <div class="grid">
            <article class="card metric metric--blue">
                <p class="label">Total Sampah Terkumpul</p>
                <p class="value">{{ kg($metrics->totalCollectedKg(), 1) }}</p>
                <p class="note">Σ berat pengumpulan</p>
            </article>
            <article class="card metric metric--amber">
                <p class="label">Rata-rata Utilisasi TPS</p>
                <p class="value">{{ pct($metrics->averageUtilization()) }}</p>
                <p class="note formula">muatan ÷ kapasitas × 100</p>
            </article>
            <article class="card metric metric--green">
                <p class="label">Recovery Rate</p>
                <p class="value">{{ pct($metrics->recoveryRate()) }}</p>
                <p class="note formula">terpilah ÷ (terpilah + residu) × 100</p>
            </article>
            <article class="card metric metric--green">
                <p class="label">Waste Diversion Rate</p>
                <p class="value">{{ pct($metrics->wasteDiversionRate()) }}</p>
                <p class="note formula">non-residu ÷ total terkumpul × 100</p>
            </article>
            <article class="card metric metric--green">
                <p class="label">Economic Recovery</p>
                <p class="value">{{ rp($metrics->economicRecovery()) }}</p>
                <p class="note formula">Σ berat × harga (transaksi jual)</p>
            </article>
        </div>
    </section>

    @php($fullPoints = $points->filter(fn ($p) => $p->active && $p->isFull()))
    @php($residualAlerts = $metrics->residualAlerts())
    @if ($fullPoints->isNotEmpty() || $residualAlerts->isNotEmpty())
        <section aria-labelledby="judul-peringatan">
            <h2 id="judul-peringatan">Peringatan</h2>
            @foreach ($fullPoints as $p)
                <p class="alert alert--bad">
                    <strong>{{ $p->name }} hampir penuh:</strong> utilisasi {{ pct($p->utilizationRate()) }}
                    ({{ kg($p->currentLoadKg()) }} dari {{ kg($p->capacity_kg, 0) }}). Jadwalkan pemilahan atau pengangkutan.
                </p>
            @endforeach
            @foreach ($residualAlerts as $s)
                <p class="alert alert--warn">
                    <strong>Residual Waste Alert:</strong> pemilahan #{{ $s->id }} ({{ $s->category->name }}, {{ $s->collectionPoint->name }},
                    {{ $s->sorted_at->format('d/m') }}) memiliki residu {{ pct($s->residualRate()) }}, melebihi ambang {{ pct($residualThreshold, 0) }}.
                </p>
            @endforeach
        </section>
    @endif

    <section class="card" aria-labelledby="judul-tps">
        <header>
            <h2 id="judul-tps">Utilisasi TPS</h2>
            <p>Hijau &lt; 70% · kuning 70–90% · merah ≥ 90%</p>
        </header>
        <div class="grid">
            @foreach ($points as $p)
                <article class="point-card">
                    <h3>{{ $p->name }} @unless ($p->active)<span class="badge badge--bad">Nonaktif</span>@endunless</h3>
                    <p class="loc">{{ $p->location }}</p>
                    <p class="value">{{ pct($p->utilizationRate()) }}</p>
                    <meter min="0" max="100" low="70" high="90" optimum="0" value="{{ $p->utilizationRate() }}">{{ pct($p->utilizationRate()) }}</meter>
                    <p class="load">{{ kg($p->currentLoadKg()) }} dari {{ kg($p->capacity_kg, 0) }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <div class="split">
        <section class="card" aria-labelledby="judul-aktivitas">
            <header>
                <h2 id="judul-aktivitas">Pengumpulan Terbaru</h2>
                @can('collection.view')<a href="{{ route('collections.index') }}">Lihat semua</a>@endcan
            </header>
            <ul class="log">
                @forelse ($recentCollections as $c)
                    <li>{{ $c->collected_at->format('d/m H:i') }} · {{ kg($c->weight_kg, 1) }} {{ $c->category->name }} dari {{ $c->source->name }} → {{ $c->collectionPoint->name }}</li>
                @empty
                    <li>Belum ada pengumpulan.</li>
                @endforelse
            </ul>
        </section>

        <section class="card" aria-labelledby="judul-sumber">
            <header><h2 id="judul-sumber">Sampah per Sumber (30 hari)</h2></header>
            <div class="table-wrap">
                <table>
                    <caption class="visually-hidden">Total berat sampah dari tiap sumber</caption>
                    <thead><tr><th scope="col">Sumber</th><th scope="col">Tipe</th><th scope="col" class="num">Total</th></tr></thead>
                    <tbody>
                        @foreach ($metrics->bySource() as $source)
                            <tr>
                                <th scope="row">{{ $source->name }}</th>
                                <td>{{ $source->type->label() }}</td>
                                <td class="num">{{ kg($source->collected_kg, 1) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection
