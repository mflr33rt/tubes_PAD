@extends('layouts.app', ['title' => $point->exists ? 'Ubah TPS' : 'Tambah TPS'])

@section('content')
<header class="page-header"><div><p class="app-eyebrow">Master data</p><h1>{{ $point->exists ? "Ubah TPS: {$point->name}" : 'Tambah TPS' }}</h1></div></header>
<section class="card card--form">
    <form class="form" method="post" novalidate action="{{ $point->exists ? route('points.update', $point) : route('points.store') }}">
        @csrf
        @if ($point->exists) @method('PUT') @endif
        <div class="field-row">
            <div class="field @error('name') has-error @enderror">
                <label for="name">Nama TPS</label>
                <input type="text" id="name" name="name" maxlength="100" required value="{{ old('name', $point->name) }}">
                @include('partials.field-error', ['name' => 'name'])
            </div>
            <div class="field @error('location') has-error @enderror">
                <label for="location">Lokasi</label>
                <input type="text" id="location" name="location" maxlength="150" required value="{{ old('location', $point->location) }}">
                @include('partials.field-error', ['name' => 'location'])
            </div>
            <div class="field @error('capacity_kg') has-error @enderror">
                <label for="capacity_kg">Kapasitas (kg)</label>
                <input type="number" id="capacity_kg" name="capacity_kg" step="0.01" min="0.01" required value="{{ old('capacity_kg', $point->capacity_kg) }}">
                @if ($point->exists)<span class="field__hint">Muatan saat ini {{ kg($point->currentLoadKg()) }}.</span>@endif
                @include('partials.field-error', ['name' => 'capacity_kg'])
            </div>
        </div>
        <label class="check"><input type="checkbox" name="active" value="1" @checked(old('active', $point->active))> Aktif (bisa menerima pengumpulan)</label>
        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('points.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
