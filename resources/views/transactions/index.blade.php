@extends('layouts.app', ['title' => 'Transaksi'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Ekonomi sirkular · Transaksi</p><h1>Transaksi Ekonomi Sirkular</h1>
        <p>Penjualan material terpilah ke vendor berizin. <span class="formula">Economic Recovery = Σ berat × harga satuan (jual)</span></p>
    </div>
    @can('transaction.manage')
        <a class="btn btn--primary" href="{{ route('transactions.create') }}">+ Catat transaksi</a>
    @endcan
</header>

<section class="card">
    <form class="filter" method="get" action="{{ route('transactions.index') }}">
        <div class="field">
            <label for="f-vendor">Vendor</label>
            <select id="f-vendor" name="vendor">
                <option value="">Semua vendor</option>
                @foreach ($vendors as $v)
                    <option value="{{ $v->id }}" @selected(($filters['vendor'] ?? null) == $v->id)>{{ $v->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="f-type">Jenis</label>
            <select id="f-type" name="type">
                <option value="">Semua jenis</option>
                @foreach ($types as $t)
                    <option value="{{ $t->value }}" @selected(($filters['type'] ?? null) === $t->value)>{{ $t->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label for="f-from">Dari</label><input type="date" id="f-from" name="from" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="f-to">Sampai</label><input type="date" id="f-to" name="to" value="{{ $filters['to'] ?? '' }}"></div>
        <div class="btn-row">
            <button class="btn" type="submit">Terapkan</button>
            <a class="btn" href="{{ route('transactions.index') }}">Reset</a>
        </div>
    </form>

    <p class="summary">
        <span>Economic Recovery (jual): <strong>{{ rp($salesAmount) }}</strong></span>
        <span>Pembelian: <strong>{{ rp($purchaseAmount) }}</strong></span>
        <span>Saldo: <strong>{{ rp($salesAmount - $purchaseAmount) }}</strong></span>
    </p>

    <div class="table-wrap">
        <table>
            <caption class="visually-hidden">Daftar transaksi</caption>
            <thead>
                <tr>
                    <th scope="col">#</th><th scope="col">Waktu</th><th scope="col">Vendor</th><th scope="col">Kategori</th>
                    <th scope="col">Jenis</th><th scope="col" class="num">Berat</th><th scope="col" class="num">Harga/kg</th>
                    <th scope="col" class="num">Total</th>
                    @can('transaction.manage')<th scope="col"><span class="visually-hidden">Aksi</span></th>@endcan
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td class="mono">{{ $t->id }}</td>
                        <td>{{ $t->transacted_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->vendor->name }}</td>
                        <td>{{ $t->category->name }}</td>
                        <td><span class="badge {{ $t->type->value === 'JUAL' ? 'badge--ok' : 'badge--info' }}">{{ $t->type->value }}</span></td>
                        <td class="num">{{ kg($t->weight_kg) }}</td>
                        <td class="num">{{ rp($t->unit_price) }}</td>
                        <td class="num">{{ rp($t->totalAmount()) }}</td>
                        @can('transaction.manage')
                            <td class="row-actions">
                                <a class="btn btn--sm" href="{{ route('transactions.edit', $t) }}">Ubah</a>
                                @include('partials.delete-button', ['action' => route('transactions.destroy', $t), 'confirm' => "Hapus transaksi #{$t->id}?"])
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="9" class="empty">Tidak ada transaksi untuk filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $transactions->links() }}
</section>
@endsection
