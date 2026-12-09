<?php

use App\Models\CollectionPoint;
use App\Models\Sorting;
use App\Models\Source;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WasteCategory;
use App\Models\WasteCollection;
use Database\Seeders\CampusWasteSeeder;

beforeEach(function () {
    $this->seed(CampusWasteSeeder::class);
    $this->actingAs(User::where('role', 'ADMIN')->first());
    $this->point = CollectionPoint::where('name', 'TPS Utara')->first();
    $this->category = WasteCategory::where('code', 'PLS')->first();
});

function collectionPayload(array $override = []): array
{
    return $override + [
        'source_id' => Source::first()->id,
        'collection_point_id' => test()->point->id,
        'waste_category_id' => test()->category->id,
        'weight_kg' => 25.5,
        'collected_at' => now()->subHour()->format('Y-m-d\TH:i'),
    ];
}

it('CRUD pengumpulan memperbarui muatan TPS', function () {
    $before = $this->point->currentLoadKg();

    $this->post('/pengumpulan', collectionPayload())->assertRedirect('/pengumpulan')->assertSessionHas('ok');
    $collection = WasteCollection::latest('id')->first();
    expect($this->point->fresh()->currentLoadKg())->toEqual(round($before + 25.5, 2));

    $this->put("/pengumpulan/{$collection->id}", collectionPayload(['weight_kg' => 30]))->assertSessionHas('ok');
    expect($this->point->fresh()->currentLoadKg())->toEqual(round($before + 30, 2));

    $this->delete("/pengumpulan/{$collection->id}")->assertSessionHas('ok');
    expect($this->point->fresh()->currentLoadKg())->toEqual($before);
});

it('menolak pengumpulan dengan berat tidak valid atau melebihi kapasitas', function () {
    $this->post('/pengumpulan', collectionPayload(['weight_kg' => 0]))
        ->assertSessionHasErrors(['weight_kg' => 'Berat harus lebih dari 0.']);
    $this->post('/pengumpulan', collectionPayload(['weight_kg' => $this->point->remainingKg() + 1]))
        ->assertSessionHasErrors('weight_kg');
});

it('menolak pengumpulan ke TPS nonaktif', function () {
    $inactive = CollectionPoint::where('active', false)->first();
    $this->post('/pengumpulan', collectionPayload(['collection_point_id' => $inactive->id]))
        ->assertSessionHasErrors('collection_point_id');
});

it('mencatat pemilahan, menghitung recovery rate, dan memberi peringatan residu', function () {
    $this->post('/pemilahan', [
        'collection_point_id' => $this->point->id, 'waste_category_id' => $this->category->id,
        'sorted_kg' => 6, 'rejected_kg' => 4, 'sorted_at' => now()->format('Y-m-d\TH:i'),
    ])->assertSessionHas('ok', fn ($m) => str_contains($m, '60,00%'))->assertSessionHas('warn');

    $sorting = Sorting::latest('id')->first();
    expect($sorting->recoveryRate())->toEqual(60.0)->and($sorting->isResidualAlert())->toBeTrue();
});

it('menolak pemilahan melebihi muatan TPS atau total nol', function () {
    $base = ['collection_point_id' => $this->point->id, 'waste_category_id' => $this->category->id, 'sorted_at' => now()->format('Y-m-d\TH:i')];
    $this->post('/pemilahan', $base + ['sorted_kg' => $this->point->currentLoadKg() + 10, 'rejected_kg' => 0])->assertSessionHasErrors('sorted_kg');
    $this->post('/pemilahan', $base + ['sorted_kg' => 0, 'rejected_kg' => 0])->assertSessionHasErrors('sorted_kg');
    $this->post('/pemilahan', $base + ['sorted_kg' => -1, 'rejected_kg' => 2])->assertSessionHasErrors('sorted_kg');
});

it('CRUD transaksi dan aturan vendor berizin & B3', function () {
    $vendor = Vendor::where('licensed', true)->first();
    $payload = ['vendor_id' => $vendor->id, 'waste_category_id' => $this->category->id, 'type' => 'JUAL',
        'weight_kg' => 10, 'unit_price' => 4000, 'transacted_at' => now()->format('Y-m-d\TH:i')];

    $this->post('/transaksi', $payload)->assertSessionHas('ok', 'Transaksi #14 tersimpan: Rp 40.000.');
    $this->put('/transaksi/14', ['unit_price' => 4500] + $payload)->assertSessionHas('ok');
    $this->assertDatabaseHas('transactions', ['id' => 14, 'unit_price' => 4500]);
    $this->delete('/transaksi/14')->assertSessionHas('ok');
    $this->assertDatabaseMissing('transactions', ['id' => 14]);

    $unlicensed = Vendor::where('licensed', false)->first();
    $this->post('/transaksi', ['vendor_id' => $unlicensed->id] + $payload)->assertSessionHasErrors('vendor_id');
    $b3 = WasteCategory::where('is_hazardous', true)->first();
    $this->post('/transaksi', ['waste_category_id' => $b3->id] + $payload)->assertSessionHasErrors('waste_category_id');
});

it('menghitung indikator laporan sesuai rumus', function () {
    $metrics = new App\Services\WasteMetrics(now()->subDays(29), now());
    $sorted = Sorting::sum('sorted_kg');
    $rejected = Sorting::sum('rejected_kg');
    expect($metrics->recoveryRate())->toEqual(round($sorted / ($sorted + $rejected) * 100, 2));

    $sales = App\Models\Transaction::where('type', 'JUAL')->get()->sum(fn ($t) => $t->weight_kg * $t->unit_price);
    expect($metrics->economicRecovery())->toEqual(round($sales, 2));

    $this->get('/laporan?period=bulanan')->assertOk()->assertSee('Rekap per Kategori');
    $this->get('/laporan/ekspor')->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
});
