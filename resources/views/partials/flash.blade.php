@php($flashes = collect(['ok' => 'ok', 'warn' => 'warn', 'error' => 'bad'])->filter(fn ($t, $k) => session($k)))
@if ($flashes->isNotEmpty() || $errors->any())
    <div class="app-flash">
        @foreach ($flashes as $key => $type)
            <p class="alert alert--{{ $type }}" role="{{ $type === 'bad' ? 'alert' : 'status' }}">{{ session($key) }}</p>
        @endforeach
        @if ($errors->any())
            <p class="alert alert--bad" role="alert">
                <strong>Data belum bisa disimpan.</strong> Periksa {{ $errors->count() }} isian yang ditandai merah di bawah.
            </p>
        @endif
    </div>
@endif
