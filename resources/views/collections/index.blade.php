@extends('layouts.app', ['title' => 'Pengumpulan'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Operasional · Pengumpulan</p><h1>Pengumpulan Sampah</h1>
        <p>Catatan sampah yang diangkut dari sumber ke TPS.</p>
    </div>
    @can('collection.manage')
        <a class="btn btn--primary" href="{{ route('collections.create') }}">+ Catat pengumpulan</a>
    @endcan
</header>

<section class="card">
    <form class="filter" method="get" action="{{ route('collections.index') }}">
        <div class="field">
            <label for="f-point">TPS</label>
            <select id="f-point" name="point">
                <option value="">Semua TPS</option>
                @foreach ($points as $p)
                    <option value="{{ $p->id }}" @selected(($filters['point'] ?? null) == $p->id)>{{ $p->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="f-source">Sumber</label>
            <select id="f-source" name="source">
                <option value="">Semua sumber</option>
                @foreach ($sources as $s)
                    <option value="{{ $s->id }}" @selected(($filters['source'] ?? null) == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label for="f-from">Dari</label><input type="date" id="f-from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="f-to">Sampai</label><input type="date" id="f-to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="btn-row">
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn" href="{{ route('collections.index') }}">Reset</a>
        </div>
    </form>

    <p class="summary">
        <span>Jumlah catatan: <strong>{{ $collections->total() }}</strong></span>
        <span>Total berat: <strong>{{ kg($totalKg) }}</strong></span>
    </p>

    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar pengumpulan sampah</caption>
            <thead>
                <tr>
                    <th scope="col">#</th><th scope="col">Waktu</th><th scope="col">Sumber</th><th scope="col">TPS</th>
                    <th scope="col">Kategori</th><th scope="col" class="num">Berat</th><th scope="col">Petugas</th>
                    @can('collection.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($collections as $c)
                    <tr>
                        <td class="mono">{{ $c->id }}</td>
                        <td>{{ $c->collected_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $c->source->name }}</td>
                        <td>{{ $c->collectionPoint->name }}</td>
                        <td>{{ $c->category->name }}</td>
                        <td class="num">{{ kg($c->weight_kg) }}</td>
                        <td>{{ $c->user->name }}</td>
                        @can('collection.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('collections.edit', $c) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('collections.destroy', $c), 'confirm' => "Hapus pengumpulan #{$c->id}?"])
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="8" class="empty">Tidak ada data pengumpulan untuk filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $collections->links() }}
</section>
@endsection
