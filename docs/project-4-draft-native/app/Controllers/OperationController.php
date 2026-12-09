<?php
/**
 * File 19 — app/Controllers/OperationController.php
 * Halaman operasional harian: pengumpulan, pemilahan, dan transaksi vendor.
 * GET menampilkan form + riwayat; POST menyimpan lalu redirect (Post/Redirect/Get).
 */

declare(strict_types=1);

class OperationController extends BaseController
{
    public function __construct(AuthService $auth, ?User $user, private DataStore $store)
    {
        parent::__construct($auth, $user);
    }

    public function collections(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $this->requirePermission('collection.create');
            $type = WasteType::tryFrom($this->input('waste_type'));
            [$ok, $msg] = $type === null
                ? [false, 'Jenis sampah wajib dipilih.']
                : $this->store->addCollection($this->user->getId(), $this->intInput('id_source'),
                    $this->intInput('id_collection_point'), $type, $this->floatInput('weight_kg'));
            $this->flash($ok, $msg);
            $this->redirect('collection');
        }

        $this->requirePermission('collection.view');
        $this->render('collection_view', [
            'pageTitle'   => 'Pengumpulan Sampah',
            'activeMenu'  => 'collection',
            'sources'     => array_map(fn(Source $s) => $s->toArray(), $this->store->sources()),
            'points'      => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->store->points()),
            'wasteTypes'  => WasteType::cases(),
            'sourceNames' => $this->names($this->store->sources()),
            'pointNames'  => $this->names($this->store->points()),
            'collections' => array_reverse(array_map(fn(CollectionProcess $c) => $c->toArray(), $this->store->collections())),
            'logs'        => $this->store->collectionLogs(),
        ]);
    }

    public function sortings(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $this->requirePermission('sorting.create');
            $type = WasteType::tryFrom($this->input('waste_type'));
            [$ok, $msg] = $type === null
                ? [false, 'Jenis sampah wajib dipilih.']
                : $this->store->addSorting($this->intInput('id_collection_point'), $type,
                    $this->floatInput('weight_kg'), $this->floatInput('rejected_kg'));
            $this->flash($ok, $msg);
            $this->redirect('sorting');
        }

        $this->requirePermission('sorting.view');
        $this->render('sorting_view', [
            'pageTitle'         => 'Pemilahan Sampah',
            'activeMenu'        => 'sorting',
            'points'            => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->store->points()),
            'wasteTypes'        => WasteType::cases(),
            'pointNames'        => $this->names($this->store->points()),
            'sortings'          => array_reverse(array_map(fn(SortingProcess $s) => $s->toArray(), $this->store->sortings())),
            'residualThreshold' => SortingProcess::RESIDUAL_ALERT_THRESHOLD,
        ]);
    }

    public function transactions(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePost();
            $this->requirePermission('transaction.create');
            $type    = WasteType::tryFrom($this->input('waste_type'));
            $trxType = TransactionType::tryFrom($this->input('type')) ?? TransactionType::JUAL;
            [$ok, $msg] = $type === null
                ? [false, 'Jenis material wajib dipilih.']
                : $this->store->addTransaction($this->user->getId(), $this->intInput('id_vendor'), $type,
                    $this->floatInput('weight_kg'), $this->floatInput('unit_price'), $trxType);
            $this->flash($ok, $msg);
            $this->redirect('transaction');
        }

        $this->requirePermission('transaction.view');
        $report = new ReportService([], [], $this->store->transactions(), $this->store->vendors());
        $this->render('transaction_view', [
            'pageTitle'        => 'Transaksi Vendor',
            'activeMenu'       => 'transaction',
            'vendors'          => array_map(fn(Vendor $v) => $v->toArray(), $this->store->vendors()),
            'wasteTypes'       => WasteType::cases(),
            'trxTypes'         => TransactionType::cases(),
            'vendorNames'      => $this->names($this->store->vendors()),
            'transactions'     => array_reverse(array_map(fn(Transaction $t) => $t->toArray(), $this->store->transactions())),
            'economicRecovery' => $report->totalEconomicRecovery(),
        ]);
    }

    /** Peta id → nama untuk ditampilkan di tabel. */
    private function names(array $items): array
    {
        $map = [];
        foreach ($items as $item) {
            $map[$item->getId()] = $item->getName();
        }
        return $map;
    }
}
