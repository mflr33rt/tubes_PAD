@extends('layouts.app', ['title' => 'Laporan'])

@section('content')
<header class="page-header">
    <div>
        <h1>Laporan Kinerja Pengelolaan Sampah</h1>
        <p>Periode {{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</p>
    </div>
    <div class="form-actions no-print">
        <a class="btn" href="{{ route('reports.export', request()->query()) }}">Ekspor CSV</a>
        <button class="btn" type="button" data-print>Cetak</button>
    </div>
</header>

<div class="stack">
    <section class="card no-print">
        <form class="toolbar" method="get" action="{{ route('reports.index') }}">
            <div class="field @error('period') has-error @enderror">
                <label for="period">Periode</label>
                <select id="period" name="period">
                    @foreach (['harian' => 'Harian (hari ini)', 'mingguan' => 'Mingguan (7 hari)', 'bulanan' => 'Bulanan (30 hari)', 'kustom' => 'Kustom'] as $value => $label)
                        <option value="{{ $value }}" @selected($period === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field @error('from') has-error @enderror">
                <label for="from">Dari (kustom)</label>
                <input type="date" id="from" name="from" value="{{ request('from') }}">
                @include('partials.field-error', ['name' => 'from'])
            </div>
            <div class="field @error('to') has-error @enderror">
                <label for="to">Sampai (kustom)</label>
                <input type="date" id="to" name="to" value="{{ request('to') }}">
                @include('partials.field-error', ['name' => 'to'])
            </div>
            <div class="actions"><button class="btn btn--primary" type="submit">Tampilkan</button></div>
        </form>
    </section>

    <section aria-labelledby="judul-kpi">
        <h2 id="judul-kpi" class="visually-hidden">Indikator</h2>
        <div class="grid">
            <article class="card metric metric--blue"><p class="label">Total Terkumpul</p><p class="value">{{ kg($metrics->totalCollectedKg(), 1) }}</p></article>
            <article class="card metric metric--green"><p class="label">Recovery Rate</p><p class="value">{{ pct($metrics->recoveryRate(), 2) }}</p><p class="note formula">terpilah ÷ (terpilah + residu)</p></article>
            <article class="card metric metric--green"><p class="label">Waste Diversion Rate</p><p class="value">{{ pct($metrics->wasteDiversionRate(), 2) }}</p><p class="note formula">non-residu ÷ total terkumpul</p></article>
            <article class="card metric metric--green"><p class="label">Economic Recovery</p><p class="value">{{ rp($metrics->economicRecovery()) }}</p><p class="note formula">Σ berat × harga jual</p></article>
        </div>
    </section>

    <section class="card" aria-labelledby="judul-kategori">
        <header><h2 id="judul-kategori">Rekap per Kategori</h2></header>
        <div class="table-wrap">
            <table>
                <caption class="visually-hidden">Rekap per kategori sampah</caption>
                <thead>
                    <tr>
                        <th scope="col">Kategori</th><th scope="col" class="num">Terkumpul</th><th scope="col" class="num">Terpilah</th>
                        <th scope="col" class="num">Residu</th><th scope="col" class="num">Recovery</th>
                        <th scope="col" class="num">Terjual</th><th scope="col" class="num">Nilai jual</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $row)
                        <tr>
                            <th scope="row">{{ $row['category']->name }}</th>
                            <td class="num">{{ kg($row['collected_kg']) }}</td>
                            <td class="num">{{ kg($row['sorted_kg']) }}</td>
                            <td class="num">{{ kg($row['rejected_kg']) }}</td>
                            <td class="num">{{ pct($row['recovery_rate']) }}</td>
                            <td class="num">{{ kg($row['sold_kg']) }}</td>
                            <td class="num">{{ rp($row['sold_amount']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total</td>
                        <td class="num">{{ kg($categories->sum('collected_kg')) }}</td>
                        <td class="num">{{ kg($categories->sum('sorted_kg')) }}</td>
                        <td class="num">{{ kg($categories->sum('rejected_kg')) }}</td>
                        <td class="num">{{ pct($metrics->recoveryRate()) }}</td>
                        <td class="num">{{ kg($categories->sum('sold_kg')) }}</td>
                        <td class="num">{{ rp($categories->sum('sold_amount')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </section>

    <section class="card" aria-labelledby="judul-sumber">
        <header><h2 id="judul-sumber">Sampah per Sumber</h2></header>
        <div class="table-wrap">
            <table>
                <caption class="visually-hidden">Total sampah per sumber</caption>
                <thead><tr><th scope="col">Sumber</th><th scope="col">Tipe</th><th scope="col" class="num">Terkumpul</th><th scope="col" class="num">Porsi</th></tr></thead>
                <tbody>
                    @php($total = max(0.0001, $metrics->totalCollectedKg()))
                    @foreach ($sources as $s)
                        <tr>
                            <th scope="row">{{ $s->name }}</th>
                            <td>{{ $s->type->label() }}</td>
                            <td class="num">{{ kg($s->collected_kg) }}</td>
                            <td class="num">{{ pct((float) $s->collected_kg / $total * 100) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
