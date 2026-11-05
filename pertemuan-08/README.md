# pertemuan-08

### 1. Menu Navigasi

**File:** `application/views/templates/sidebar.php`

Menambahkan menu Manajemen Penyewa pada sidebar admin dengan URL `admin/penyewa` dan ikon pengguna.

**Pengujian:** Menu berhasil ditampilkan pada sidebar admin.

### 2. Tampilan Manajemen Penyewa

**File:** `application/views/admin/penyewa_view.php`

Membuat tampilan tabel data penyewa yang berisi username, password, NIK, nama lengkap, nomor HP, alamat, foto KTP, dan foto SIM A. Menambahkan form tambah dan ubah data penyewa serta tombol Ubah pada tabel.

**File pendukung:**
- `application/controllers/Penyewa_controller.php`
- `application/models/Penyewa_model.php`
- `routes.php`

**Pengujian:** Halaman Manajemen Penyewa berhasil menampilkan tabel data serta form tambah penyewa.