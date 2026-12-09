<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Enums\SourceType;
use App\Enums\TransactionType;
use App\Enums\VendorType;
use App\Models\CollectionPoint;
use App\Models\Sorting;
use App\Models\Source;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WasteCategory;
use App\Models\WasteCollection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Data awal Campus Waste: 5 akun demo, master data, dan riwayat operasional 14 hari.
 * Angka dibuat deterministik (mt_srand) supaya hasil perhitungan bisa dicek ulang.
 */
class CampusWasteSeeder extends Seeder
{
    public function run(): void
    {
        mt_srand(2026);

        // ---- Akun demo (password di README & halaman login) ----
        $users = [];
        foreach ([
            ['Admin Sistem', 'admin@campus.ac.id', 'admin123', Role::Admin],
            ['Indra Wahyu N.', 'manager@campus.ac.id', 'manager123', Role::Manager],
            ['M. Rafi Badrani', 'collector@campus.ac.id', 'collector123', Role::Collector],
            ['M. Fahmi', 'sorter@campus.ac.id', 'sorter123', Role::Sorter],
            ['Lano Garciana', 'auditor@campus.ac.id', 'auditor123', Role::Auditor],
        ] as [$name, $email, $password, $role]) {
            $users[$role->value] = User::create(compact('name', 'email', 'password', 'role') + ['email_verified_at' => now()]);
        }
        $collector = $users['COLLECTOR'];
        $sorter = $users['SORTER'];
        $manager = $users['MANAGER'];

        // ---- Kategori sampah ----
        $cat = [];
        foreach ([
            ['ORG', 'Organik', false, false, 500],
            ['PLS', 'Plastik', false, false, 4000],
            ['KRT', 'Kertas', false, false, 2500],
            ['LGM', 'Logam', false, false, 8000],
            ['KCA', 'Kaca', false, false, 1500],
            ['RSD', 'Residu', true, false, 0],
            ['B3', 'B3 (Berbahaya)', false, true, 0],
        ] as [$code, $name, $residue, $hazardous, $price]) {
            $cat[$code] = WasteCategory::create([
                'code' => $code, 'name' => $name, 'is_residue' => $residue,
                'is_hazardous' => $hazardous, 'default_price_per_kg' => $price,
            ]);
        }

        // ---- Sumber sampah ----
        $sources = collect([
            ['Fakultas Rekayasa Industri', SourceType::Fakultas, 'Gedung Karang', 'Bpk. Hendra'],
            ['Fakultas Informatika', SourceType::Fakultas, 'Gedung Kawung', 'Ibu Rina'],
            ['Asrama Putra Telkom University', SourceType::Asrama, 'Komplek Asrama Blok A', 'Ibu Sari'],
            ['Asrama Putri Telkom University', SourceType::Asrama, 'Komplek Asrama Blok D', 'Ibu Wulan'],
            ['Kantin Open Library', SourceType::Kantin, 'Area Open Library', 'Bpk. Dodi'],
        ])->map(fn ($s) => Source::create([
            'name' => $s[0], 'type' => $s[1], 'location' => $s[2], 'contact_person' => $s[3],
        ]));

        // ---- TPS (target muatan akhir supaya ada contoh TPS hampir penuh) ----
        $points = [
            ['TPS Utara', 'Belakang Gedung Karang', 500, 230, [0, 1]],
            ['TPS Selatan', 'Dekat Asrama', 400, 368, [2, 3]],   // 92% → peringatan TPS penuh
            ['TPS Kantin', 'Samping Open Library', 300, 195, [4]],
            ['TPS Timur', 'Dekat Gedung Kawung', 350, 120, [1]],
        ];
        CollectionPoint::create(['name' => 'TPS Lama Bangkit', 'location' => 'Gedung Bangkit (direnovasi)', 'capacity_kg' => 200, 'active' => false]);

        // ---- Vendor ----
        $vendors = [
            Vendor::create(['name' => 'Karang Taruna Desa Sukapura', 'type' => VendorType::Pengecer, 'licensed' => true, 'phone' => '0812-0000-1111']),
            Vendor::create(['name' => 'PT Daur Ulang Bandung', 'type' => VendorType::PabrikDaurUlang, 'licensed' => true, 'phone' => '022-7000-123']),
            Vendor::create(['name' => 'Bank Sampah Dayeuhkolot', 'type' => VendorType::Pengecer, 'licensed' => true, 'phone' => '0813-2222-3333']),
        ];
        Vendor::create(['name' => 'Pengepul Bojongsoang', 'type' => VendorType::Pengecer, 'licensed' => false, 'phone' => '0857-4444-5555']);

        // Komposisi sampah kampus (bobot acak per kategori)
        $mix = ['ORG' => 40, 'PLS' => 22, 'KRT' => 18, 'LGM' => 4, 'KCA' => 6, 'RSD' => 5];
        $pickCategory = function () use ($mix): string {
            $r = mt_rand(1, array_sum($mix));
            foreach ($mix as $code => $w) {
                if (($r -= $w) <= 0) {
                    return $code;
                }
            }

            return 'ORG';
        };

        $days = 14;
        $sortedByCategory = [];
        foreach ($points as [$name, $location, $capacity, $targetLoad, $sourceIdx]) {
            $point = CollectionPoint::create(['name' => $name, 'location' => $location, 'capacity_kg' => $capacity]);

            // Pengumpulan harian, lalu pemilahan pada hari yang sama menyisakan muatan target di hari terakhir.
            $carried = 0.0;
            for ($d = $days - 1; $d >= 0; $d--) {
                $day = Carbon::today()->subDays($d);
                $collectedToday = [];
                foreach (range(1, mt_rand(2, 3)) as $i) {
                    $code = $pickCategory();
                    $kg = mt_rand(150, 600) / 10;
                    $collectedToday[$code] = ($collectedToday[$code] ?? 0) + $kg;
                    WasteCollection::create([
                        'source_id' => $sources[$sourceIdx[array_rand($sourceIdx)]]->id,
                        'collection_point_id' => $point->id,
                        'waste_category_id' => $cat[$code]->id,
                        'user_id' => $collector->id,
                        'weight_kg' => $kg,
                        'collected_at' => $day->copy()->setTime(7 + $i * 2, mt_rand(0, 59)),
                    ]);
                }

                // Hari terakhir: tambah 1 pengumpulan organik bila muatan belum mencapai target
                $available = $carried + array_sum($collectedToday);
                if ($d === 0 && $available < $targetLoad) {
                    $topUp = round($targetLoad - $available + 5, 1);
                    $collectedToday['ORG'] = ($collectedToday['ORG'] ?? 0) + $topUp;
                    WasteCollection::create([
                        'source_id' => $sources[$sourceIdx[0]]->id,
                        'collection_point_id' => $point->id,
                        'waste_category_id' => $cat['ORG']->id,
                        'user_id' => $collector->id,
                        'weight_kg' => $topUp,
                        'collected_at' => $day->copy()->setTime(13, 30),
                    ]);
                    $available += $topUp;
                }
                $keep = $d === 0 ? $targetLoad : min($targetLoad, $available * 0.3);
                $toProcess = max(0, $available - $keep);
                $carried = $available - $toProcess;
                if ($toProcess <= 0) {
                    continue;
                }

                // Proses dibagi proporsional ke kategori yang masuk hari itu
                // Sampah kategori Residu tidak dipilah sendiri: beratnya masuk sebagai residu kategori lain.
                $totalToday = array_sum($collectedToday);
                $residueInput = round($toProcess * ($collectedToday['RSD'] ?? 0) / $totalToday, 2);
                $codes = array_values(array_diff(array_keys($collectedToday), ['RSD'])) ?: ['RSD'];
                $toSort = $codes === ['RSD'] ? $toProcess : $toProcess - $residueInput;
                $sortTotal = array_sum(array_intersect_key($collectedToday, array_flip($codes)));
                $processed = 0.0;
                foreach ($codes as $idx => $code) {
                    $input = $idx === count($codes) - 1
                        ? round($toSort - $processed, 2)
                        : round($toSort * $collectedToday[$code] / $sortTotal, 2);
                    $processed += $input;
                    if ($input <= 0) {
                        continue;
                    }
                    $residueShare = $code === 'RSD' ? 1.0 : mt_rand(4, 14) / 100;
                    if ($name === 'TPS Selatan' && $code === 'PLS' && $d === 3) {
                        $residueShare = 0.35; // contoh Residual Waste Alert (> 30%)
                    }
                    $rejected = round($input * $residueShare, 2);
                    $sorted = round($input - $rejected, 2);
                    if ($code !== 'RSD' && $toSort > 0) {
                        $rejected = round($rejected + $residueInput * $input / $toSort, 2); // residu harian dibagi proporsional
                    }
                    Sorting::create([
                        'collection_point_id' => $point->id,
                        'waste_category_id' => $cat[$code]->id,
                        'user_id' => $sorter->id,
                        'sorted_kg' => $sorted,
                        'rejected_kg' => $rejected,
                        'sorted_at' => $day->copy()->setTime(16, mt_rand(0, 59)),
                    ]);
                    $sortedByCategory[$code] = ($sortedByCategory[$code] ?? 0) + $sorted;
                }
            }
        }

        // ---- Transaksi: material terpilah (bukan organik/residu) dijual ke vendor berizin ----
        foreach (['PLS', 'KRT', 'LGM', 'KCA'] as $code) {
            $stock = $sortedByCategory[$code] ?? 0;
            $batches = 3;
            for ($b = 0; $b < $batches; $b++) {
                $kg = round($stock * 0.8 / $batches, 2);
                if ($kg <= 0) {
                    continue;
                }
                Transaction::create([
                    'vendor_id' => $vendors[($b + strlen($code)) % count($vendors)]->id,
                    'waste_category_id' => $cat[$code]->id,
                    'user_id' => $manager->id,
                    'type' => TransactionType::Jual,
                    'weight_kg' => $kg,
                    'unit_price' => $cat[$code]->default_price_per_kg + mt_rand(-2, 4) * 100,
                    'transacted_at' => Carbon::today()->subDays(12 - $b * 5)->setTime(14, 0),
                ]);
            }
        }
        // Kompos organik dijual ke pengepul (harga rendah)
        Transaction::create([
            'vendor_id' => $vendors[0]->id, 'waste_category_id' => $cat['ORG']->id, 'user_id' => $manager->id,
            'type' => TransactionType::Jual, 'weight_kg' => round(($sortedByCategory['ORG'] ?? 0) * 0.5, 2),
            'unit_price' => 500, 'transacted_at' => Carbon::today()->subDays(2)->setTime(10, 0),
        ]);
    }
}
