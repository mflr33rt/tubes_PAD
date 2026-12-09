<?php

namespace App\Http\Controllers;

use App\Enums\TransactionType;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Models\Vendor;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** CRUD transaksi ekonomi sirkular + Economic Recovery. */
class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'vendor' => ['nullable', 'integer'],
            'type' => ['nullable', 'in:JUAL,BELI'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $query = Transaction::with(['vendor', 'category', 'user'])
            ->when($filters['vendor'] ?? null, fn ($q, $id) => $q->where('vendor_id', $id))
            ->when($filters['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('transacted_at', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('transacted_at', '<=', $d));

        $amount = fn (string $type) => (float) (clone $query)->where('type', $type)->sum(DB::raw('weight_kg * unit_price'));

        return view('transactions.index', [
            'transactions' => (clone $query)->latest('transacted_at')->paginate(15)->withQueryString(),
            'salesAmount' => $amount('JUAL'),
            'purchaseAmount' => $amount('BELI'),
            'vendors' => Vendor::orderBy('name')->get(),
            'types' => TransactionType::cases(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('transactions.form', $this->formData(new Transaction(['transacted_at' => now(), 'type' => TransactionType::Jual])));
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $trx = Transaction::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('transactions.index')->with('ok', sprintf(
            'Transaksi #%d tersimpan: Rp %s.', $trx->id, number_format($trx->totalAmount(), 0, ',', '.')
        ));
    }

    public function edit(Transaction $transaction): View
    {
        return view('transactions.form', $this->formData($transaction));
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->validated());

        return redirect()->route('transactions.index')->with('ok', "Transaksi #{$transaction->id} diperbarui.");
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $transaction->delete();

        return redirect()->route('transactions.index')->with('ok', "Transaksi #{$transaction->id} dihapus.");
    }

    private function formData(Transaction $transaction): array
    {
        return [
            'transaction' => $transaction,
            'vendors' => Vendor::orderByDesc('licensed')->orderBy('name')->get(),
            'categories' => WasteCategory::orderBy('name')->get(),
            'types' => TransactionType::cases(),
        ];
    }
}
