@extends('layouts.app', ['title' => $vendor->exists ? 'Ubah Vendor' : 'Tambah Vendor'])

@section('content')
<header class="page-header"><div><p class="app-eyebrow">Master data</p><h1>{{ $vendor->exists ? "Ubah Vendor: {$vendor->name}" : 'Tambah Vendor' }}</h1></div></header>
<section class="card card--form">
    <form class="form" method="post" novalidate action="{{ $vendor->exists ? route('vendors.update', $vendor) : route('vendors.store') }}">
        @csrf
        @if ($vendor->exists) @method('PUT') @endif
        <div class="field-row">
            <div class="field @error('name') has-error @enderror">
                <label for="name">Nama vendor</label>
                <input type="text" id="name" name="name" maxlength="100" required value="{{ old('name', $vendor->name) }}">
                @include('partials.field-error', ['name' => 'name'])
            </div>
            <div class="field @error('type') has-error @enderror">
                <label for="type">Tipe</label>
                <select id="type" name="type" required>
                    <option value="">— Pilih tipe —</option>
                    @foreach ($types as $t)
                        <option value="{{ $t->value }}" @selected(old('type', $vendor->type?->value) === $t->value)>{{ $t->label() }}</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'type'])
            </div>
            <div class="field @error('phone') has-error @enderror">
                <label for="phone">Telepon <span class="field__hint">(opsional)</span></label>
                <input type="tel" id="phone" name="phone" maxlength="30" value="{{ old('phone', $vendor->phone) }}">
                @include('partials.field-error', ['name' => 'phone'])
            </div>
        </div>
        <label class="check"><input type="checkbox" name="licensed" value="1" @checked(old('licensed', $vendor->licensed))> Sudah memiliki izin pengelolaan sampah</label>
        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('vendors.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
