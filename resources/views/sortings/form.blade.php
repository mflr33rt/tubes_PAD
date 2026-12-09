@extends('layouts.app', ['title' => $sorting->exists ? 'Ubah Pemilahan' : 'Catat Pemilahan'])

@section('content')
<header class="page-header">
    <div>
        <p class="app-eyebrow">Operasional · Pemilahan</p><h1>{{ $sorting->exists ? "Ubah Pemilahan #{$sorting->id}" : 'Catat Pemilahan' }}</h1>
        <p>Total terpilah + residu harus lebih dari 0 kg dan tidak melebihi muatan TPS saat ini.</p>
    </div>
</header>

<section class="card card--form">
    <form class="form" method="post" novalidate
          action="{{ $sorting->exists ? route('sortings.update', $sorting) : route('sortings.store') }}">
        @csrf
        @if ($sorting->exists) @method('PUT') @endif

        <div class="field-row">
            <div class="field @error('collection_point_id') has-error @enderror">
                <label for="collection_point_id">TPS</label>
                <select id="collection_point_id" name="collection_point_id" required>
                    <option value="">— Pilih TPS —</option>
                    @foreach ($points as $p)
                        <option value="{{ $p->id }}" @selected(old('collection_point_id', $sorting->collection_point_id) == $p->id)>
                            {{ $p->name }} — muatan {{ kg($p->currentLoadKg(), 1) }}
                        </option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'collection_point_id'])
            </div>
            <div class="field @error('waste_category_id') has-error @enderror">
                <label for="waste_category_id">Kategori hasil pilahan</label>
                <select id="waste_category_id" name="waste_category_id" required>
                    <option value="">— Pilih kategori —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('waste_category_id', $sorting->waste_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @include('partials.field-error', ['name' => 'waste_category_id'])
            </div>
        </div>

        <div class="field-row">
            <div class="field @error('sorted_kg') has-error @enderror">
                <label for="sorted_kg">Berat terpilah (kg)</label>
                <input type="number" id="sorted_kg" name="sorted_kg" step="0.01" min="0" required value="{{ old('sorted_kg', $sorting->sorted_kg) }}">
                <span class="field__hint">Bagian yang bisa dimanfaatkan / dijual.</span>
                @include('partials.field-error', ['name' => 'sorted_kg'])
            </div>
            <div class="field @error('rejected_kg') has-error @enderror">
                <label for="rejected_kg">Berat residu (kg)</label>
                <input type="number" id="rejected_kg" name="rejected_kg" step="0.01" min="0" required value="{{ old('rejected_kg', $sorting->rejected_kg) }}">
                <span class="field__hint">Peringatan muncul bila residu &gt; 30% dari total.</span>
                @include('partials.field-error', ['name' => 'rejected_kg'])
            </div>
            <div class="field @error('sorted_at') has-error @enderror">
                <label for="sorted_at">Waktu pemilahan</label>
                <input type="datetime-local" id="sorted_at" name="sorted_at" required value="{{ old('sorted_at', $sorting->sorted_at?->format('Y-m-d\TH:i')) }}">
                @include('partials.field-error', ['name' => 'sorted_at'])
            </div>
        </div>

        <div class="btn-row">
            <button class="btn btn--primary" type="submit">Simpan</button>
            <a class="btn" href="{{ route('sortings.index') }}">Batal</a>
        </div>
    </form>
</section>
@endsection
