# pertemuan-14

# P14 - Dasbor Analitik dan Laporan Transaksi Berbasis MVC

## A. Validasi Baseline P13

| Komponen | Hasil Pemeriksaan | Status |
|---|---|---|
| Sumber artefak P13 | Menggunakan hasil pengembangan P13 dari repositori `dpwl-2522500043-Nadia` sebagai dasar pengembangan P14. | Sesuai |
| Workspace dan konfigurasi | Workspace `dpwl-nim\` digunakan untuk pengembangan aplikasi secara kumulatif. Konfigurasi aplikasi, base_url, serta koneksi basis data disesuaikan dengan workspace. | Sesuai |
| Struktur aplikasi dan MVC | Struktur aplikasi menggunakan pola MVC dengan direktori application/config, controllers, models, views, helpers, serta komponen utama index.php. | Sesuai |
| Koneksi basis data | Aplikasi menggunakan PHP dan MySQLi dengan basis data MySQL melalui Laragon. | Sesuai |
| Tabel dan relasi basis data | Tabel t_sewa, t_pilih, t_mobil, t_bayar, t_penyewa, t_kembali, dan t_denda telah digunakan dalam pengembangan P13. Relasi antartabel telah diperiksa dan disesuaikan dengan kebutuhan transaksi. | Sesuai |
| Fitur P1–P13 | Fitur autentikasi, pengelolaan kendaraan, katalog, transaksi penyewaan, pembayaran, penyerahan kendaraan, pengembalian kendaraan, pengelolaan denda, serta riwayat transaksi penyewa telah dikembangkan secara bertahap. | Sesuai |

**Temuan dan perbaikan:**

- Struktur aplikasi dan komponen MVC telah tersedia sebagai dasar pengembangan P14.
- Koneksi basis data dan tabel transaksi telah digunakan dalam pengembangan fitur P13.
- Fitur pengembalian kendaraan dan pengelolaan denda telah dikembangkan dan diperiksa.
- Perbaikan pada Model denda dilakukan dengan menambahkan method `getDetailBuktiDenda()` yang sebelumnya belum tersedia.
- Pemeriksaan akhir terhadap seluruh fitur P1–P13 dilakukan untuk memastikan aplikasi tetap berjalan sebelum pengembangan P14.

**Status Baseline P13:** Siap Digunakan

**Catatan:** Pengembangan P14 dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur P1–P13 yang telah tersedia. Pengembangan selanjutnya difokuskan pada dasbor analitik dan laporan transaksi berbasis MVC tanpa membuat aplikasi baru atau mengubah struktur basis data yang sudah ada.

## B. Analisis Kebutuhan Dasbor Analitik dan Laporan Transaksi
### B.1. Kebutuhan Dasbor
Dasbor menyajikan enam indikator utama:
1. Total transaksi penyewaan.
2. Total kendaraan yang disewa.
3. Total pembayaran terverifikasi.
4. Total nominal pembayaran terverifikasi.
5. Total transaksi selesai.
6. Total denda tercatat.
Visualisasi menggunakan **Doughnut Chart** untuk menampilkan jumlah transaksi berdasarkan status.
### B.2. Kebutuhan Pengolahan Data
Pengolahan data menggunakan tabel transaksi, penyewa, kendaraan, pembayaran, pengembalian, dan denda
sesuai relasi basis data aplikasi.
Dasar periode disesuaikan dengan jenis informasi:
- Transaksi dan kendaraan: `t_sewa.tgl_mulai`.
- Transaksi selesai dan denda: `t_kembali.tgl_wkt_blk`.
- Pembayaran: `t_bayar.tgl_wkt_byr`.
Pengolahan menggunakan JOIN, prepared statement, dan fungsi agregasi dengan memperhatikan
kemungkinan penggandaan hasil akibat relasi antartabel.
### B.3. Kebutuhan Laporan
Laporan menyajikan informasi transaksi, penyewa, kendaraan, status transaksi, pembayaran, dan denda
sesuai ketersediaan data.
Penyaringan dilakukan berdasarkan periode yang dipilih. Hasil rincian dan rekapitulasi harus
konsisten dengan data sumber.
### B.4. Pembagian Tanggung Jawab MVC
- **Model:** mengambil dan mengolah data dasbor serta laporan.
- **Controller:** mengendalikan akses, memvalidasi parameter, dan menyiapkan data untuk View.
- **View:** menyajikan indikator, grafik donat, filter periode, dan laporan transaksi.
### B.5. Catatan Analisis

- Temuan atau keputusan khusus: Pengembangan dasbor dan laporan transaksi menggunakan tabel yang telah tersedia pada basis data P13 tanpa menambahkan tabel baru. Pengolahan data dilakukan menggunakan JOIN, prepared statement, fungsi agregasi, dan subquery sesuai kebutuhan.
- Hal yang perlu diperhatikan saat implementasi: Penggunaan relasi antartabel harus memperhatikan kemungkinan penggandaan data akibat relasi one-to-many. Dasar periode setiap informasi harus disesuaikan dengan tanggal transaksi, pembayaran, pengembalian, dan denda. Hasil indikator, grafik, serta laporan harus konsisten dengan data sumber dan menerapkan pembagian tanggung jawab MVC.

**Status Analisis:** Selesai

## C. Implementasi Model Dasbor Analitik dan Laporan Transaksi
### C.1. Implementasi Model Dasbor
Model Dasbor diimplementasikan pada `application/models/Dasbor_model.php` menggunakan PHP dan MySQLi
prepared statement.
Model ini menyediakan method untuk:
- `getRingkasan()` mengambil enam indikator dasbor berdasarkan periode dan kriteria pada kueri.
- `getTransaksiPerStatus()` menghitung transaksi berdasarkan status penyewaan.
- `getTransaksiPerPeriode()` mengelompokkan transaksi berdasarkan bulan tanggal mulai sewa.
- `getPembayaranPerPeriode()` mengelompokkan pembayaran valid berdasarkan bulan waktu pembayaran.
- `getLaporanTransaksi()` mengambil laporan transaksi beserta jumlah kendaraan, total pembayaran
valid, dan total denda.
Method `ambilSatuBaris()` dan `ambilSemuaBaris()` digunakan untuk menjalankan prepared statement dan
mengembalikan hasil kueri dalam bentuk array.
Pengolahan data menggunakan subquery dan fungsi agregasi. Pada laporan transaksi, agregasi
kendaraan, pembayaran, dan denda dilakukan secara terpisah agar relasi one-to-many tidak
menggandakan nilai agregat per transaksi.
Periode transaksi, kendaraan, transaksi selesai, dan denda mengikuti `t_sewa.tgl_mulai`. Periode
pembayaran mengikuti `t_bayar.tgl_wkt_byr` dengan status pembayaran `valid`.

### D.1. Pengembangan Controller Admin
Controller Dasbor dikembangkan pada `application/controllers/Admin.php` dengan mengintegrasikan
`Dasbor_model.php`.
Pengembangan meliputi:
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan parameter `tanggal_mulai` dan `tanggal_selesai`.
- Validasi format dan validitas tanggal serta urutan periode.
- Pemanggilan method Model untuk mengambil ringkasan indikator, transaksi berdasarkan status dan
periode, serta pembayaran berdasarkan periode.
- Pengiriman data dan pesan kesalahan ke View `admin/index`.
- Pembatasan metode permintaan menggunakan method `wajibMetode()`.
Validasi tanggal dilakukan melalui method `validasiTanggal()` dengan format `YYYY-MM-DD` dan zona
waktu `Asia/Jakarta`.

### D.2. Implementasi Controller Laporan Transaksi
Controller Laporan dibuat pada `application/controllers/Laporan_controller.php` untuk menangani
halaman laporan transaksi.
Implementasi meliputi:
- Integrasi dengan `Dasbor_model.php`.
- Penerapan autentikasi admin melalui `require_admin_login()`.
- Pembatasan permintaan menggunakan metode HTTP `GET`.
- Penentuan periode bawaan dari awal bulan sampai tanggal hari ini.
- Pengambilan dan validasi parameter `tanggal_mulai` dan `tanggal_selesai`.
- Pemanggilan method `getLaporanTransaksi()` untuk mengambil data laporan.
- Penghitungan rekapitulasi pembayaran dan denda dari baris laporan yang sama.
- Pengiriman data laporan, filter, rekapitulasi, dan pesan kesalahan ke View `admin/laporan_sewa`.
- Penanganan kesalahan pengambilan data dari Model.
Validasi periode memastikan tanggal menggunakan format `YYYY-MM-DD`, merupakan tanggal kalender yang
valid, dan tanggal mulai tidak melebihi tanggal selesai.

### E.1. Penambahan Route Laporan Transaksi
Route laporan transaksi ditambahkan pada `application/config/routes.php` dengan pemetaan:
- URL: `admin/laporan/sewa`
- Controller: `Laporan_controller`
- Method: `sewa()`
Route tersebut digunakan untuk mengakses halaman laporan transaksi melalui Controller Laporan. Route
yang telah tersedia dari P1–P13 tetap dipertahankan.

### E.2. Penambahan Menu Laporan Transaksi
Navigasi admin dikembangkan pada `application/views/templates/sidebar.php`.
Perubahan meliputi:
- Mengubah label Dashboard menjadi Dasbor Analitik.
- Menambahkan menu Laporan dengan submenu Laporan Sewa.
- Menghubungkan submenu dengan route `admin/laporan/sewa`.
- Menampilkan penanda aktif pada menu sesuai route yang sedang dibuka.
- Mempertahankan menu administrasi yang telah tersedia pada P1–P13.
Navigasi menggunakan struktur menu AdminLTE 2.4.18 dan URL yang dibentuk melalui `site_url()`.

### E.3. Pemeriksaan Route dan Navigasi
Pemeriksaan dilakukan untuk memastikan route laporan telah diarahkan ke Controller yang sesuai dan
navigasi P14 telah terintegrasi dengan struktur menu aplikasi.
Aspek pemeriksaan meliputi:
1. Route `admin/laporan/sewa` diarahkan ke `Laporan_controller/sewa`.
2. Pemanggilan URL laporan mencapai proses pada method `sewa()`.
3. Menu Laporan memiliki tautan menuju route `admin/laporan/sewa`.
4. Menu Dasbor Analitik memiliki tautan menuju route dashboard.
5. Route dan menu administrasi P1–P13 tetap dipertahankan.
6. Pengendalian akses admin tetap mengikuti mekanisme autentikasi aplikasi.
Pada tahap ini, pesan View tidak ditemukan dapat diterima apabila menunjukkan bahwa Controller telah
mencapai proses pemanggilan View laporan. Kondisi tersebut belum menunjukkan bahwa halaman laporan
berhasil ditampilkan. Pengujian tampilan dilanjutkan setelah View dibuat pada tahap F.

Catat hasil pemeriksaan aktual berikut:

| No. | Aspek Pemeriksaan | Hasil Aktual | Status |
|---|---|---|---|
| 1 | Pemetaan route laporan | Route `admin/laporan/sewa` telah ditambahkan pada `routes.php` dan diarahkan ke `Laporan_controller/sewa`. | Sesuai |
| 2 | Pemanggilan method `sewa()` | Controller laporan berhasil dipanggil melalui route yang telah ditentukan. | Sesuai |
| 3 | Tautan menu Laporan | Menu Laporan dan submenu Laporan Sewa telah ditambahkan pada sidebar admin. | Sesuai |
| 4 | Tautan menu Dasbor Analitik | Menu Dasbor Analitik telah ditambahkan pada sidebar admin dan mengarah ke route `admin`. | Sesuai |
| 5 | Keberlanjutan route dan menu P1–P13 | Route dan menu sebelumnya tetap dipertahankan tanpa menghapus fitur yang sudah ada. | Sesuai |
| 6 | Pengendalian akses admin | Pengendalian akses tetap menggunakan mekanisme autentikasi aplikasi pada Controller laporan. | Sesuai |

**Catatan temuan dan perbaikan:**
- Route laporan sewa telah ditambahkan dan diarahkan ke Controller yang sesuai.
- Menu Laporan dan Dasbor Analitik telah ditambahkan pada sidebar admin.
- Pesan View tidak ditemukan dapat diterima pada tahap ini karena View laporan belum dibuat dan akan dilanjutkan pada tahap F.

**Status Pemeriksaan E.3:** Sesuai

### F.1. Pengembangan View Dasbor Admin
View dasbor admin dikembangkan pada `application/views/admin/index.php`.
Hasil implementasi meliputi:
1. Enam indikator utama dasbor.
2. Filter periode berdasarkan tanggal mulai dan tanggal selesai.
3. Informasi periode yang dipilih.
4. Satu grafik Doughnut berdasarkan status transaksi.
5. Keterangan status dan jumlah transaksi.
6. Integrasi Chart.js menggunakan aset lokal AdminLTE 2.4.18.
7. Penanganan kondisi data kosong.
**Catatan temuan dan perbaikan:**

- View dasbor admin berhasil dikembangkan sesuai kebutuhan modul P14.
- Filter periode tanggal digunakan untuk menampilkan data berdasarkan rentang waktu yang dipilih.
- Enam indikator utama dan grafik transaksi berdasarkan status ditampilkan pada halaman dasbor.
- Kondisi data kosong ditangani agar halaman tetap dapat ditampilkan dengan baik.
- Pengujian dilakukan untuk memastikan tampilan dan data dasbor sesuai dengan hasil dari controller dan model.

**Status Implementasi:** Selesai

### F.2. Pengembangan View Laporan Transaksi

View laporan transaksi dibuat pada `application/views/admin/laporan_sewa.php`.

Hasil implementasi meliputi:

1. Filter laporan berdasarkan tanggal mulai dan tanggal selesai.
2. Informasi periode laporan.
3. Rekapitulasi total pembayaran valid dan total denda.
4. Tabel rincian transaksi dan identitas penyewa.
5. Informasi periode sewa, kendaraan, dan status transaksi.
6. Total pembayaran valid dan total denda per transaksi.
7. Penanganan kondisi laporan tanpa data.

**Catatan temuan dan perbaikan:**

- View laporan sewa dibuat sesuai struktur template AdminLTE yang digunakan pada aplikasi.
- Filter periode menggunakan metode GET agar data laporan dapat ditampilkan berdasarkan tanggal yang dipilih.
- Data transaksi, pembayaran valid, dan denda ditampilkan dalam bentuk tabel dan ringkasan.
- Fungsi `htmlspecialchars()` digunakan untuk mengamankan data teks yang ditampilkan.
- Kondisi ketika tidak terdapat transaksi pada periode yang dipilih ditangani dengan menampilkan informasi bahwa data tidak ditemukan.

**Status Implementasi:** Selesai

### F.3. Pengujian View Dasbor dan Laporan Sewa

Pengujian dilakukan untuk memastikan View Dasbor Analitik dan Laporan Sewa dapat menampilkan data dari Controller dengan benar, filter periode berfungsi, serta fitur sebelumnya tetap dapat digunakan.

| No. | Skenario | Hasil Aktual | Status |
| --- | --- | --- | --- |
| 1 | Menampilkan dasbor analitik | Halaman dasbor menampilkan enam indikator utama dan informasi transaksi. | Selesai |
| 2 | Filter periode dasbor | Data indikator dan grafik menyesuaikan periode yang dipilih. | Selesai |
| 3 | Menampilkan grafik transaksi berdasarkan status | Grafik Doughnut dan keterangan jumlah transaksi berdasarkan status ditampilkan. | Selesai |
| 4 | Menampilkan halaman Laporan Sewa | Halaman Laporan Sewa dapat dibuka melalui menu Laporan. | Selesai |
| 5 | Filter periode laporan | Data laporan mengikuti tanggal mulai dan tanggal selesai yang dipilih. | Selesai |
| 6 | Menampilkan ringkasan pembayaran dan denda | Ringkasan total pembayaran valid dan total denda ditampilkan. | Selesai |
| 7 | Menampilkan tabel laporan transaksi | Tabel menampilkan kode sewa, penyewa, tanggal sewa, jumlah kendaraan, status, pembayaran, dan denda. | Selesai |
| 8 | Pengujian regresi menu dan fitur P1–P13 | Menu dan fitur sebelumnya tetap tersedia setelah penambahan Dasbor Analitik dan Laporan Sewa. | Selesai |

**Catatan pengujian:**

- Tanggal pengujian: 17 Desember 2026
- Data uji: Data transaksi sewa, penyewa, pembayaran valid, dan denda pada basis data aplikasi.
- Temuan: Pengujian dilakukan pada halaman Dasbor Analitik dan Laporan Sewa untuk memeriksa tampilan indikator, grafik, filter periode, ringkasan, dan tabel transaksi.
- Perbaikan: Memastikan integrasi View, Controller, Model, route, dan navigasi berjalan sesuai struktur MVC serta tidak menghilangkan fitur P1–P13.

**Status Implementasi:** Selesai