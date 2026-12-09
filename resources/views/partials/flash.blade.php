@foreach (['ok' => 'ok', 'warn' => 'warn', 'error' => 'bad'] as $key => $type)
    @if (session($key))
        <p class="alert alert--{{ $type }}" role="{{ $type === 'bad' ? 'alert' : 'status' }}">{{ session($key) }}</p>
    @endif
@endforeach
@if ($errors->any())
    <div class="alert alert--bad" role="alert">
        <strong>Data belum bisa disimpan.</strong> Periksa {{ $errors->count() }} isian yang ditandai merah di bawah.
    </div>
@endif
