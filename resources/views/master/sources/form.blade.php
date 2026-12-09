@extends('layouts.app', ['title' => $source->exists ? 'Ubah Sumber' : 'Tambah Sumber'])

@section('content')
<header class="page-header"><div><p class="app-eyebrow">Master data</p><h1>{{ $source->exists ? "Ubah Sumber: {$source->name}" : 'Tambah Sumber' }}</h1></div></header>
<section class="card card--form">
    <form class="form" method="post" novalidate action="{{ $source->exists ? route('sources.update', $source) : route('sources.store') }}">
        @csrf
        @if ($source->exists) @method('PUT') @endif
        <div class="field-row">
            <div class="field @error('name') has-error @enderror">
                <label for="name">Nama sumber</label>
                <input type="text" id="name" name="name" maxlength="100" required value="{{ old('name', $source->name) }}">
                @include('partials.field-error', ['name' => 'name'])
            </div>
            <div class="field @error('type') has-error @enderror">
                <label for="type">Tipe</label>
                <select id="type" name="type" required>
                    <option value="">— Pilih tipe —</option>
                    @foreach ($types as $t)
                        <option value="{{ $t->value }}" @selected(old('type', $source->type?->value) === $t->value)>{{ $t->label() }}</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'type'])
            </div>
        </div>
        <div class="field-row">
            <div class="field @error('location') has-error @enderror">
                <label for="location">Lokasi</label>
                <input type="text" id="location" name="location" maxlength="150" required value="{{ old('location', $source->location) }}">
                @include('partials.field-error', ['name' => 'location'])
            </div>
            <div class="field @error('contact_person') has-error @enderror">
                <label for="contact_person">Penanggung jawab <span class="field__hint">(opsional)</span></label>
                <input type="text" id="contact_person" name="contact_person" maxlength="100" value="{{ old('contact_person', $source->contact_person) }}">
                @include('partials.field-error', ['name' => 'contact_person'])
            </div>
        </div>
        <label class="check"><input type="checkbox" name="active" value="1" @checked(old('active', $source->active))> Aktif (bisa dipilih saat pengumpulan)</label>
        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('sources.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
