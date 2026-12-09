<?php

namespace App\Http\Controllers\MasterData;

use App\Enums\VendorType;
use App\Http\Controllers\Controller;
use App\Http\Requests\VendorRequest;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VendorController extends Controller
{
    public function index(): View
    {
        return view('master.vendors.index', [
            'vendors' => Vendor::withCount('transactions')
                ->withSum(['transactions as sales_amount' => fn ($q) => $q->where('type', 'JUAL')], DB::raw('weight_kg * unit_price'))
                ->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('master.vendors.form', ['vendor' => new Vendor(['licensed' => true]), 'types' => VendorType::cases()]);
    }

    public function store(VendorRequest $request): RedirectResponse
    {
        $vendor = Vendor::create($request->validated());

        return redirect()->route('vendors.index')->with('ok', "Vendor \"{$vendor->name}\" ditambahkan.");
    }

    public function edit(Vendor $vendor): View
    {
        return view('master.vendors.form', ['vendor' => $vendor, 'types' => VendorType::cases()]);
    }

    public function update(VendorRequest $request, Vendor $vendor): RedirectResponse
    {
        $vendor->update($request->validated());

        return redirect()->route('vendors.index')->with('ok', "Vendor \"{$vendor->name}\" diperbarui.");
    }

    public function destroy(Vendor $vendor): RedirectResponse
    {
        return $this->deleteSafely($vendor, "Vendor \"{$vendor->name}\"", 'vendors.index', ['transactions' => 'transaksi']);
    }
}
