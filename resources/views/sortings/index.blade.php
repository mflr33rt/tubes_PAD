@extends('layouts.app', ['title' => 'Pemilahan'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Operasional · Pemilahan</p><h1>Pemilahan Sampah</h1>
        <p>Hasil pemilahan di TPS. <span class="formula">Recovery Rate = terpilah ÷ (terpilah + residu) × 100</span></p>
    </div>
    @can('sorting.manage')
        <a class="btn btn--primary" href="{{ route('sortings.create') }}">+ Catat pemilahan</a>
    @endcan
</header>

<section class="card">
    <form class="filter" method="get" action="{{ route('sortings.index') }}">
        <div class="field">
            <label for="f-point">TPS</label>
            <select id="f-point" name="point">
                <option value="">Semua TPS</option>
                @foreach ($points as $p)
                    <option value="{{ $p->id }}" @selected(($filters['point'] ?? null) == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label for="f-from">Dari</label><input type="date" id="f-from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="f-to">Sampai</label><input type="date" id="f-to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="btn-row">
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn" href="{{ route('sortings.index') }}">Reset</a>
        </div>
    </form>

    <p class="summary">
        <span>Terpilah: <strong>{{ kg($sortedKg) }}</strong></span>
        <span>Residu: <strong>{{ kg($rejectedKg) }}</strong></span>
        <span>Recovery Rate: <strong>{{ pct($recoveryRate, 2) }}</strong></span>
    </p>

    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar pemilahan</caption>
            <thead>
                <tr>
                    <th scope="col">#</th><th scope="col">Waktu</th><th scope="col">TPS</th><th scope="col">Kategori</th>
                    <th scope="col" class="num">Terpilah</th><th scope="col" class="num">Residu</th>
                    <th scope="col" class="num">Recovery</th><th scope="col">Status</th>
                    @can('sorting.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($sortings as $s)
                    <tr>
                        <td class="mono">{{ $s->id }}</td>
                        <td>{{ $s->sorted_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $s->collectionPoint->name }}</td>
                        <td>{{ $s->category->name }}</td>
                        <td class="num">{{ kg($s->sorted_kg) }}</td>
                        <td class="num">{{ kg($s->rejected_kg) }}</td>
                        <td class="num">{{ pct($s->recoveryRate()) }}</td>
                        <td>
                            @if ($s->isResidualAlert())
                                <span class="badge badge--warn">Residu {{ pct($s->residualRate(), 0) }}</span>
                            @else
                                <span class="badge badge--ok">Normal</span>
                            @endif
                        </td>
                        @can('sorting.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('sortings.edit', $s) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('sortings.destroy', $s), 'confirm' => "Hapus pemilahan #{$s->id}?"])
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">Tidak ada data pemilahan untuk filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $sortings->links() }}
</section>
@endsection
