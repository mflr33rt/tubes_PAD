@extends('layouts.app', ['title' => $transaction->exists ? 'Ubah Transaksi' : 'Catat Transaksi'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Ekonomi sirkular · Transaksi</p><h1>{{ $transaction->exists ? "Ubah Transaksi #{$transaction->id}" : 'Catat Transaksi' }}</h1>
        <p>Hanya vendor berizin yang bisa bertransaksi. Limbah B3 tidak boleh diperjualbelikan.</p>
    </div>
</header>

<section class="card card--form">
    <form class="form" method="post" novalidate
          action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}">
        @csrf
        @if ($transaction->exists) @method('PUT') @endif

        <div class="field-row">
            <div class="field @error('vendor_id') has-error @enderror">
                <label for="vendor_id">Vendor</label>
                <select id="vendor_id" name="vendor_id" required>
                    <option value="">— Pilih vendor —</option>
                    @foreach ($vendors as $v)
                        <option value="{{ $v->id }}" @selected(old('vendor_id', $transaction->vendor_id) == $v->id)>
                            {{ $v->name }}{{ $v->licensed ? '' : ' (belum berizin)' }}
                        </option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'vendor_id'])
            </div>
            <div class="field @error('waste_category_id') has-error @enderror">
                <label for="waste_category_id">Kategori material</label>
                <select id="waste_category_id" name="waste_category_id" required>
                    <option value="">— Pilih kategori —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('waste_category_id', $transaction->waste_category_id) == $cat->id)>
                            {{ $cat->name }} (default {{ rp($cat->default_price_per_kg) }}/kg)
                        </option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'waste_category_id'])
            </div>
            <div class="field @error('type') has-error @enderror">
                <label for="type">Jenis transaksi</label>
                <select id="type" name="type" required>
                    @foreach ($types as $t)
                        <option value="{{ $t->value }}" @selected(old('type', $transaction->type?->value) === $t->value)>{{ $t->label() }}</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'type'])
            </div>
        </div>

        <div class="field-row">
            <div class="field @error('weight_kg') has-error @enderror">
                <label for="weight_kg">Berat (kg)</label>
                <input type="number" id="weight_kg" name="weight_kg" step="0.01" min="0.01" required value="{{ old('weight_kg', $transaction->weight_kg) }}">
                @include('partials.field-error', ['name' => 'weight_kg'])
            </div>
            <div class="field @error('unit_price') has-error @enderror">
                <label for="unit_price">Harga satuan (Rp/kg)</label>
                <input type="number" id="unit_price" name="unit_price" step="1" min="0" required value="{{ old('unit_price', $transaction->unit_price) }}">
                @include('partials.field-error', ['name' => 'unit_price'])
            </div>
            <div class="field @error('transacted_at') has-error @enderror">
                <label for="transacted_at">Waktu transaksi</label>
                <input type="datetime-local" id="transacted_at" name="transacted_at" required value="{{ old('transacted_at', $transaction->transacted_at?->format('Y-m-d\TH:i')) }}">
                @include('partials.field-error', ['name' => 'transacted_at'])
            </div>
        </div>

        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('transactions.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
