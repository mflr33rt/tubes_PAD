<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\CollectionPointRequest;
use App\Models\CollectionPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CollectionPointController extends Controller
{
    public function index(): View
    {
        return view('master.points.index', [
            'points' => CollectionPoint::withLoad()->withCount('collections')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('master.points.form', ['point' => new CollectionPoint(['active' => true])]);
    }

    public function store(CollectionPointRequest $request): RedirectResponse
    {
        $point = CollectionPoint::create($request->validated());

        return redirect()->route('points.index')->with('ok', "TPS \"{$point->name}\" ditambahkan.");
    }

    public function edit(CollectionPoint $point): View
    {
        return view('master.points.form', ['point' => $point]);
    }

    public function update(CollectionPointRequest $request, CollectionPoint $point): RedirectResponse
    {
        $point->update($request->validated());

        return redirect()->route('points.index')->with('ok', "TPS \"{$point->name}\" diperbarui.");
    }

    public function destroy(CollectionPoint $point): RedirectResponse
    {
        return $this->deleteSafely($point, "TPS \"{$point->name}\"", 'points.index', [
            'collections' => 'pengumpulan', 'sortings' => 'pemilahan',
        ]);
    }
}
