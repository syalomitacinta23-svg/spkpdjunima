# Ringkasan Perubahan & Perbaikan

## Root Penyebab Masalah Utama

Proyek asli menggunakan `session_name("session_" . md5($username))` untuk membuat session berbeda per user. Ini justru menyebabkan konflik:
- Setiap halaman yang tidak menyertakan `session_name()` yang sama akan gagal membaca session → redirect ke login
- Admin login dengan session berbeda, sehingga cek `$_SESSION['role']` gagal
- Halaman upload / tambah berkas gagal membaca session → redirect ke login

**Solusi:** Semua file diubah ke `session_start()` standar tanpa `session_name()`.

---

## Perbaikan Per File

### `cek_login.php`
- Simpan `id_user`, `nip`, `username`, `role` ke `$_SESSION` standar
- Redirect ke `pengguna.php?username=...` setelah login berhasil

### `cek_login2.php`
- `session_start()` dipindah ke baris paling atas (sebelum `require koneksi`)
- Simpan `admin_id`, `admin_username`, `role`, `fakultas` ke session
- Role `superadmin` → `admin.php`, role `admin_fakultas` → `admin_fakultas.php`

### `pengguna.php`
- Hapus `session_name()` kustom; gunakan `session_start()` biasa
- Cek login berdasarkan `$_SESSION['id_user']` dan `$_SESSION['username']`

### `admin.php`
- Hapus `session_name()` kustom
- Cek login: `$_SESSION['admin_username']` + `role === 'superadmin'`
- **Admin pusat sekarang bisa login**

### `pangkat_fungsional.php`
- Tambah tombol **Tambah File** (mengarah ke `berkas_fungsional.php`)
- Tombol **Ajukan** hanya aktif jika sudah ada berkas (dinonaktifkan jika belum ada berkas)
- Usulan yang status ≥ 1 tidak tampilkan tombol Ubah/Hapus/Tambah File/Ajukan

### `pangkat_golongan.php`
- Sama seperti `pangkat_fungsional.php` — cek berkas sebelum bisa diajukan

### `ubahberkas.php` (fungsional)
- Pilihan sekarang **Lektor** dan **Asisten Ahli** (sebelumnya salah isi)
- Tambah cek status: tidak bisa ubah jika sudah diajukan

### `ubahberkas_golongan.php`
- Perbaiki `session_start()`, hapus session_name kustom
- Tambah cek status: tidak bisa ubah jika sudah diajukan

### `detail_berkas.php` (fungsional)
- Jika status usulan ≥ 1 (sudah diajukan): sembunyikan kolom Aksi (hapus)
- Tampilkan notifikasi info bahwa berkas tidak bisa diedit
- Perbaiki JOIN query menggunakan `usulan_fungsional`

### `detailberkas_golongan.php`
- Sama seperti `detail_berkas.php` — sembunyikan hapus jika sudah diajukan
- Perbaiki JOIN query menggunakan `usulan_golongan`

### `berkas_fungsional.php`
- Hapus `session_name()` kustom, gunakan `session_start()` standar
- Tidak lagi redirect ke login saat buka tambah berkas

### `berkas_lektor.php` & `berkas_asistenahli.php`
- Hapus `session_name()` kustom
- Validasi `id_usulan` dari GET

### `upload_lektor.php` & `upload_asistenahli.php`
- Selalu menyertakan `id_usulan` dalam INSERT ke tabel `berkas_upload` / `berkas_upload2`

### `berkas_golongan.php`
- Hapus kode duplikat (ada dua blok PHP dalam satu file)
- Hapus `session_name()` kustom
- Tambah verifikasi usulan milik pengguna + belum diajukan

### `upload_golongan.php`
- Hapus `session_name()` kustom
- Perbaiki variabel `$nilai_usulan` yang tidak terdefinisi (penyebab error)
- Folder upload diubah ke `uploads3/` (terpisah dari lektor)

### `halaman_adminfakultas.php` (home admin fakultas)
- Perbaiki query statistik: sebelumnya menghitung dari `berkas_upload` yang bisa null
- Sekarang menghitung dari `usulan_fungsional` & `usulan_golongan` dengan `status >= 1`
- **Eror di halaman home admin fakultas teratasi**

### `data_lektor2.php`
- Ubah query utama: tampilkan `usulan_fungsional` dengan `jenis_usulan='Lektor'` dan `status >= 1`
- **Hanya tampilkan usulan yang sudah diajukan** (status ≥ 1), bukan semua berkas
- Tampilkan per-usulan, bukan per-user

### `data_asistenahli2.php`
- Sama seperti `data_lektor2.php` untuk Asisten Ahli

### `data_golongan2.php`
- Tampilkan `usulan_golongan` dengan `status >= 1` dari pengguna di fakultas admin
- Tampilkan per-usulan

### `hapus_fungsional.php` *(file baru)*
- Menangani hapus berkas dari `berkas_upload` (lektor) dan `berkas_upload2` (asisten ahli)

### `hapus_usulan.php` *(file baru)*
- Hapus usulan fungsional beserta seluruh berkasnya (cascade)
- Hanya bisa hapus jika status = 0

### `hapus_usulan_golongan.php` *(file baru)*
- Hapus usulan golongan beserta seluruh berkasnya
- Hanya bisa hapus jika status = 0

### `hapus_golongan.php`
- Perbaiki session, redirect kembali ke halaman detail setelah hapus

### `logout.php`
- Tambah `session_unset()` sebelum `session_destroy()` agar bersih

---

## Database (`kenaikanpangkat.sql`)

### Perubahan Struktur Penting:
- Tabel `usulan_fungsional` dan `usulan_golongan` menggunakan kolom `id_pengguna` (FK ke `pengguna.id_user`)
- Tabel `berkas_upload`, `berkas_upload2`, `berkas_upload3` memiliki kolom `id_usulan` (FK ke masing-masing tabel usulan)
- Semua FK menggunakan `ON DELETE CASCADE` agar data bersih saat dihapus
- `berkas_upload3` menggunakan folder `uploads3/` (terpisah dari `uploads/` milik lektor)

### Alur Status Usulan:
| Status | Keterangan |
|--------|------------|
| `0` | Usulan dibuat (bisa edit, hapus, tambah berkas) |
| `1` | Diajukan ke admin fakultas (read-only di sisi pengguna) |
| `2` | Disetujui unit kerja (admin fakultas approve) |
| `3` | Disetujui kepegawaian UNIMA (admin pusat approve) |

### Akun Default:
| Role | Username | Password |
|------|----------|----------|
| Admin Pusat | `superadmin` | `admin123` |
| Admin Fak. FKIP | `admin_fkip` | `admin123` |
| Pengguna | NIP di tabel pengguna | `user123` |

