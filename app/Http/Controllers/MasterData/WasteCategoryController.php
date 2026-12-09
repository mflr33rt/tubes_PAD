<?php

namespace App\Http\Controllers\MasterData;

use App\Http\Controllers\Controller;
use App\Http\Requests\WasteCategoryRequest;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    public function index(): View
    {
        return view('master.categories.index', [
            'categories' => WasteCategory::withCount(['collections', 'sortings', 'transactions'])->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('master.categories.form', ['category' => new WasteCategory]);
    }

    public function store(WasteCategoryRequest $request): RedirectResponse
    {
        $category = WasteCategory::create($request->validated());

        return redirect()->route('categories.index')->with('ok', "Kategori \"{$category->name}\" ditambahkan.");
    }

    public function edit(WasteCategory $category): View
    {
        return view('master.categories.form', ['category' => $category]);
    }

    public function update(WasteCategoryRequest $request, WasteCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')->with('ok', "Kategori \"{$category->name}\" diperbarui.");
    }

    public function destroy(WasteCategory $category): RedirectResponse
    {
        return $this->deleteSafely($category, "Kategori \"{$category->name}\"", 'categories.index', [
            'collections' => 'pengumpulan', 'sortings' => 'pemilahan', 'transactions' => 'transaksi',
        ]);
    }
}
