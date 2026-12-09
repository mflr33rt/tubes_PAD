# Log Penggunaan AI — Campus Waste & Circular Economy Management System

Baris baru ditambahkan otomatis setiap kali anggota kelompok memberi prompt ke Claude Code
di folder proyek ini. Kolom **Jenis Perbaikan** diisi kelompok setelah meninjau output:
**Diterima** (dipakai apa adanya), **Diperbaiki** (tulis apa yang diubah dan alasannya),
atau **Ditolak** (tulis alasannya, mis. melanggar MVC, salah rumus, tidak sesuai kasus).

| No | Tanggal | Jenis AI | Prompt | Output | Jenis Perbaikan |
|:--:|---------|----------|--------|--------|-----------------|
| 1 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Ini rubrik dan deskripsi topik proyek Campus Waste &amp; Circular Economy | Ringkasan isi folder proyek dan daftar yang belum ada: Project III, Project IV, Log AI, perhitungan TI | ⏳ _Belum diisi_ |
| 2 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Progress I dan II udah benar ga? | Keduanya berjalan tanpa galat. Temuan: controller belum tipis, status ekspor palsu, Factory lemah, bug default `'PDF'` | ⏳ _Belum diisi_ |
| 3 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Cek diagram di link Canva (termasuk slide yang di-hide) | Class diagram cocok dengan `code.php` Project I, bukan kode MVC; `ReportFactory` dan `BaseModel` tidak ada | ⏳ _Belum diisi_ |
| 4 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Class diagram memang ada di Progress II juga? | Ya, rubrik Project II mensyaratkan class diagram sesuai kode MVC (10 poin), jadi perlu dibuat ulang | ⏳ _Belum diisi_ |
| 5 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Bikinin log AI yang ter-update otomatis tiap ngeprompt | Membuat `LOG_AI.md` dan hook Claude Code yang mencatat prompt &amp; jawaban otomatis | ⏳ _Belum diisi_ |
| 6 | 04/11/2026 | Claude Opus 5.5 (Claude Code) | Bentuk log AI dijadikan tabel yang rapi | Mengubah log menjadi tabel (satu prompt = satu baris) dan menambah tampilan `LOG_AI.html` | ⏳ _Belum diisi_ |
| 7 | 04/11/2026, 19.48 | Claude Opus 5.5 (Claude Code) | buatin kayak gini | Sudah saya ubah supaya tampilannya seperti contoh yang kamu kirim. Cara lihat: tutup tab `LOG_AI.md` yang sedang terbuka, lalu buka lagi. Sekarang file itu langsung tampil sebagai tabel (Markdown prev … | ⏳ _Belum diisi_ |
| 8 | 05/11/2026, 21.25 | Claude Opus 5.5 (Claude Code) | kita udah sampai mana? | Kita baru menyelesaikan bagian pengecekan dan Log AI. Belum ada kode proyek yang diubah. Yang sudah selesai: 1. Review Project I dan II. Keduanya berjalan tanpa galat. Saya juga sudah mencatat daftar … | ⏳ _Belum diisi_ |
| 9 | 05/11/2026, 21.35 | Claude Opus 5.5 (Claude Code) | untuk pengerjaan Class diagram Project II, lu bisa ngerjain di draw.io langsung ga? | Bisa, tapi lewat file. Saya tidak bisa mengoperasikan aplikasi draw.io secara langsung, jadi saya buatkan file class-diagram-mvc.drawio yang bisa langsung dibuka dan diedit di draw.io. Isinya saya amb … | ⏳ _Belum diisi_ |
| 10 | 10/11/2026, 20.09 | Claude Opus 5.5 (Claude Code) | tolong ini masih terlalu slop banget, buatkan tampilannya agar tidak slop | Tampilan udah gua rombak. Hampir semua perubahannya ada di style.css, dan nama class-nya tetap sama, jadi ketujuh halaman langsung ikut berubah. Gua udah cek di browser: dashboard (1366 px dan 375 px) … | ⏳ _Belum diisi_ |
| 11 | 09/12/2026 | Claude Opus 5.5 (Claude Code) | Susun ulang repo GitHub tubes_PAD jadi 1 repo (Project I–IV) | Laravel dipindah ke root repo, Project I–III dan draf native dipindah ke `docs/`. Project IV ditulis ulang di Laravel: migration 9 tabel (FK RESTRICT), seeder, CRUD 7 entitas dengan FormRequest, hak akses 5 peran, `WasteMetrics` (rumus TI), laporan + ekspor CSV, `campus_waste.sql`, 24 test Pest, dan README instalasi | ⏳ _Belum diisi_ |
