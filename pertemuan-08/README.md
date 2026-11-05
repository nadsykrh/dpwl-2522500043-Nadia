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

### 3. Implementasi CRUD Manajemen Penyewa

**File:**
- `application/controllers/Penyewa_controller.php`
- `application/models/Penyewa_model.php`
- `application/views/admin/penyewa_view.php`
- `routes.php`

Mengimplementasikan fitur CRUD (Create, Read, Update, Delete) pada Manajemen Penyewa menggunakan pola MVC dan MySQLi prepared statements.

Fitur yang dibuat:
- **Create:** Menambahkan data penyewa baru.
- **Read:** Menampilkan seluruh data penyewa.
- **Update:** Mengubah data penyewa, termasuk mengganti password jika diperlukan.
- **Delete:** Menghapus data penyewa.
- Password disimpan menggunakan `password_hash()` agar tidak tersimpan dalam bentuk teks biasa.

**Pengujian:** Berhasil melakukan tambah, tampil, ubah, dan hapus data penyewa. Seluruh proses CRUD berhasil diuji.