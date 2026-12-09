<?php

use App\Models\CollectionPoint;
use App\Models\Source;
use App\Models\User;
use App\Models\Vendor;
use Database\Seeders\CampusWasteSeeder;

beforeEach(function () {
    $this->seed(CampusWasteSeeder::class);
    $this->actingAs(User::where('role', 'ADMIN')->first());
});

it('CRUD penuh sumber sampah', function () {
    $this->post('/master/sumber', ['name' => 'Fakultas Ekonomi Bisnis', 'type' => 'FAKULTAS', 'location' => 'Gedung Manterawu', 'active' => '1'])
        ->assertRedirect('/master/sumber')->assertSessionHas('ok');
    $source = Source::where('name', 'Fakultas Ekonomi Bisnis')->firstOrFail();

    $this->get('/master/sumber')->assertSee('Fakultas Ekonomi Bisnis');
    $this->put("/master/sumber/{$source->id}", ['name' => 'FEB', 'type' => 'FAKULTAS', 'location' => 'Manterawu'])
        ->assertRedirect('/master/sumber');
    expect($source->fresh())->name->toBe('FEB')->active->toBeFalse();

    $this->delete("/master/sumber/{$source->id}")->assertSessionHas('ok');
    $this->assertModelMissing($source);
});

it('memvalidasi isian master data dengan pesan berbahasa Indonesia', function () {
    $this->from('/master/sumber/tambah')->post('/master/sumber', ['name' => '', 'type' => 'PASAR', 'location' => ''])
        ->assertSessionHasErrors([
            'name' => 'Nama wajib diisi.',
            'type' => 'Tipe yang dipilih tidak valid.',
            'location' => 'Lokasi wajib diisi.',
        ]);
    $this->post('/master/tps', ['name' => 'TPS Utara', 'location' => 'X', 'capacity_kg' => 0])
        ->assertSessionHasErrors(['name' => 'Nama sudah digunakan.', 'capacity_kg' => 'Kapasitas harus lebih dari 0.']);
    $this->post('/master/kategori', ['code' => 'pl s', 'name' => 'X', 'default_price_per_kg' => -1])
        ->assertSessionHasErrors(['code', 'default_price_per_kg']);
});

it('menolak hapus master data yang masih punya riwayat', function () {
    $source = Source::has('collections')->first();
    $this->delete("/master/sumber/{$source->id}")->assertSessionHas('error');
    $this->assertModelExists($source);

    $vendor = Vendor::has('transactions')->first();
    $this->delete("/master/vendor/{$vendor->id}")->assertSessionHas('error');
    $this->assertModelExists($vendor);
});

it('menolak kapasitas TPS di bawah muatan saat ini', function () {
    $point = CollectionPoint::where('name', 'TPS Selatan')->first();
    $this->put("/master/tps/{$point->id}", ['name' => 'TPS Selatan', 'location' => 'Dekat Asrama', 'capacity_kg' => 100, 'active' => '1'])
        ->assertSessionHasErrors('capacity_kg');
});

it('menampilkan input berbahaya sebagai teks (anti XSS)', function () {
    $this->post('/master/sumber', ['name' => '<script>alert(1)</script>', 'type' => 'KANTIN', 'location' => 'Uji']);
    $this->get('/master/sumber')
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
});
