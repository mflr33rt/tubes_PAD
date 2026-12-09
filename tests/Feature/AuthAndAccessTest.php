<?php

use App\Enums\Role;
use App\Models\User;
use Database\Seeders\CampusWasteSeeder;

beforeEach(fn () => $this->seed(CampusWasteSeeder::class));

it('menolak tamu dan mengarahkan ke login', function () {
    $this->get('/')->assertRedirect('/login');
    $this->get('/pengumpulan')->assertRedirect('/login');
});

it('login dengan akun demo lalu masuk dashboard', function () {
    $this->post('/login', ['email' => 'admin@campus.ac.id', 'password' => 'admin123'])
        ->assertRedirect('/');
    $this->get('/')->assertOk()->assertSee('Dashboard Operasional')->assertSee('TPS Selatan hampir penuh');
});

it('menolak password salah dan percobaan SQL injection', function (string $email, string $password) {
    $this->from('/login')->post('/login', compact('email', 'password'))
        ->assertRedirect('/login')->assertSessionHasErrors('email');
    $this->assertGuest();
})->with([
    'password salah' => ['admin@campus.ac.id', 'salah'],
    'sql injection' => ["admin@campus.ac.id' OR 1=1 -- ", "' OR '1'='1"],
]);

it('menolak login akun nonaktif', function () {
    User::where('email', 'auditor@campus.ac.id')->update(['active' => false]);
    $this->post('/login', ['email' => 'auditor@campus.ac.id', 'password' => 'auditor123'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

it('membatasi menu dan aksi sesuai peran', function (Role $role, array $allowed, array $forbidden) {
    $user = User::where('role', $role->value)->first();
    foreach ($allowed as $uri) {
        $this->actingAs($user)->get($uri)->assertOk();
    }
    foreach ($forbidden as $uri) {
        $this->actingAs($user)->get($uri)->assertForbidden();
    }
})->with([
    'pengumpul' => [Role::Collector, ['/', '/pengumpulan', '/pengumpulan/tambah'], ['/pemilahan', '/transaksi', '/master/sumber', '/laporan']],
    'pemilah' => [Role::Sorter, ['/', '/pemilahan', '/pemilahan/tambah'], ['/pengumpulan', '/transaksi/tambah', '/laporan']],
    'manajer' => [Role::Manager, ['/transaksi/tambah', '/laporan', '/master/vendor'], ['/pengumpulan/tambah', '/master/vendor/tambah']],
    'auditor' => [Role::Auditor, ['/pengumpulan', '/pemilahan', '/transaksi', '/master/tps', '/laporan'], ['/pengumpulan/tambah', '/master/tps/1/ubah']],
]);

it('menolak aksi hapus dari peran yang hanya boleh melihat', function () {
    $auditor = User::where('role', 'AUDITOR')->first();
    $this->actingAs($auditor)->delete('/transaksi/1')->assertForbidden();
    $this->assertDatabaseHas('transactions', ['id' => 1]);
});

it('menampilkan beranda publik tanpa login', function () {
    $this->get('/beranda')->assertOk()->assertSee('Operasional kampus yang lebih')->assertSee(route('login'), false);
});
