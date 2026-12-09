<form method="post" action="{{ $action }}" data-confirm="{{ $confirm }}">
    @csrf
    @method('DELETE')
    <button class="btn btn--sm btn--danger" type="submit">Hapus</button>
</form>
