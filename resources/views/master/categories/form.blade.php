@extends('layouts.app', ['title' => $category->exists ? 'Ubah Kategori' : 'Tambah Kategori'])

@section('content')
<header class="page-header"><div><p class="app-eyebrow">Master data</p><h1>{{ $category->exists ? "Ubah Kategori: {$category->name}" : 'Tambah Kategori' }}</h1></div></header>
<section class="card card--form">
    <form class="form" method="post" novalidate action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="field-row">
            <div class="field @error('code') has-error @enderror">
                <label for="code">Kode</label>
                <input type="text" id="code" name="code" maxlength="20" required value="{{ old('code', $category->code) }}">
                <span class="field__hint">Huruf kapital/angka, mis. PLS.</span>
                @include('partials.field-error', ['name' => 'code'])
            </div>
            <div class="field @error('name') has-error @enderror">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" maxlength="60" required value="{{ old('name', $category->name) }}">
                @include('partials.field-error', ['name' => 'name'])
            </div>
            <div class="field @error('default_price_per_kg') has-error @enderror">
                <label for="default_price_per_kg">Harga default (Rp/kg)</label>
                <input type="number" id="default_price_per_kg" name="default_price_per_kg" step="1" min="0" required value="{{ old('default_price_per_kg', $category->default_price_per_kg ?? 0) }}">
                @include('partials.field-error', ['name' => 'default_price_per_kg'])
            </div>
        </div>
        <label class="check"><input type="checkbox" name="is_residue" value="1" @checked(old('is_residue', $category->is_residue))> Residu (tidak dihitung pada Waste Diversion Rate)</label>
        <label class="check"><input type="checkbox" name="is_hazardous" value="1" @checked(old('is_hazardous', $category->is_hazardous))> Limbah B3 (tidak boleh diperjualbelikan)</label>
        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('categories.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
