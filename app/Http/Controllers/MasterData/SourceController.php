<?php

namespace App\Http\Controllers\MasterData;

use App\Enums\SourceType;
use App\Http\Controllers\Controller;
use App\Http\Requests\SourceRequest;
use App\Models\Source;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SourceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('master.sources.index', [
            'sources' => Source::withCount('collections')
                ->withSum('collections as collected_kg', 'weight_kg')
                ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('location', 'like', "%{$search}%"))
                ->orderBy('name')->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('master.sources.form', ['source' => new Source(['active' => true]), 'types' => SourceType::cases()]);
    }

    public function store(SourceRequest $request): RedirectResponse
    {
        $source = Source::create($request->validated());

        return redirect()->route('sources.index')->with('ok', "Sumber \"{$source->name}\" ditambahkan.");
    }

    public function edit(Source $source): View
    {
        return view('master.sources.form', ['source' => $source, 'types' => SourceType::cases()]);
    }

    public function update(SourceRequest $request, Source $source): RedirectResponse
    {
        $source->update($request->validated());

        return redirect()->route('sources.index')->with('ok', "Sumber \"{$source->name}\" diperbarui.");
    }

    public function destroy(Source $source): RedirectResponse
    {
        return $this->deleteSafely($source, "Sumber \"{$source->name}\"", 'sources.index', ['collections' => 'pengumpulan']);
    }
}
