@extends('layouts.app', ['title' => $collection->exists ? 'Ubah Pengumpulan' : 'Catat Pengumpulan'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Operasional · Pengumpulan</p><h1>{{ $collection->exists ? "Ubah Pengumpulan #{$collection->id}" : 'Catat Pengumpulan' }}</h1>
        <p>Berat harus lebih dari 0 kg dan tidak melebihi sisa kapasitas TPS.</p>
    </div>
</header>

<section class="card card--form">
    <form class="form" method="post" novalidate
          action="{{ $collection->exists ? route('collections.update', $collection) : route('collections.store') }}">
        @csrf
        @if ($collection->exists) @method('PUT') @endif

        <div class="field-row">
            <div class="field @error('source_id') has-error @enderror">
                <label for="source_id">Sumber</label>
                <select id="source_id" name="source_id" required>
                    <option value="">— Pilih sumber —</option>
                    @foreach ($sources as $s)
                        <option value="{{ $s->id }}" @selected(old('source_id', $collection->source_id) == $s->id)>{{ $s->name }} ({{ $s->type->label() }})</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'source_id'])
            </div>
            <div class="field @error('collection_point_id') has-error @enderror">
                <label for="collection_point_id">TPS tujuan</label>
                <select id="collection_point_id" name="collection_point_id" required>
                    <option value="">— Pilih TPS —</option>
                    @foreach ($points as $p)
                        <option value="{{ $p->id }}" @selected(old('collection_point_id', $collection->collection_point_id) == $p->id)>
                            {{ $p->name }} — sisa {{ kg($p->remainingKg(), 1) }} ({{ pct($p->utilizationRate()) }} terisi)
                        </option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'collection_point_id'])
            </div>
        </div>

        <div class="field-row">
            <div class="field @error('waste_category_id') has-error @enderror">
                <label for="waste_category_id">Kategori sampah</label>
                <select id="waste_category_id" name="waste_category_id" required>
                    <option value="">— Pilih kategori —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('waste_category_id', $collection->waste_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'waste_category_id'])
            </div>
            <div class="field @error('weight_kg') has-error @enderror">
                <label for="weight_kg">Berat (kg)</label>
                <input type="number" id="weight_kg" name="weight_kg" step="0.01" min="0.01" required
                       value="{{ old('weight_kg', $collection->weight_kg) }}">
                @include('partials.field-error', ['name' => 'weight_kg'])
            </div>
            <div class="field @error('collected_at') has-error @enderror">
                <label for="collected_at">Waktu pengumpulan</label>
                <input type="datetime-local" id="collected_at" name="collected_at" required
                       value="{{ old('collected_at', $collection->collected_at?->format('Y-m-d\TH:i')) }}">
                @include('partials.field-error', ['name' => 'collected_at'])
            </div>
        </div>

        <div class="field @error('note') has-error @enderror">
            <label for="note">Catatan <span class="field__hint">(opsional)</span></label>
            <textarea id="note" name="note" maxlength="255">{{ old('note', $collection->note) }}</textarea>
            @include('partials.field-error', ['name' => 'note'])
        </div>

        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('collections.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
