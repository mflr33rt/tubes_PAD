# Campus Waste & Circular Economy — Draf Project IV (PHP MVC)

> **Draf, bukan deliverable Progress III.** Deliverable Progress III (HTML statis sesuai PRD) ada di
> `../Antarmuka Frontend`. Folder ini adalah versi PHP MVC berbasis session yang bisa jadi titik awal
> Project IV (tinggal ganti `DataStore` ke repository PDO + MySQL).

Lanjutan dari Progress II (`../Campus Waste MVC`). Arsitektur MVC tetap; versi ini menambah
halaman antarmuka, stylesheet eksternal, form yang tervalidasi, dan wireframe.

## Menjalankan
Butuh PHP ≥ 8.1 (PHP bawaan XAMPP sudah cukup).

```bash
C:\xampp\php\php.exe -S localhost:8000 -t public
```

Buka http://localhost:8000. Data simulasi disimpan di session (belum database) — tombol
**Reset data simulasi** (Admin) mengembalikan data awal.

| Peran | Email | Password | Akses |
|---|---|---|---|
| Admin | admin@campus.ac.id | admin123 | Semua menu + tambah master data + reset |
| Manajer | manager@campus.ac.id | manager123 | Transaksi, laporan; lihat pengumpulan, pemilahan, master data |
| Pengumpul | collector@campus.ac.id | collector123 | Pengumpulan |
| Pemilah | sorter@campus.ac.id | sorter123 | Pemilahan |
| Auditor | auditor@campus.ac.id | auditor123 | Hanya melihat + laporan |

## Halaman (8)
| No | Halaman | Route | Isi |
|---|---|---|---|
| 1 | Login | `?action=login` | Form login, daftar akun demo |
| 2 | Dashboard | `?action=dashboard` | 4 KPI, peringatan TPS penuh & residu, utilisasi TPS (`<meter>`), aktivitas, sampah per sumber |
| 3 | Pengumpulan | `?action=collection` | Form sumber → TPS, log status (termasuk yang ditolak), riwayat |
| 4 | Pemilahan | `?action=sorting` | Form terpilah/residu (`<fieldset>`), recovery rate, status residu |
| 5 | Transaksi Vendor | `?action=transaction` | Form jual/beli, total economic recovery, riwayat |
| 6 | Master Data | `?action=master&tab=source|point|vendor` | Tab Sumber, TPS (aktif/nonaktif), Vendor (berizin/belum) |
| 7 | Laporan | `?action=report` | Daftar laporan, unduh JSON/CSV/HTML, pratinjau, cetak |
| 8 | Galat | — | Halaman 403 / 404 / 405 / 419 |

Wireframe semua halaman (desktop + HP) dan diagram alur pengguna: `docs/wireframe-progress3.drawio`
(buka di draw.io; ada 2 tab: **Alur Pengguna** dan **Wireframe Desktop**).

## Yang berubah dari Progress II
| Bagian | Perubahan |
|---|---|
| CSS | Dipindah dari `<style>` di header ke `public/assets/css/style.css` (token warna & tipografi, komponen, `@media` untuk HP, gaya cetak). Tidak ada inline style. |
| HTML | Tag semantik: `header`, `nav`, `main`, `section`, `article`, `aside`, `footer`, `fieldset/legend`, `label`, `caption` + `scope` di tabel, `<meter>`, `<time>`, skip link |
| Form | Atribut `required`, `min`, `step`, `type="email/number"`; validasi ulang di server lewat `validate()` Model; pesan sukses/galat (flash) dengan pola Post/Redirect/Get |
| Responsif | Grid `auto-fit`, menu hamburger di lebar ≤ 760px (`assets/js/app.js`), tabel bisa digeser horizontal |
| Controller | Dipecah: `AuthController`, `WasteController` (dashboard, laporan, ekspor), `OperationController` (pengumpulan, pemilahan, transaksi), `MasterDataController` |
| Service | `DataStore` (data simulasi di session — di Progress IV diganti repository PDO + MySQL); `AuthService` + token CSRF |
| Login | Login sungguhan dengan 5 peran (Progress II login otomatis) |
| Laporan | Ekspor benar-benar mengunduh file; bug default format `'PDF'` diperbaiki jadi `'html'` |

## Struktur
```
Antarmuka Frontend/
├── config/Enums.php
├── app/
│   ├── Models/        BaseModel, User, Source, CollectionPoint, CollectionProcess,
│   │                  SortingProcess, Vendor, Transaction, Report
│   ├── Services/      AuthService, ReportFactory, ReportService, DataStore
│   ├── Controllers/   BaseController, AuthController, WasteController,
│   │                  OperationController, MasterDataController
│   └── Views/         layout/header, layout/footer, login, dashboard, collection,
│                      sorting, transaction, master, report, error
├── public/
│   ├── index.php      Router
│   └── assets/        css/style.css, js/app.js
└── docs/wireframe-progress3.drawio
```

## Log AI
Pengerjaan Progress III dibantu Claude Code. Catat prompt dan keputusan kelompok (Diterima /
Diperbaiki / Ditolak + alasan) di `../LOG_AI.md` sesuai rubrik.
