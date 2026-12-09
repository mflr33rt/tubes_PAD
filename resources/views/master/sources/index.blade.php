@extends('layouts.app', ['title' => 'Master Sumber'])

@section('content')
<header class="page-header">
    <div><p class="app-eyebrow">Master data</p><h1>Master Data</h1><p>Sumber sampah kampus.</p></div>
    @can('masterdata.manage')<a class="btn btn--primary" href="{{ route('sources.create') }}">+ Tambah sumber</a>@endcan
</header>
@include('partials.master-nav')

<section class="card">
    <form class="filter" method="get" action="{{ route('sources.index') }}" role="search">
        <div class="field"><label for="q">Cari nama / lokasi</label><input type="search" id="q" name="q" value="{{ $search }}"></div>
        <div class="btn-row"><button class="btn" type="submit">Cari</button></div>
    </form>
    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar sumber sampah</caption>
            <thead><tr><th scope="col">Nama</th><th scope="col">Tipe</th><th scope="col">Lokasi</th><th scope="col">Penanggung jawab</th><th scope="col" class="num">Pengumpulan</th><th scope="col">Status</th>@can('masterdata.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan</tr></thead>
            <tbody>
                @forelse ($sources as $s)
                    <tr>
                        <th scope="row">{{ $s->name }}</th>
                        <td>{{ $s->type->label() }}</td>
                        <td>{{ $s->location }}</td>
                        <td>{{ $s->contact_person ?? '–' }}</td>
                        <td class="num">{{ $s->collections_count }} · {{ kg($s->collected_kg, 1) }}</td>
                        <td>{!! $s->active ? '<span class="badge badge--ok">Aktif</span>' : '<span class="badge badge--bad">Nonaktif</span>' !!}</td>
                        @can('masterdata.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('sources.edit', $s) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('sources.destroy', $s), 'confirm' => "Hapus sumber {$s->name}?"])
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Sumber tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $sources->links() }}
</section>
@endsection
