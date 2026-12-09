<?php
/**
 * File 20 — app/Controllers/MasterDataController.php
 * Halaman master data: Sumber Sampah, TPS, dan Vendor.
 */

declare(strict_types=1);

class MasterDataController extends BaseController
{
    public function __construct(AuthService $auth, ?User $user, private DataStore $store)
    {
        parent::__construct($auth, $user);
    }

    public function index(): void
    {
        $this->requirePermission('masterdata.view');
        $this->render('master_view', [
            'pageTitle'   => 'Master Data',
            'activeMenu'  => 'master',
            'tab'         => in_array($_GET['tab'] ?? '', ['source', 'point', 'vendor'], true) ? $_GET['tab'] : 'source',
            'sources'     => array_map(fn(Source $s) => $s->toArray() + ['typeLabel' => $s->getType()->label()], $this->store->sources()),
            'points'      => array_map(fn(CollectionPoint $p) => $p->toArray(), $this->store->points()),
            'vendors'     => array_map(fn(Vendor $v) => $v->toArray() + ['typeLabel' => $v->getType()->label()], $this->store->vendors()),
            'sourceTypes' => SourceType::cases(),
            'vendorTypes' => VendorType::cases(),
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->requirePermission('masterdata.manage');

        $entity = $_POST['entity'] ?? '';
        [$ok, $msg] = match ($entity) {
            'source' => ($type = SourceType::tryFrom($this->input('type'))) === null
                ? [false, 'Tipe sumber wajib dipilih.']
                : $this->store->addSource($this->input('name'), $type, $this->input('address'), $this->input('contact')),
            'point'  => $this->store->addPoint($this->input('name'), $this->input('location'), $this->floatInput('capacity_kg')),
            'vendor' => ($type = VendorType::tryFrom($this->input('type'))) === null
                ? [false, 'Tipe vendor wajib dipilih.']
                : $this->store->addVendor($this->input('name'), $this->input('contact'), $type, isset($_POST['licensed'])),
            'toggle_point' => $this->store->togglePoint($this->intInput('id_collection_point')),
            default  => [false, 'Jenis data tidak dikenal.'],
        };
        $this->flash($ok, $msg);
        $this->redirect('master', ['tab' => $entity === 'toggle_point' ? 'point' : $entity]);
    }
}
