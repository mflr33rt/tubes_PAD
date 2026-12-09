# Campus Waste & Circular Economy — Progress III: Antarmuka Frontend

Prototipe statis **landing page + 7 halaman aplikasi + 1 stylesheet** (tanpa JavaScript, tanpa
PHP/database) sesuai `PRD Progress III`. Semua angka memakai data dummy periode 4–10 Nov 2026
(PRD Bagian 6); persentase recovery dan harga per kg adalah **asumsi simulasi**.

## Cara membuka
Dobel klik `index.html` (atau buka di browser) untuk membuka **beranda/landing page**. Tekan
**Masuk** lalu isi username dan password untuk ke dashboard. Semua halaman
saling terhubung lewat sidebar (di HP berupa menu geser di atas); tautan "Keluar" kembali ke `login.html`.

Uji tampilan HP: Chrome → F12 → Device Toolbar (Ctrl+Shift+M) → lebar 375 px.

## Daftar halaman
| No | File | Halaman | Isi utama |
|---|---|---|---|
| 0 | `index.html` | Beranda (landing page) | Hero + mockup dashboard bersidebar (murni CSS), 4 kartu KPI, 4 masalah lapangan, 6 modul, alur 5 tahap, 5 kartu peran, banner jawaban pertanyaan keputusan, tombol Masuk |
| 1 | `login.html` | Login | Layout terbelah (panel hijau + form): username, password, pesan "berhasil keluar" (`:target`), info akun demo, tautan kembali ke beranda |
| 2 | `dashboard.html` | Dashboard Operasional (layout bersidebar gaya Stitch) | 4 KPI, **jawaban pertanyaan keputusan**, timbulan per sumber, komposisi, residual alert, tren residu, utilisasi TPS, aktivitas |
| 3 | `pengumpulan.html` | Pengumpulan & Scan QR | Form kode QR (pattern), event collection/pickup, penimbangan; log status; riwayat |
| 4 | `pemilahan.html` | Pemilahan & Status Proses | Alur 5 status, form terpilah vs residu, residual alert, tabel batch (baris alert) |
| 5 | `transaksi.html` | Transaksi Vendor | Ringkasan Rp815.500 / 260 kg, form transaksi, harga acuan, riwayat + total |
| 6 | `master-data.html` | Master Data | Tab anchor 5 entitas: sumber, material, TPS, vendor, harga; form tambah dalam `details` |
| 7 | `laporan.html` | Laporan & Analisis | Filter periode, ranking residu per sumber, ranking circular value, rekomendasi, versi cetak (Ctrl+P) |

**Desain beranda:** dibuat dulu di Google Stitch (ekspor asli disimpan sebagai referensi di
`docs/stitch/landing-stitch.html`), lalu ditulis ulang tanpa Tailwind/JavaScript: gaya di
`style.css` section 9 dengan kelas berawalan `lp-`, warna & font baru sebagai token di `:root`,
ikon memakai font Material Symbols. Angka karangan Stitch dibuang; semua angka mengikuti PRD Bagian 6.

**Layout aplikasi:** keenam halaman setelah login memakai kerangka yang sama: sidebar hijau tua
(`.app-side`), top bar berisi judul & peran (`.app-top`), dan konten (`.app-main`). Gaya ada di
`style.css` section 9 (kelas `app-`); komponen lama (form, tabel, tab, `details`) diselaraskan
lewat aturan `.app …` tanpa mengubah HTML-nya.

**Jawaban pertanyaan keputusan:** residu terbesar = Asrama Putra 118,3 kg (38,2%);
circular value tertinggi = Plastik Rp514.500.

## Struktur folder
```
Antarmuka Frontend/
├── index.html               beranda / landing page
├── login.html, dashboard.html, pengumpulan.html, pemilahan.html,
│   transaksi.html, master-data.html, laporan.html
├── assets/
│   ├── css/style.css        satu-satunya stylesheet (12 section, mobile-first)
│   └── img/logo.svg, qr-contoh.svg, pratinjau-dashboard.jpg
├── docs/
│   ├── wireframe/           8 halaman × (hp, laptop) .png
│   ├── user-flow.png        alur pengguna 5 peran
│   ├── screenshots/         hasil akhir 375 px & 1366 px tiap halaman
│   └── validator/           hasil cek lokal; tambahkan screenshot W3C resmi di sini
└── README.md
```

## Pemenuhan rubrik Project III
| Kriteria | Bukti |
|---|---|
| Wireframe & alur (15) | `docs/wireframe/` (16 file), `docs/user-flow.png` |
| HTML semantik (20) | Landing page + 7 halaman; `header`, `nav`, `main`, `section`, `article`, `aside`, `footer`, `table` + `caption`/`th scope`, `fieldset`/`legend`, `label for`, `meter`, `time`; form memakai `required`, `min`, `max`, `step`, `pattern`, `minlength` |
| CSS (20) | `assets/css/style.css`: token warna/tipografi/jarak di `:root`, hex hanya di section 1, nol `style=""`, nol `<style>`, tanpa framework |
| Responsif (10) | Mobile-first, breakpoint 768 px & 1024 px, menu geser di HP, tabel scroll horizontal, target sentuh 44 px; screenshot di `docs/screenshots/` |
| Log AI (10) | Lanjutkan `../LOG_AI.md` dengan bagian `## Project III — Antarmuka Frontend` |

## Validasi
`docs/validator/hasil-cek-lokal.md` berisi hasil cek offline (html-validate + csstree-validator +
aturan PRD): 0 error di 8 halaman dan `style.css`. **Bukti resmi tetap harus diambil sendiri**:
1. https://validator.w3.org/#validate_by_upload → unggah tiap file `.html` → screenshot hasilnya.
2. https://jigsaw.w3.org/css-validator/#validate_by_upload → unggah `style.css` → screenshot.
3. Simpan screenshot di `docs/validator/`.

## Pembagian tugas (usulan PRD Bagian 11)
| Anggota | Tanggung jawab |
|---|---|
| Indra Wahyu N. | `style.css` section 1–5 + review konsistensi |
| Paskarel C. Sitanggang | Wireframe 7 halaman + diagram alur pengguna |
| Lano Garciana | `dashboard.html` + CSS visualisasi `meter` |
| M. Rafi Badrani | `pengumpulan.html` + CSS form |
| M. Fahmi | `pemilahan.html` + komponen `.steps` |
| Aditya Farhan F. | `transaksi.html` + CSS tabel & `tfoot` |
| M. Hanif | `master-data.html` + tab anchor & `details` |
| Imanda Fachri | `index.html` + `laporan.html` + `@media print` |
| Semua | Isi Log AI bagian masing-masing; pahami halaman sendiri untuk tanya jawab |

## Batasan prototipe (masuk Project IV)
- Form hanya divalidasi browser; data tidak tersimpan. Login memakai `method="get"` sesuai PRD
  sehingga isian tampil di URL; di Project IV diganti `POST` + verifikasi server.
- Menu sama untuk semua peran; pembatasan per peran, tombol Ubah/Hapus, dan scan QR sungguhan aktif di Project IV.
- Draf kode PHP MVC untuk Project IV ada di `../Draft Project IV (MVC)`.
