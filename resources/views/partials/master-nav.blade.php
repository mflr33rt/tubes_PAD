<nav class="subnav" aria-label="Jenis master data">
    <a href="{{ route('sources.index') }}" @if (request()->routeIs('sources.*')) aria-current="page" @endif>Sumber</a>
    <a href="{{ route('points.index') }}" @if (request()->routeIs('points.*')) aria-current="page" @endif>TPS</a>
    <a href="{{ route('categories.index') }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif>Kategori Sampah</a>
    <a href="{{ route('vendors.index') }}" @if (request()->routeIs('vendors.*')) aria-current="page" @endif>Vendor</a>
</nav>
