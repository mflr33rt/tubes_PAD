# Campus Waste & Circular Economy Management System

Tugas Besar **Perancangan Aplikasi Dinamis** — Kelompok 4, S1 Teknik Industri Telkom University.

Aplikasi web untuk mencatat alur sampah kampus: **pengumpulan** dari sumber (fakultas, asrama, kantin) ke TPS,
**pemilahan** di TPS, sampai **transaksi ekonomi sirkular** dengan vendor daur ulang. Semua indikator
Teknik Industri dihitung langsung dari database.

- Deployment frontend (Project III): [campuswaste-kelompok4.vercel.app](https://campuswaste-kelompok4.vercel.app/)
- Project IV (aplikasi ini): Laravel 13 + MySQL/MariaDB (XAMPP)

---

## Struktur repo

```
.
├── app/                      Laravel: Models, Controllers, Requests (validasi), Services, Enums
│   ├── Enums/                Role (hak akses), SourceType, VendorType, TransactionType
│   ├── Http/Controllers/     Dashboard, Pengumpulan, Pemilahan, Transaksi, Laporan, MasterData/*
│   ├── Http/Requests/        Aturan validasi + pesan galat per entitas
│   ├── Models/               Eloquent: Source, CollectionPoint, WasteCategory, Vendor,
│   │                         WasteCollection, Sorting, Transaction, User
│   └── Services/WasteMetrics.php   Rumus TI (utilisasi, recovery, diversion, economic recovery)
├── database/
│   ├── migrations/           Struktur 9 tabel inti + tabel bawaan Laravel
│   ├── seeders/              Data awal: 5 akun demo, master data, riwayat 14 hari
│   └── campus_waste.sql      Skrip SQL siap import di phpMyAdmin (struktur + data)
├── resources/views/          Blade: layout, dashboard, form & tabel tiap modul
├── public/css/app.css        Satu stylesheet (lanjutan desain Project III)
├── routes/web.php            Semua route + middleware hak akses
├── tests/Feature/            25 pengujian otomatis (Pest)
├── docs/
│   ├── project-1-oop/        Project I  — Penerapan OOP (PHP native)
│   ├── project-2-mvc/        Project II — Pola desain MVC (PHP native)
│   ├── project-3-frontend/   Project III — Antarmuka HTML & CSS (+ wireframe, screenshot)
│   └── project-4-draft-native/  Draf awal Project IV versi PHP native (sebelum pindah ke Laravel)
└── LOG_AI.md                 Log penggunaan AI + keputusan kelompok
```

## Kebutuhan

| Komponen | Versi |
|---|---|
| PHP | **8.3 atau lebih baru** (Laravel 13). Sudah dites dengan PHP 8.3.37 di XAMPP. Ekstensi: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `intl` |
| Web server & database | Apache + MySQL/MariaDB bawaan XAMPP |
| Composer | 2.x |

> **Penting:** installer XAMPP resmi membawa **PHP 8.2**, sedangkan Laravel 13 butuh **PHP ≥ 8.3**.
> Cek dengan `C:\xampp\php\php.exe -v`. Kalau masih 8.2, ganti PHP di XAMPP dulu (±5 menit) seperti di bawah.
> Apache, MySQL, dan phpMyAdmin XAMPP tetap dipakai seperti biasa.

### Mengganti PHP XAMPP ke 8.3 (sekali saja per laptop)

1. Matikan **Apache** di XAMPP Control Panel.
2. Download **PHP 8.3 Thread Safe x64** dari <https://windows.php.net/download/>
   (file `php-8.3.xx-Win32-vs16-x64.zip`, **bukan** yang *Non Thread Safe*).
3. Ganti nama folder `C:\xampp\php` menjadi `C:\xampp\php82-backup` (cadangan, bisa dikembalikan kapan saja).
4. Buat folder baru `C:\xampp\php`, lalu ekstrak isi zip ke sana.
5. Salin dari `C:\xampp\php82-backup` ke `C:\xampp\php`:
   - file `php.ini`
   - folder `PEAR`, `logs`, `tmp`, dan isi folder `extras` yang belum ada (terutama `browscap.ini`)
6. Buka `C:\xampp\php\php.ini`, pastikan baris berikut **tidak** diawali `;`:
   ```ini
   extension=curl
   extension=fileinfo
   extension=intl
   extension=mbstring
   extension=openssl        ; di XAMPP tertulis extension=php_openssl.dll, itu juga benar
   extension=pdo_mysql
   extension=zip
   ```
   Opsional: ubah `date.timezone=Europe/Berlin` menjadi `date.timezone=Asia/Jakarta`.
7. Cek di terminal: `C:\xampp\php\php.exe -v` harus menampilkan **PHP 8.3.x** tanpa warning.
8. Nyalakan lagi Apache. Buka <http://localhost/phpmyadmin> untuk memastikan semuanya normal.

Kalau ada masalah: matikan Apache, hapus `C:\xampp\php`, lalu ganti nama `php82-backup` kembali menjadi `php`.

## Instalasi (XAMPP)

1. **Clone repo**
   ```bash
   git clone https://github.com/mflr33rt/tubes_PAD.git
   cd tubes_PAD
   ```
2. **Install dependensi**
   ```bash
   composer install
   ```
   Pakai PHP XAMPP kalau `php` belum ada di PATH: `C:\xampp\php\php.exe composer.phar install`
   (dan `C:\xampp\php\php.exe artisan ...` untuk perintah `php artisan` di bawah).
3. **Siapkan `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Isi default sudah memakai MySQL XAMPP: `DB_DATABASE=campus_waste`, `DB_USERNAME=root`, password kosong.
4. **Nyalakan MySQL** dari XAMPP Control Panel, lalu buat database `campus_waste`
   (phpMyAdmin → *New* → collation `utf8mb4_unicode_ci`).
5. **Isi database** — pilih salah satu:
   - **A. Import SQL:** phpMyAdmin → database `campus_waste` → tab *Import* → pilih `database/campus_waste.sql` → *Go*.
   - **B. Migration + seeder:** `php artisan migrate:fresh --seed`
     (disarankan; tanggal data contoh otomatis menyesuaikan hari ini).
6. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka <http://localhost:8000>.
   Alternatif lewat **Apache XAMPP**: taruh (atau clone) folder `tubes_PAD` di `C:\xampp\htdocs`, nyalakan Apache,
   lalu buka <http://localhost/tubes_PAD/public> (beranda publik ada di `/beranda`, gaya tampilannya sama dengan Project III di Vercel).

### Akun demo

| Peran | Email | Password | Hak akses |
|---|---|---|---|
| Administrator | admin@campus.ac.id | admin123 | Semua modul, termasuk ubah master data |
| Manajer Lingkungan | manager@campus.ac.id | manager123 | Lihat semua, kelola transaksi, laporan |
| Petugas Pengumpul | collector@campus.ac.id | collector123 | Dashboard, kelola pengumpulan |
| Petugas Pemilah | sorter@campus.ac.id | sorter123 | Dashboard, kelola pemilahan |
| Auditor | auditor@campus.ac.id | auditor123 | Lihat semua (tanpa ubah), laporan |

Akses di luar hak peran → halaman **403**.

## Fitur & pemetaan ke rubrik Project IV

| Kriteria | Implementasi |
|---|---|
| **Integrasi FE–BE–DB** | Blade (lanjutan desain Project III) ↔ Controller Laravel ↔ MySQL XAMPP. Skrip `database/campus_waste.sql` + panduan instalasi di atas. |
| **CRUD & validasi** | CRUD penuh (tambah, lihat, ubah, hapus) untuk **Pengumpulan, Pemilahan, Transaksi, Sumber, TPS, Kategori, Vendor**. Relasi: Sumber & TPS & Kategori → Pengumpulan; TPS & Kategori → Pemilahan; Vendor & Kategori → Transaksi. Validasi di `app/Http/Requests` dengan pesan Bahasa Indonesia per field. |
| **OOP/MVC & keamanan** | Pola MVC Laravel, model Eloquent dengan relasi, enum PHP, service `WasteMetrics`. Semua query lewat Eloquent/Query Builder (**prepared statement**, parameter terikat). Password bcrypt, token **CSRF** di setiap form (tanpa token → 419), output Blade di-escape (anti XSS), hak akses per peran lewat Gate + middleware `can:`, regenerasi sesi saat login, *throttle* login. |
| **Kasus Teknik Industri** | Lihat tabel rumus di bawah; tampil di Dashboard, halaman modul, dan Laporan (harian/mingguan/bulanan/kustom + ekspor CSV). |
| **Log AI** | `LOG_AI.md` |

### Aturan bisnis yang divalidasi

- Berat pengumpulan > 0 kg, sumber & TPS harus aktif, dan **tidak boleh melebihi sisa kapasitas TPS**.
- Total pemilahan (terpilah + residu) > 0 dan **tidak boleh melebihi muatan TPS** saat ini.
- Transaksi hanya dengan **vendor berizin**; **limbah B3 tidak boleh diperjualbelikan**.
- Kapasitas TPS tidak boleh diubah di bawah muatan saat ini.
- Sumber/TPS/Kategori/Vendor yang **masih punya riwayat tidak bisa dihapus** (pesan jelas + saran menonaktifkan).
  Database juga memakai `FOREIGN KEY … ON DELETE RESTRICT` sebagai pengaman kedua.

### Rumus Teknik Industri

| Indikator | Rumus | Lokasi kode |
|---|---|---|
| Utilisasi TPS (%) | muatan saat ini ÷ kapasitas × 100; muatan = Σ pengumpulan − Σ (terpilah + residu) | `CollectionPoint::utilizationRate()` |
| Recovery Rate (%) | Σ terpilah ÷ Σ (terpilah + residu) × 100 | `Sorting::recoveryRate()`, `WasteMetrics::recoveryRate()` |
| Waste Diversion Rate (%) | Σ berat kategori non-residu ÷ Σ berat terkumpul × 100 | `WasteMetrics::wasteDiversionRate()` |
| Economic Recovery (Rp) | Σ (berat × harga satuan) transaksi JUAL | `WasteMetrics::economicRecovery()` |
| Peringatan TPS penuh | utilisasi ≥ 90% | `CollectionPoint::FULL_THRESHOLD` |
| Residual Waste Alert | residu > 30% dari total input pemilahan | `Sorting::RESIDUAL_ALERT_THRESHOLD` |

## Pengujian

```bash
php artisan test
```

25 pengujian di `tests/Feature` dan `tests/Unit` (memakai SQLite in-memory, tidak menyentuh database XAMPP), mencakup:
login & akun nonaktif, percobaan SQL injection di login, hak akses 5 peran (403), CRUD tiap modul,
validasi berat/kapasitas/vendor/B3, penolakan hapus data berelasi, anti-XSS, dan kebenaran rumus laporan.

## Alur kerja Git kelompok

1. `git pull` dulu sebelum mulai.
2. Buat branch per fitur: `git checkout -b fitur/<nama-fitur>`.
3. Commit dengan akun GitHub masing-masing, pesan jelas (mis. `Tambah validasi berat pengumpulan`).
4. Push branch, lalu buat **Pull Request** ke `main`; minta 1 anggota lain me-review sebelum merge.

Riwayat commit per anggota dipakai sebagai bukti kontribusi (rubrik individu).
