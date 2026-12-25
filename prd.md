# PRD LaunTry — Progres & Tahapan Implementasi

- **Proyek:** LaunTry (Laravel 13 + Blade + Tailwind)
- **Acuan:** PRD Aplikasi Web Manajemen Laundry (Internal) v1.0 (MVP), 13 Desember 2026
- **Analisis requirement rinci:** [`docs/gap-analysis.md`](docs/gap-analysis.md)
- **Terakhir diperbarui:** 25 Desember 2026
- **Basis kode:** `origin/main` @ `0413f5e` (merge PR #9)
- **Verifikasi terakhir:** 25 Desember 2026 — 74 tes lulus, 382 assertion; Pint bersih; build aset sukses. Tidak ada PR terbuka per 25/12/2026.

## Posisi Sekarang

Proyek berada di **Fase 1 (MVP inti)**, tepat setelah penyelesaian P0 #4 (aksi ubah status pesanan + pembatalan wajib alasan). Yang sudah berjalan: login admin, master layanan, pelanggan (via form pesanan), input + daftar pesanan, ubah status & pembatalan pesanan, penyesuaian waktu/locale, serta perbaikan UI mobile dan performa.

Antrean P0 yang masih tersisa:

1. **Backlog #8** — manajemen akun staf oleh owner _(berikutnya)_.
2. **Sisa P0 #7** — ubah password sendiri.

**Nota ditunda** sejak 14/12/2026 karena belum diperlukan untuk saat ini; dikerjakan lagi bila kebutuhan muncul.

## Progres per Fase Rilis PRD

| Fase | Cakupan | Status | Progres |
|---|---|---|---|
| **Fase 1 — MVP inti** | login, pelanggan, layanan, input + daftar pesanan, ubah status, nota | 🟡 Berjalan | 5/7 komponen inti selesai (login, layanan, input + daftar pesanan, ubah status), pelanggan sebagian; nota ditunda |
| **Fase 2 — Pembayaran & kas** | pembayaran, piutang, kas masuk/keluar, pengeluaran, tutup kas | ⬜ Belum | 0% |
| **Fase 3 — Analitik & laporan** | dashboard lengkap, laporan, ekspor | 🟡 Awal | Dashboard dasar (±20%) |
| **Fase 4 — Uji & rilis** | uji, migrasi data, rilis | ⬜ Belum | 0% |

## Tahapan Backlog P0

| # | Task | Status | Bukti / keterangan |
|---|---|---|---|
| 1 | Lengkapi view layanan (`admin.services.index/create/edit`) | ✅ Selesai (13/12/2026) | CRUD layanan lengkap, menu sidebar, flash message, guard hapus layanan terpakai; 12 tes fitur (PR #1) |
| 2 | Rombak skema: `customers`, `order_items`, diskon, `delivery_fee`, `paid_amount`, `created_by` | ✅ Selesai (13/12/2026) | Migrasi + backfill data lama, model/factory/seeder, daftar pesanan, tes (PR #2) |
| 3 | Form input pesanan + generator nomor nota | ✅ Selesai (14/12/2026) | Pelanggan lama/baru inline, multi item (maks. 20), snapshot harga, diskon nominal/persen, biaya antar-jemput, DP → status bayar otomatis, estimasi otomatis/manual, nomor `LDY-YYYYMMDD-XXX`; stepper qty 0,1 (kg/meter) & bulat (pcs/set); 12 tes (PR #7, #8) |
| 4 | Aksi ubah status + batal dengan alasan | ✅ Selesai (25/12/2026) | Route `PATCH /admin/orders/{order}/status` + form request; transisi maju satu tahap/lompat tahap (tidak bisa mundur, Selesai & Dibatalkan terkunci); batal wajib alasan 3–500 karakter dengan `cancelled_at` + `cancellation_reason`; tombol satu ketukan + tombol "Opsi" yang membuka dialog pop-up di tabel desktop & kartu mobile; aksi lompat status/batal, hapus & toggle layanan dikonfirmasi lewat dialog pop-up; dashboard langsung terbarui; 19 tes fitur + 5 tes unit |
| 5 | Nota (A5/thermal) + profil usaha | ⏸️ Ditunda (14/12/2026) | Belum diperlukan untuk saat ini; diganti prioritas manajemen akun staf (PR #9) |
| 6 | `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, layout 360px | ✅ Selesai | Timezone/locale (PR #4); drawer mobile, kartu mobile, target ketuk ≥44px (PR #3); baris di gap-analysis belum dicoret |
| 7 | Ubah password + tes fitur layanan & pembuatan pesanan | 🟡 Sebagian | Tes layanan ✅ & tes pembuatan pesanan ✅; ubah password sendiri ❌ |
| 8 | Manajemen akun staf oleh owner | ❌ Belum | Pengganti prioritas nota (PR #9); role `owner` belum ada (`UserRole`: admin, staff); **langkah berikutnya** |

Ringkasan P0: **5 selesai, 1 sebagian, 1 belum, 1 ditunda.**

## Detail Fase 1 (MVP Inti)

| Komponen | Status | Keterangan |
|---|---|---|
| Login & autentikasi | ✅ | Login email + password, "Ingat saya", rate limit 5 percobaan, logout, semua halaman admin terproteksi middleware `auth` + `admin`; login username belum ada |
| Master layanan | ✅ | CRUD + toggle aktif/nonaktif dengan dialog konfirmasi pop-up untuk hapus/toggle; satuan kg/pcs/meter/set; belum ada satuan m²/paket |
| Pelanggan | 🟡 | Tambah pelanggan baru inline & pilih pelanggan lama di form pesanan; halaman CRUD/cari pelanggan, riwayat, WhatsApp, deteksi duplikat belum (P1) |
| Input pesanan | ✅ | Form `/admin/orders/create` lengkap (lihat P0 #3); ekspres khusus belum ada (estimasi bisa dipercepat manual) |
| Daftar & cari pesanan | ✅ Dasar | Cari nomor/nama/HP, filter status & pembayaran; aksi ubah status tersedia di tiap baris/kartu; filter tanggal belum (P1) |
| Ubah status & batal | ✅ | Tombol satu ketukan di tabel desktop & kartu mobile ("Mulai Cuci" s.d. "Selesaikan"), tombol "Opsi" membuka dialog pop-up untuk lompat tahap/batal dengan konfirmasi pop-up, transisi maju saja & status terminal terkunci, batal wajib alasan, alasan & waktu batal tampil di daftar (P0 #4) |
| Nota / struk | ⏸️ Ditunda | Simpan → daftar dengan nomor nota + tombol "Pesanan Baru" sudah ada; cetak A5/thermal + profil usaha ditunda |
| Manajemen akun staf | ❌ | Backlog #8: role `owner` di atas `admin`/`staff`, owner kelola akun staf, non-owner tidak bisa mengelola pengguna lain, akun owner dilindungi |

## Fase 2 — Pembayaran & Kas (0%)

Belum ada tabel/UI untuk:

- Pembayaran per pesanan (tanggal, nominal, metode) & pembayaran bertahap (DP + pelunasan)
- Sisa tagihan otomatis & daftar piutang
- Kas masuk otomatis dari pembayaran, kas keluar/refund dengan alasan
- Pengeluaran + kategori bawaan, buku kas saldo berjalan, saldo awal, tutup kas harian
- Yang tersedia saat ini baru `paid_amount` dan `payment_status` (unpaid/partial/paid) di pesanan.

## Fase 3 — Dashboard & Laporan (awal)

- Sudah ada: tombol "+ Pesanan Baru", jumlah pesanan hari ini, grafik pendapatan 14 hari (fixed), pesanan terbaru, ringkasan jumlah per status di halaman pesanan.
- Belum ada: ringkasan pendapatan/pengeluaran/laba hari ini, piutang berjalan, daftar perlu tindakan, grafik 7/30 hari, laporan F-8.1 s.d. F-8.10, ekspor PDF/Excel/CSV, backup & pengaturan.
- Catatan: grafik "pendapatan" dashboard masih menjumlahkan `total_price` pesanan non-batal (termasuk yang belum dibayar/piutang) — perlu diselaraskan setelah modul pembayaran ada.

## Fase 4 — Uji & Rilis (0%)

Belum ada: uji lintas browser/perangkat, uji skalabilitas 50.000 pesanan, backup harian, draf lokal saat offline, audit aksesibilitas kontras, CI (belum ada GitHub Actions), migrasi data produksi, dan rencana rilis.

## Non-Fungsional

| Aspek | Status | Keterangan |
|---|---|---|
| Waktu, locale, Rupiah | ✅ | `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID` (PR #4); tampilan Rupiah & tanggal Indonesia |
| Mobile 360px & aksesibilitas | ✅ Dasar | Drawer/hamburger, kartu mobile, target ketuk ≥44px, fokus & `inert` pada drawer (PR #3); audit kontras menyeluruh belum |
| Performa < 2 detik | ✅ (lokal) | OPcache + cache config/route/view, prewarm server lokal; median TTFB ±54–119 ms setelah optimasi; PR #6 menonaktifkan injeksi Boost browser logger. Belum benchmark produksi |
| Keamanan | ✅ | Hash password, CSRF, escape Blade, query builder/Eloquent, rate limit login, middleware admin; HTTPS tergantung deploy |
| Kualitas kode | ✅ Dasar | Pint (PR #5), seeder produksi dijaga (PR #5), 74 tes/382 assertion; CI belum ada, README masih boilerplate |
| Backup & offline | ❌ | Belum ada (P2) |
| Skalabilitas 50.000 pesanan | ❌ | Belum diuji (P3) |

## Urutan Kerja Berikutnya

1. **Backlog #8 — Owner kelola akun staf**
   Tambahkan role `owner` di atas `admin`/`staff`; owner dapat membuat, mengubah, menonaktifkan, dan mereset kata sandi akun staf; non-owner tidak bisa mengelola pengguna lain; akun owner dilindungi dari terhapus/terkunci.
2. **Sisa P0 #7 — Ubah password sendiri**
   Halaman/form ubah kata sandi untuk pengguna yang sedang login + tes.
3. **P1/P2** — CRUD & pencarian pelanggan, filter tanggal, edit pesanan + audit log, pembayaran/piutang/kas/pengeluaran/tutup kas, laporan & ekspor, backup, CI, README.
4. **Nota (#5)** — tetap ditunda sampai dibutuhkan.

## Riwayat Milestone (semua sudah merged ke `main`)

| PR | Branch | Isi | Status |
|---|---|---|---|
| #1 | `feat/p0-1-services` | Halaman master layanan (index/create/edit) | ✅ Merged |
| #2 | `feat/p0-2-order-schema` | Skema `customers`, `order_items`, kolom diskon/DP/dll. + backfill | ✅ Merged |
| #3 | `feat/frontend-unslop` | Poles UI admin, kartu mobile, target ketuk ≥44px, fokus drawer | ✅ Merged |
| #4 | `fix/p0-6-timezone-locale` | Timezone `Asia/Jakarta`, locale `id` | ✅ Merged |
| #5 | `chore/quality-guards` | Pint + guard seeder produksi | ✅ Merged |
| #6 | `fix/stable-page-navigation` | Hentikan injeksi Boost browser logger di setiap halaman | ✅ Merged |
| #7 | `feat/p0-3-order-form` | Form pesanan baru + nomor nota otomatis | ✅ Merged |
| #8 | `feat/p0-3-order-form` | Stepper qty 0,1 (desimal) & bilangan bulat (pcs/set) | ✅ Merged |
| #9 | `docs/revise-nota-and-owner-plan` | Catat penundaan nota + backlog owner/staf | ✅ Merged |

> Dokumen ini merangkum progres; rincian per requirement (ID F-x.x) ada di `docs/gap-analysis.md`. Perbarui keduanya saat sebuah tahap selesai.
