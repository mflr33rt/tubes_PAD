<nav aria-label="Jenis master data">
    <ul class="tabs">
        @foreach ([['sources', 'Sumber Sampah', 'apartment'], ['points', 'TPS', 'delete'], ['categories', 'Kategori & Harga', 'category'], ['vendors', 'Vendor', 'storefront']] as [$r, $label, $icon])
            <li><a href="{{ route($r.'.index') }}" @if (request()->routeIs($r.'.*')) aria-current="page" @endif><span class="ico" aria-hidden="true">{{ $icon }}</span>{{ $label }}</a></li>
        @endforeach
    </ul>
</nav>
