# Gap Analysis: LaunTry vs PRD Aplikasi Web Manajemen Laundry

- **Proyek:** LaunTry (Laravel 13 + Blade + Tailwind)
- **Dokumen acuan:** PRD Aplikasi Web Manajemen Laundry (Internal) v1.0 (MVP), 13 Desember 2026
- **Tanggal review:** 13 Desember 2026 (diperbarui 25 Desember 2026)
- **Metode:** pembacaan kode (route, controller, model, migration, view, tes), `php artisan route:list`, `php artisan test`
- **Verifikasi terakhir:** 25 Desember 2026 — 74 tes lulus, 382 assertion; Pint bersih; `npm run build` sukses

## Ringkasan

Dari **61 butir fungsional** PRD:

| Status | Jumlah |
|---|---|
| ✅ Terpenuhi | 14 |
| ⚠️ Sebagian | 13 |
| ❌ Belum ada | 34 |
| **Setara selesai** (⚠️ dihitung 0,5) | **±34%** |

Kesimpulan: proyek masih kerangka awal dan baru mencakup sebagian Fase 1. Modul inti PRD input pesanan sudah tersedia (form pelanggan + multi item + diskon + DP + estimasi + nomor nota), dan alur ubah status pesanan + pembatalan beralasan sudah berjalan. Halaman master layanan dan skema pelanggan/multi-item sudah lengkap; pekerjaan inti berikutnya adalah manajemen akun staf oleh owner (Backlog #8) lalu ubah password sendiri (P0 #7). Nota ditunda karena belum diperlukan untuk saat ini.

Legenda status:

- ✅ terpenuhi sesuai PRD
- ⚠️ sebagian / perlu penyesuaian
- ❌ belum ada
- Prioritas: **P0** blocker Fase 1, **P1** Fase 2, **P2** Fase 3, **P3** pasca-MVP

> Catatan: PRD memberi ID `F-8.x` untuk laporan, tetapi butir 5.7 (Dashboard) dan 5.10 (Pengaturan) tidak diberi ID. Di dokumen ini diberi label `D-x` dan `S-x`.

## 5.1 Autentikasi & Keamanan

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-1.1 | Login email/username + password | ⚠️ | Hanya email (`LoginRequest`); tidak ada username | P0 |
| F-1.2 | Remember me | ✅ | Checkbox "Ingat saya" + `Auth::attempt(..., remember)` | — |
| F-1.3 | Logout + ubah password | ⚠️ | Logout ada; ubah password belum ada | P0 |
| F-1.4 | Semua halaman terproteksi | ✅ | Middleware `auth` + `admin`, guest diarahkan ke login | — |
| F-1.5 | Role owner & staff disiapkan | ✅ | `UserRole::Admin/Staff`; staff sengaja belum diaktifkan | — |

## 5.2 Pesanan (prioritas utama PRD)

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-2.1 | Pilih pelanggan lama / tambah baru di form yang sama | ✅ | Form pesanan: pelanggan terdaftar atau pelanggan baru inline | P0 |
| F-2.2 | Tambah item layanan + qty + harga otomatis | ✅ | Harga & subtotal dihitung server dari master layanan (snapshot) | P0 |
| F-2.3 | Multi item per pesanan | ✅ | Baris item dinamis (maks. 20) tersimpan di `order_items` | P0 |
| F-2.4 | Catatan, diskon nominal/persen, ekspres, antar-jemput | ⚠️ | Catatan, diskon nominal/persen, dan biaya antar-jemput ✅; ekspres khusus belum ada (estimasi bisa dipercepat manual) | P0 |
| F-2.5 | Estimasi selesai otomatis, bisa diubah | ✅ | Otomatis dari durasi layanan terlama sejak diterima; bisa diubah sebelum simpan | P0 |
| F-2.6 | Nomor nota otomatis `LDY-YYYYMMDD-XXX` | ✅ | Generator urut per hari di `Order::generateOrderNumber()` | P0 |
| F-2.7 | Status bayar: Belum / DP / Lunas | ✅ | `paid_amount` saat input; status terisi otomatis dari nominal | P0 |
| F-2.8 | Simpan → cetak/bagikan nota + "pesanan baru lagi" | ⚠️ | Simpan → daftar pesanan dengan nomor nota + tombol Pesanan Baru ✅; cetak/bagikan nota ditunda — belum diperlukan untuk saat ini (keputusan 14/12/2026) | P0 |
| F-2.9 | Daftar + cari + filter status/tanggal/bayar | ⚠️ | Cari, status, bayar ✅; filter tanggal ❌ | P1 |
| F-2.10 | Alur Diterima → Diproses → Selesai → Diambil (+Batal) | ✅ | 7 status dengan transisi eksplisit: maju boleh lompat tahap, tidak bisa mundur, Selesai & Dibatalkan terkunci; tidak ada status "Diantar" terpisah (antar-jemput lewat biaya pengantaran) | P0 |
| F-2.11 | Ubah status satu ketukan, termasuk dari daftar | ✅ | Tombol satu ketukan di tabel desktop & kartu mobile (`PATCH /admin/orders/{order}/status`); tombol "Opsi" membuka dialog pop-up berisi lompat tahap & form batal dengan konfirmasi pop-up; label aksi per tahap; 14 tes fitur + 5 tes unit | P0 |
| F-2.12 | Edit selama belum diambil + riwayat perubahan | ❌ | Tidak ada edit maupun audit trail | P1 |
| F-2.13 | Pembatalan wajib alasan | ✅ | Form batal di dialog "Opsi" wajib alasan (trim, 3–500 karakter) dengan konfirmasi pop-up; `cancelled_at` + `cancellation_reason` tersimpan, alasan & waktu tampil di daftar; pesanan batal dikecualikan dari pendapatan dashboard | P0 |
| F-2.14 | Penanda terlambat & selesai belum diambil | ⚠️ | Badge "Terlambat" ✅; status selesai-belum-diambil tidak dibedakan | P1 |

## 5.3 Pelanggan

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-3.1 | Data nama, HP/WA, alamat, catatan | ⚠️ | Tabel/model `Customer` sudah ada; CRUD/UI belum | P0 |
| F-3.2 | Tambah, ubah, cari pelanggan | ⚠️ | Tambah pelanggan baru lewat form pesanan ✅; ubah/cari & halaman CRUD pelanggan belum | P0 |
| F-3.3 | Riwayat pesanan & total transaksi per pelanggan | ❌ | Tidak bisa tanpa relasi customer | P1 |
| F-3.4 | Tautan cepat WhatsApp dengan pesan siap kirim | ❌ | Belum ada | P1 |
| F-3.5 | Deteksi duplikasi no. HP | ❌ | Belum ada; mustahil tanpa master pelanggan | P1 |

## 5.4 Master Layanan & Harga

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-4.1 | Kelola nama, satuan (kg/pcs/m²/paket), harga, durasi (jam/hari), aktif | ⚠️ | CRUD + halaman index/create/edit sudah ada ✅; hapus & toggle aktif/nonaktif memakai dialog konfirmasi pop-up; satuan m²/paket belum ada; durasi hanya jam | P0 |
| F-4.2 | Contoh awal: CKS, Setrika, Dry Clean, Bed Cover, Sepatu, Karpet | ⚠️ | Seeder 6 layanan; belum ada Dry Clean, Sepatu, Karpet | P1 |
| F-4.3 | Perubahan harga tidak mengubah pesanan lama | ✅ | Snapshot `service_name`, `unit`, dan `unit_price` disimpan di `order_items` | — |

## 5.5 Pembayaran & Kas Masuk

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-5.1 | Pembayaran per pesanan: tanggal, nominal, metode | ❌ | Tidak ada tabel `payments` | P1 |
| F-5.2 | Pembayaran bertahap (DP lalu pelunasan) | ❌ | Belum ada | P1 |
| F-5.3 | Sisa tagihan otomatis + daftar piutang | ❌ | Belum ada | P1 |
| F-5.4 | Pembayaran otomatis jadi kas masuk | ❌ | Buku kas belum ada | P1 |
| F-5.5 | Refund/pembatalan tercatat kas keluar + alasan | ❌ | Belum ada | P1 |

## 5.6 Kas & Pengeluaran

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-6.1 | Pengeluaran: tanggal, kategori, nominal, deskripsi, metode, foto bukti | ❌ | Belum ada modul | P1 |
| F-6.2 | Kategori bawaan (Deterjen, Listrik, Gaji, dll.) + bisa diubah | ❌ | Belum ada | P1 |
| F-6.3 | Kas masuk lain (mis. modal tambahan) | ❌ | Belum ada | P1 |
| F-6.4 | Buku kas kronologis + saldo berjalan | ❌ | Belum ada | P1 |
| F-6.5 | Saldo awal kas dapat diatur | ❌ | Belum ada | P1 |
| F-6.6 | Tutup kas harian: sistem vs fisik + selisih | ❌ | Belum ada | P1 |
| F-6.7 | Edit/hapus pengeluaran + audit (soft delete) | ❌ | Belum ada | P1 |

## 5.7 Dashboard (tanpa ID di PRD)

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| D-1 | Tombol besar "+ Pesanan Baru" | ✅ | Tombol Pesanan Baru di dashboard dan daftar pesanan menuju form input | P0 |
| D-2 | Ringkasan hari ini: pesanan, pendapatan, pengeluaran, laba | ⚠️ | Hanya jumlah pesanan hari ini | P1 |
| D-3 | Jumlah pesanan per status | ❌ | Hanya ada di halaman pesanan, bukan dashboard | P2 |
| D-4 | Total piutang berjalan | ❌ | Belum ada | P2 |
| D-5 | Daftar pesanan perlu tindakan (siap diambil, terlambat) | ❌ | Yang ada hanya "pesanan terbaru" | P2 |
| D-6 | Grafik pendapatan 7/30 hari | ⚠️ | Grafik ada tetapi 14 hari fixed (`DashboardController`) | P2 |

## 5.8 Laporan

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-8.1 | Penjualan harian/mingguan/bulanan/kustom | ❌ | Belum ada modul laporan | P2 |
| F-8.2 | Pesanan per status/layanan + rata-rata nilai | ❌ | Belum ada | P2 |
| F-8.3 | Pengeluaran per kategori & periode | ❌ | Belum ada | P2 |
| F-8.4 | Laba rugi sederhana | ❌ | Belum ada | P2 |
| F-8.5 | Arus kas per periode | ❌ | Belum ada | P2 |
| F-8.6 | Umur piutang | ❌ | Belum ada | P2 |
| F-8.7 | Pelanggan teratas/baru/frekuensi | ❌ | Belum ada | P2 |
| F-8.8 | Layanan terlaris | ❌ | Belum ada | P2 |
| F-8.9 | Ekspor PDF + Excel/CSV | ❌ | Belum ada | P2 |
| F-8.10 | Perbandingan periode sebelumnya | ❌ | Belum ada | P2 |

## 5.9 Nota/Struk

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| F-9.1 | Isi nota lengkap (usaha, item, diskon, dibayar, sisa, estimasi) | ❌ | Belum ada — **ditunda 14/12/2026**, belum diperlukan untuk saat ini | P0 |
| F-9.2 | Cetak A5/A4 + thermal 58/80mm via browser | ❌ | Tidak ada print stylesheet — ditunda bersama F-9.1 | P0 |
| F-9.3 | Simpan PDF + bagikan via WhatsApp | ❌ | Belum ada | P1 |
| F-9.4 | Profil usaha (nama, alamat, kontak, logo, footer nota) | ❌ | Belum ada — ditunda bersama nota | P0 (dibutuhkan nota) |

## 5.10 Pengaturan (tanpa ID di PRD)

| ID | Requirement | Status | Gap / bukti | Prioritas |
|---|---|---|---|---|
| S-1 | Profil usaha, format nomor nota, layanan, kategori, metode bayar, pengguna | ❌ | Belum ada | P2 (format nota P0) |
| S-2 | Backup & ekspor seluruh data | ❌ | Belum ada | P2 |

## Non-Fungsional

| Aspek | Status | Gap / bukti | Prioritas |
|---|---|---|---|
| Performa < 2 detik | ⚠️ | Belum diukur; form pesanan belum ada | P0 (setelah form) |
| Mobile-first, nyaman 360px, target ketuk ≥44px | ❌ | Sidebar selalu tampil tanpa hamburger; tabel min 960px; tombol ±40px | P0 |
| Backup harian + draf lokal saat koneksi putus | ❌ | Tidak ada jadwal backup; tidak ada draft | P2 |
| Keamanan (hash, CSRF, XSS, SQLi, rate limit, sesi) | ✅ | Semua terpenuhi; HTTPS tergantung deploy | — |
| Kompatibilitas browser & iOS/Android | ⚠️ | Belum diuji lintas browser/perangkat | P2 |
| Aksesibilitas | ⚠️ | Label form lengkap; kontras/fokus belum diaudit | P2 |
| Bahasa Indonesia, Rupiah, WIB, dd/mm/yyyy | ⚠️ | UI & Rp ✅; **timezone UTC** (`config/app.php`) dan **locale `en`** (`.env`) | P0 |
| Skalabilitas 50.000 pesanan | ❌ | Belum diuji; sebagian query pakai `LIKE` tanpa index | P3 |
| Maintainability | ⚠️ | Struktur rapi; belum modular untuk kas/pelanggan; belum ada cabang | P1 |

## Kriteria Penerimaan

| # | Kriteria | Hasil |
|---|---|---|
| 1 | Login + pesanan 2 layanan + pelanggan baru ≤60 detik | ⚠️ | Form mendukung 2 layanan + pelanggan baru inline; durasi ≤60 detik belum diukur formal |
| 2 | Total, diskon, sisa tagihan benar | ✅ | Dihitung server (snapshot harga) dan dicakup tes pembuatan pesanan |
| 3 | Perubahan status langsung tercermin di dashboard | ✅ | Ringkasan dashboard & pendapatan 14 hari ikut berubah setelah status diperbarui; pesanan batal tidak dihitung sebagai pendapatan; dicakup tes fitur |
| 4 | Pembayaran otomatis masuk buku kas | ❌ Belum ada |
| 5 | Pengeluaran memengaruhi laba rugi | ❌ Belum ada |
| 6 | Laporan bulanan ekspor PDF & Excel | ❌ Belum ada |
| 7 | Guest tidak bisa akses halaman/data | ✅ Middleware + semua tes auth lulus |
| 8 | Nyaman di layar 360px | ❌ Layout belum mobile-first |

## Mapping Fase Rilis PRD

| Fase | Cakupan | Progres |
|---|---|---|
| Fase 1 | Login, pelanggan, layanan, input + daftar pesanan, ubah status, nota | **5/7 ✅** (login, layanan, input + daftar pesanan, ubah status), pelanggan baru via form ✅; halaman pelanggan belum; nota ditunda — tidak diperlukan untuk saat ini |
| Fase 2 | Pembayaran, piutang, kas, pengeluaran, tutup kas | **0%** |
| Fase 3 | Dashboard, laporan, ekspor | **±20%** (dashboard dasar) |
| Fase 4 | Uji, migrasi data, rilis | **0%** |

## Skema Data vs PRD (bagian 7)

| Entitas PRD | Ada? | Catatan |
|---|---|---|
| User | ✅ | Tanpa `username` |
| Customer | ✅ | Tabel/model `customers` + backfill dari pesanan lama |
| Service | ✅ | Plus `code`, `category`, `min_quantity` |
| Order | ✅ | `customer_id`, diskon, `delivery_fee`, `created_by`, `paid_amount`; format nomor nota belum otomatis |
| OrderItem | ✅ | Multi-layanan + snapshot nama/satuan/harga |
| Payment | ❌ | Belum ada tabel; baru `paid_amount` di order |
| CashTransaction | ❌ | — |
| ExpenseCategory | ❌ | — |
| CashClosing | ❌ | — |
| AuditLog | ❌ | — |
| BusinessSetting | ❌ | — |

## Backlog P0

1. ~~Lengkapi view layanan (`admin.services.index/create/edit`) → perbaiki halaman 500.~~ **Selesai 13/12/2026** — halaman index/create/edit, menu sidebar, flash message, dan 12 tes fitur.
2. ~~Rombak skema: `customers`, `order_items`, `discount`, `delivery_fee`, `paid_amount`, `created_by`.~~ **Selesai 13/12/2026** — migrasi + backfill data lama, model/factory/seeder, tampilan daftar pesanan, dan tes.
3. ~~Form input pesanan (pelanggan + multi item + diskon + DP + estimasi) + generator nomor nota.~~ **Selesai 14/12/2026** — halaman pesanan baru (pelanggan lama/baru inline, multi item dengan snapshot harga, diskon nominal/persen, biaya antar-jemput, status bayar otomatis dari DP, estimasi otomatis/manual), generator `LDY-YYYYMMDD-XXX`, dan 11 tes pembuatan pesanan.
4. ~~Aksi ubah status + batal dengan alasan.~~ **Selesai 25/12/2026** — route `PATCH /admin/orders/{order}/status` + form request; transisi maju satu tahap atau lompat tahap (tidak bisa mundur, Selesai/Dibatalkan terkunci); batal wajib alasan 3–500 karakter dengan `cancelled_at` + `cancellation_reason`; tombol satu ketukan di tabel desktop & kartu mobile; tombol "Opsi" membuka dialog pop-up untuk lompat tahap/batal dengan konfirmasi pop-up; hapus & toggle layanan juga memakai dialog konfirmasi pop-up; dashboard mencerminkan perubahan status; 24 tes baru (19 fitur + 5 unit).
5. ~~Nota (A5/thermal) + profil usaha.~~ **Ditunda 14/12/2026** — belum diperlukan untuk saat ini; dikerjakan lagi bila kebutuhan nota muncul.
6. Set `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, rapikan layout 360px.
7. Ubah password + tes fitur untuk layanan & pembuatan pesanan. _(Tes layanan dan pembuatan pesanan sudah selesai; ubah password belum.)_
8. Manajemen akun staf oleh owner — akun utama berstatus pemilik (`owner`) dapat membuat, mengubah, menonaktifkan, dan mereset kata sandi akun staf; akun non-owner tidak dapat mengelola pengguna lain. Role `owner` ditambahkan di atas role `admin`/`staff` yang ada (saat ini `canAccessAdmin()` hanya mengizinkan admin aktif), termasuk proteksi agar akun owner tidak terhapus atau terkunci. **Pengganti prioritas nota; dikerjakan setelah P0 #4.**

## Catatan Verifikasi

- Halaman layanan sudah dilengkapi (`admin.services.index/create/edit`), tersedia di sidebar, dan dicakup 12 tes fitur.
- Migrasi backfill diuji dengan data lama pada SQLite sementara: 3 pesanan → 2 pelanggan, 3 `order_items`, `paid_amount` benar, dan kolom legacy terhapus.
- Database lokal (MySQL `launtry`) tidak aktif saat review, sehingga data aktual tidak diperiksa; analisis skema berdasarkan migration.
- Seeder layanan berisi 6 layanan: CKS Reguler, CKS Ekspres, Cuci Kering Lipat, Setrika Uap Kiloan, Bed Cover, Jas & Kebaya.
- Tes pembuatan pesanan mencakup pelanggan terdaftar/baru, multi item, diskon nominal/persen, DP/lunas, estimasi otomatis/manual, nomor nota berurutan, dan penolakan validasi (qty minimal, layanan nonaktif, bayar melebihi total, diskon melebihi subtotal).
- Ubah status pesanan (P0 #4) diuji dengan 14 tes fitur (otorisasi tamu/staf, maju satu ketukan, lompat tahap, tolak mundur, status terminal terkunci, selesai mengisi `completed_at`, batal wajib alasan + trim + batas 3–500 karakter, alasan tampil di daftar, dashboard) dan 5 tes unit transisi status; migrasi menambah `cancelled_at` dan `cancellation_reason` nullable sehingga pesanan batal lama tetap dapat ditampilkan.
- Dialog konfirmasi pop-up diuji dengan 5 tes fitur: dialog bersama ter-render di layout admin, aksi hapus/toggle layanan memakai atribut konfirmasi (tanpa `confirm()` bawaan browser), tombol "Opsi" membuka dialog pop-up (bukan panel inline `<details>`), dialog "Opsi" terbuka kembali otomatis setelah error validasi, dan aksi lompat status/batal memakai dialog konfirmasi yang sama.

## Log Perubahan

- **13/12/2026** — P0 #1 selesai: halaman master layanan (index, create, edit), menu "Layanan" di sidebar, flash message admin, guard hapus layanan yang sudah dipakai pesanan, dan 12 tes fitur.
- **13/12/2026** — P0 #2 selesai: tabel `customers` dan `order_items`, kolom diskon/`delivery_fee`/`paid_amount`/`created_by` pada `orders`, migrasi backfill data lama, status pembayaran `partial`, pembaruan daftar pesanan & dashboard, dan tes.
- **14/12/2026** — P0 #3 selesai: form input pesanan baru (pelanggan lama/baru inline, multi item dinamis dengan snapshot harga, diskon nominal/persen, biaya antar-jemput, DP dengan status bayar otomatis, estimasi selesai otomatis/manual), tombol Pesanan Baru di dashboard & daftar, generator nomor nota `LDY-YYYYMMDD-XXX`, dan 11 tes fitur pembuatan pesanan.
- **14/12/2026** — Keputusan prioritas: nota (backlog #5, F-9.1/F-9.2/F-9.4) ditunda karena belum diperlukan untuk saat ini. Sebagai gantinya ditambahkan backlog #8: manajemen akun staf oleh akun utama berstatus owner, dikerjakan setelah P0 #4.
- **25/12/2026** — P0 #4 selesai: aksi ubah status pesanan satu ketukan + opsi lompat tahap/batal di daftar desktop & kartu mobile, aturan transisi maju (tidak bisa mundur, Selesai & Dibatalkan terminal), pembatalan wajib alasan (`cancelled_at`, `cancellation_reason`), dan pembaruan dashboard; 14 tes fitur + 5 tes unit baru.
- **25/12/2026** — Konfirmasi aksi memakai dialog pop-up kustom (`<dialog>` + JS, tanpa dependensi baru): hapus/toggle layanan dan opsi lompat status/batal pesanan menampilkan dialog konfirmasi dengan pesan & tombol sesuai konteks; 3 tes fitur tambahan.
- **25/12/2026** — Tombol "Opsi" pada daftar pesanan kini membuka dialog pop-up (header nomor pesanan, status saat ini, lompat tahap, form batal) dan terbuka kembali otomatis setelah error validasi; 2 tes fitur tambahan.

## Cara Memakai Dokumen Ini

Perbarui kolom `Status` setiap kali sebuah requirement selesai, lalu sesuaikan angka pada bagian **Ringkasan** dan **Mapping Fase Rilis**. Item dianggap selesai hanya jika sudah ada alur UI, validasi, penyimpanan data, dan tes yang mencakupnya.
