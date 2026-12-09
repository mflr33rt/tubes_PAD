@extends('layouts.app', ['title' => 'Master TPS'])

@section('content')
<header class="page-header">
    <div><p class="app-eyebrow">Master data</p><h1>Master Data</h1><p>TPS dan utilisasinya. <span class="formula">Utilisasi = muatan ÷ kapasitas × 100</span></p></div>
    @can('masterdata.manage')<a class="btn btn--primary" href="{{ route('points.create') }}">+ Tambah TPS</a>@endcan
</header>
@include('partials.master-nav')

<section class="card">
    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar TPS</caption>
            <thead><tr><th scope="col">Nama</th><th scope="col">Lokasi</th><th scope="col" class="num">Kapasitas</th><th scope="col" class="num">Muatan</th><th scope="col" class="num">Utilisasi</th><th scope="col">Status</th>@can('masterdata.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan</tr></thead>
            <tbody>
                @foreach ($points as $p)
                    <tr>
                        <th scope="row">{{ $p->name }}</th>
                        <td>{{ $p->location }}</td>
                        <td class="num">{{ kg($p->capacity_kg, 0) }}</td>
                        <td class="num">{{ kg($p->currentLoadKg()) }}</td>
                        <td class="num">{{ pct($p->utilizationRate()) }}</td>
                        <td>
                            @if (! $p->active) <span class="badge badge--bad">Nonaktif</span>
                            @elseif ($p->isFull()) <span class="badge badge--warn">Hampir penuh</span>
                            @else <span class="badge badge--ok">Aktif</span> @endif
                        </td>
                        @can('masterdata.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('points.edit', $p) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('points.destroy', $p), 'confirm' => "Hapus {$p->name}?"])
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
