<?php

namespace App\Http\Controllers;

use App\Http\Requests\SortingRequest;
use App\Models\CollectionPoint;
use App\Models\Sorting;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD pemilahan + Recovery Rate & Residual Waste Alert. */
class SortingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'point' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $query = Sorting::with(['collectionPoint', 'category', 'user'])
            ->when($filters['point'] ?? null, fn ($q, $id) => $q->where('collection_point_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('sorted_at', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('sorted_at', '<=', $d));

        $sorted = (float) (clone $query)->sum('sorted_kg');
        $rejected = (float) (clone $query)->sum('rejected_kg');

        return view('sortings.index', [
            'sortings' => (clone $query)->latest('sorted_at')->paginate(15)->withQueryString(),
            'sortedKg' => $sorted,
            'rejectedKg' => $rejected,
            'recoveryRate' => $sorted + $rejected > 0 ? round($sorted / ($sorted + $rejected) * 100, 2) : 0,
            'points' => CollectionPoint::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('sortings.form', $this->formData(new Sorting(['sorted_at' => now(), 'rejected_kg' => 0])));
    }

    public function store(SortingRequest $request): RedirectResponse
    {
        $sorting = Sorting::create($request->validated() + ['user_id' => $request->user()->id]);

        return $this->afterSave($sorting, "Pemilahan #{$sorting->id} tersimpan");
    }

    public function edit(Sorting $sorting): View
    {
        return view('sortings.form', $this->formData($sorting));
    }

    public function update(SortingRequest $request, Sorting $sorting): RedirectResponse
    {
        $sorting->update($request->validated());

        return $this->afterSave($sorting, "Pemilahan #{$sorting->id} diperbarui");
    }

    public function destroy(Sorting $sorting): RedirectResponse
    {
        $point = $sorting->collectionPoint;
        // Menghapus pemilahan mengembalikan beratnya ke muatan TPS; tolak bila kapasitas terlampaui.
        if ($point->currentLoadKg() + $sorting->totalInputKg() > $point->capacity_kg + 0.001) {
            return back()->with('error', "Pemilahan #{$sorting->id} tidak bisa dihapus: muatan {$point->name} akan melebihi kapasitas.");
        }
        $sorting->delete();

        return redirect()->route('sortings.index')->with('ok', "Pemilahan #{$sorting->id} dihapus.");
    }

    private function afterSave(Sorting $sorting, string $message): RedirectResponse
    {
        $redirect = redirect()->route('sortings.index')
            ->with('ok', sprintf('%s: recovery rate %s%%.', $message, number_format($sorting->recoveryRate(), 2, ',', '.')));
        if ($sorting->isResidualAlert()) {
            $redirect->with('warn', sprintf('Residual Waste Alert: residu %s%% melebihi ambang %s%%.',
                number_format($sorting->residualRate(), 2, ',', '.'), Sorting::RESIDUAL_ALERT_THRESHOLD));
        }

        return $redirect;
    }

    private function formData(Sorting $sorting): array
    {
        return [
            'sorting' => $sorting,
            'points' => CollectionPoint::withLoad()->orderBy('name')->get(),
            'categories' => WasteCategory::where('is_residue', false)->orWhere('id', $sorting->waste_category_id)->orderBy('name')->get(),
        ];
    }
}
