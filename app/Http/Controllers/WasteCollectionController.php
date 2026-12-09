<?php

namespace App\Http\Controllers;

use App\Http\Requests\WasteCollectionRequest;
use App\Models\CollectionPoint;
use App\Models\Source;
use App\Models\WasteCategory;
use App\Models\WasteCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD pengumpulan sampah (sumber → TPS). */
class WasteCollectionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'point' => ['nullable', 'integer'],
            'source' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $query = WasteCollection::with(['source', 'collectionPoint', 'category', 'user'])
            ->when($filters['point'] ?? null, fn ($q, $id) => $q->where('collection_point_id', $id))
            ->when($filters['source'] ?? null, fn ($q, $id) => $q->where('source_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('collected_at', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('collected_at', '<=', $d));

        return view('collections.index', [
            'collections' => (clone $query)->latest('collected_at')->paginate(15)->withQueryString(),
            'totalKg' => (float) (clone $query)->sum('weight_kg'),
            'points' => CollectionPoint::orderBy('name')->get(),
            'sources' => Source::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('collections.form', $this->formData(new WasteCollection(['collected_at' => now()])));
    }

    public function store(WasteCollectionRequest $request): RedirectResponse
    {
        $collection = WasteCollection::create($request->validated() + ['user_id' => $request->user()->id]);
        $point = CollectionPoint::find($collection->collection_point_id);

        $redirect = redirect()->route('collections.index')
            ->with('ok', sprintf('Pengumpulan %s kg ke %s tersimpan.', $this->kg($collection->weight_kg), $point->name));
        if ($point->isFull()) {
            $redirect->with('warn', sprintf('%s kini terisi %s%%. Segera jadwalkan pemilahan.', $point->name, $this->kg($point->utilizationRate())));
        }

        return $redirect;
    }

    public function edit(WasteCollection $collection): View
    {
        return view('collections.form', $this->formData($collection));
    }

    public function update(WasteCollectionRequest $request, WasteCollection $collection): RedirectResponse
    {
        $collection->update($request->validated());

        return redirect()->route('collections.index')->with('ok', "Pengumpulan #{$collection->id} diperbarui.");
    }

    public function destroy(WasteCollection $collection): RedirectResponse
    {
        $point = $collection->collectionPoint;
        // Muatan TPS tidak boleh negatif: pengumpulan yang sudah dipilah tidak bisa dihapus.
        if ($collection->weight_kg > $point->currentLoadKg() + 0.001) {
            return back()->with('error', sprintf(
                'Pengumpulan #%d tidak bisa dihapus: sebagian sampahnya sudah dipilah (muatan %s saat ini %s kg).',
                $collection->id, $point->name, $this->kg($point->currentLoadKg())
            ));
        }
        $collection->delete();

        return redirect()->route('collections.index')->with('ok', "Pengumpulan #{$collection->id} dihapus.");
    }

    private function formData(WasteCollection $collection): array
    {
        return [
            'collection' => $collection,
            'sources' => Source::where('active', true)->orWhere('id', $collection->source_id)->orderBy('name')->get(),
            'points' => CollectionPoint::withLoad()->where('active', true)->orWhere('id', $collection->collection_point_id)->orderBy('name')->get(),
            'categories' => WasteCategory::orderBy('name')->get(),
        ];
    }

    private function kg(float $value): string
    {
        return number_format($value, 2, ',', '.');
    }
}
