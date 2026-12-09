@extends('layouts.app', ['title' => 'Master Kategori'])

@section('content')
<header class="page-header">
    <div><p class="app-eyebrow">Master data</p><h1>Master Data</h1><p>Kategori sampah dan harga default per kg.</p></div>
    @can('masterdata.manage')<a class="btn btn--primary" href="{{ route('categories.create') }}">+ Tambah kategori</a>@endcan
</header>
@include('partials.master-nav')

<section class="card">
    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar kategori sampah</caption>
            <thead><tr><th scope="col">Kode</th><th scope="col">Nama</th><th scope="col">Sifat</th><th scope="col" class="num">Harga default</th><th scope="col" class="num">Dipakai</th>@can('masterdata.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan</tr></thead>
            <tbody>
                @foreach ($categories as $c)
                    <tr>
                        <td class="mono">{{ $c->code }}</td>
                        <th scope="row">{{ $c->name }}</th>
                        <td>
                            @if ($c->is_hazardous) <span class="badge badge--bad">B3</span>
                            @elseif ($c->is_residue) <span class="badge badge--warn">Residu</span>
                            @else <span class="badge badge--ok">Bisa didaur ulang</span> @endif
                        </td>
                        <td class="num">{{ rp($c->default_price_per_kg) }}/kg</td>
                        <td class="num">{{ $c->collections_count + $c->sortings_count + $c->transactions_count }} data</td>
                        @can('masterdata.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('categories.edit', $c) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('categories.destroy', $c), 'confirm' => "Hapus kategori {$c->name}?"])
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
