@extends('layouts.app', ['title' => 'Master Vendor'])

@section('content')
<header class="page-header">
    <div><p class="app-eyebrow">Master data</p><h1>Master Data</h1><p>Mitra ekonomi sirkular. Hanya vendor berizin yang bisa bertransaksi.</p></div>
    @can('masterdata.manage')<a class="btn btn--primary" href="{{ route('vendors.create') }}">+ Tambah vendor</a>@endcan
</header>
@include('partials.master-nav')

<section class="card">
    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar vendor</caption>
            <thead><tr><th scope="col">Nama</th><th scope="col">Tipe</th><th scope="col">Telepon</th><th scope="col">Izin</th><th scope="col" class="num">Transaksi</th><th scope="col" class="num">Total jual</th>@can('masterdata.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan</tr></thead>
            <tbody>
                @foreach ($vendors as $v)
                    <tr>
                        <th scope="row">{{ $v->name }}</th>
                        <td>{{ $v->type->label() }}</td>
                        <td>{{ $v->phone ?? '–' }}</td>
                        <td>{!! $v->licensed ? '<span class="badge badge--ok">Berizin</span>' : '<span class="badge badge--bad">Belum berizin</span>' !!}</td>
                        <td class="num">{{ $v->transactions_count }}</td>
                        <td class="num">{{ rp($v->sales_amount) }}</td>
                        @can('masterdata.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('vendors.edit', $v) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('vendors.destroy', $v), 'confirm' => "Hapus vendor {$v->name}?"])
                            </td>
                        @endcan
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
