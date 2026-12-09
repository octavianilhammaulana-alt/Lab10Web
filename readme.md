# Praktikum 11: Autentikasi dan Manajemen Sesi PHP - Lab10Web

Nama : Octavian ILham Maulana
NIM : 312510275
Kelas : I251A  

Tabel `users` dari Praktikum 10 diperluas dengan kolom `password_hash` dan `role`:

```sql
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';
```

Struktur akhir tabel:

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT, auto increment | Primary key |
| `nama` | VARCHAR(100) | Nama pengguna |
| `email` | VARCHAR(120) | Unik (UNIQUE) |
| `password_hash` | VARCHAR(255) | Hasil `password_hash()`, bukan password asli |
| `role` | VARCHAR(20) | `user` (default) atau `admin` |

Role `admin` tidak tersedia di form registrasi. Akun admin diatur lewat phpMyAdmin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@gmail.com';
```

## Akun Uji

Password asli tidak dicantumkan. Di database, password hanya tersimpan sebagai hash.

| Email | Role | Kegunaan |
|-------|------|----------|
| `octaaa2006@gmail.com` | user | Menguji registrasi, login, dashboard, dan akses ditolak (403) |
| `admin@gmail.com` | admin | Menguji akses halaman admin |

## Struktur Direktori

```
Lab10Web/
├── .htaccess                 # URL rewrite ke index.php
├── config.php                # konfigurasi koneksi database
├── index.php                 # front controller, router, dan proteksi route [DIUBAH]
├── class/
│   ├── Database.php          # + findUserByEmail() dan register_user() [DIUBAH]
│   ├── Form.php
│   └── Auth.php              # [BARU]
├── module/
│   ├── artikel/              # CRUD dari Praktikum 10
│   ├── auth/                 # [BARU] register.php, login.php, logout.php
│   ├── dashboard/            # [BARU] index.php
│   └── admin/                # [BARU] kelola.php (khusus role admin)
├── template/
│   ├── header.php
│   ├── sidebar.php           # menu berdasarkan status login [DIUBAH]
│   └── footer.php
├── helpers/functions.php
├── assets/css/style.css
├── gambar/
└── screenshot/
```

<img src="screenshot/screenshot1.png">  

## Perubahan pada Base Project

| File | Perubahan |
|------|-----------|
| `class/Database.php` | Menambah `findUserByEmail($email)` untuk mencari akun, dan `register_user($nama, $email, $passwordhash)` untuk menyimpan akun baru dengan role `user`. Keduanya memakai *prepared statement*. |
| `class/Auth.php` | Class baru berisi `check()`, `user()`, `requireLogin()`, dan `requireRole($role)`. |
| `index.php` | `session_start()` dipanggil paling awal, `Auth.php` dimuat, route autentikasi didaftarkan ke whitelist, dan route terlindungi diperiksa lewat `$protectedRoutes` sebelum template ditampilkan. |
| `module/auth/` | Modul registrasi, login, dan logout. |
| `module/dashboard/` | Dashboard yang menampilkan nama, email, dan role dari session. |
| `module/admin/kelola.php` | Halaman admin yang dilindungi `Auth::requireRole("admin")`. |
| `template/sidebar.php` | Menampilkan menu Login dan Registrasi bila belum login, serta Dashboard, artikel, dan Logout bila sudah login. |

## Daftar Route

URL berbentuk `http://localhost/Lab10Web/<modul>/<halaman>`.

| Route | File | Proteksi |
|-------|------|----------|
| `auth/register` | `module/auth/register.php` | Publik |
| `auth/login` | `module/auth/login.php` | Publik |
| `auth/logout` | `module/auth/logout.php` | Publik (menghapus session) |
| `dashboard/index` | `module/dashboard/index.php` | Wajib login |
| `admin/kelola` | `module/admin/kelola.php` | Wajib login dan role `admin` (selain itu 403) |
| `artikel/index` | `module/artikel/index.php` | Publik |
| `artikel/add` | `module/artikel/tambah.php` | Publik |
| `artikel/edit` | `module/artikel/ubah.php` | Publik |
| `artikel/delete` | `module/artikel/hapus.php` | Publik |
| selain di atas | pesan 404 | Modul atau halaman tidak ditemukan |

## Langkah Praktikum dan Hasil

### 1. Registrasi Pengguna
Form registrasi (`auth/register`) menerima nama, email, password, dan konfirmasi password. Validasi dilakukan di server: nama dan email valid wajib diisi, password minimal 8 karakter, konfirmasi harus sama, dan email tidak boleh sudah terdaftar. Jika valid, password di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` lalu disimpan dengan role `user`.

<img src="screenshot/hasil1.png">  
<img src="screenshot/hasil2.png">  

### 2. Hash Password di Database
Pada tabel `users` di MariaDB, kolom `password_hash` berisi hash berawalan `$2y$10$`, bukan password asli. Kolom `role` berisi `user` untuk akun biasa dan `admin` untuk akun admin.

<img src="screenshot/hasil3.png">  

### 3. Login
Login (`auth/login`) mencari akun berdasarkan email dengan `findUserByEmail()`, lalu memeriksa password dengan `password_verify()`. Jika cocok, `session_regenerate_id(true)` dipanggil, data `id`, `nama`, `email`, dan `role` disimpan ke `$_SESSION["user"]` (tanpa password atau hash), lalu pengguna diarahkan ke dashboard. Jika gagal, tampil pesan umum "Email atau password tidak sesuai." agar tidak membocorkan apakah email terdaftar.

<img src="screenshot/hasil4.png">  

### 4. Dashboard Terproteksi
Dashboard menampilkan nama, email, dan role pengguna dari session, dengan seluruh nilai di-*escape* memakai `htmlspecialchars()`. Menu pada sidebar berubah menjadi Dashboard, Daftar Artikel, Tambah Artikel, dan Logout.

<img src="screenshot/hasil5.png">  

### 5. Logout
Logout mengosongkan `$_SESSION`, menghapus cookie session, memanggil `session_destroy()`, lalu mengarahkan pengguna ke halaman login.

<img src="screenshot/hasil6.png">  

### 6. Akses Dashboard Tanpa Login
Setelah logout, alamat `dashboard/index` dibuka langsung lewat address bar. Karena route ini ada di `$protectedRoutes`, `Auth::requireLogin()` mengalihkan pengguna ke halaman login.

<img src="screenshot/hasil7.png">  
<img src="screenshot/hasil8.png">  

### 7. Pengujian Role
Halaman `admin/kelola` dibuka oleh akun dengan role `user` dan ditolak dengan status **403** ("403 - Anda tidak memiliki hak akses."). Setelah login memakai akun dengan role `admin`, halaman yang sama dapat dibuka dan menampilkan "Halaman Admin".

<img src="screenshot/hasil9.png">
<img src="screenshot/hasil10.png">  
<img src="screenshot/hasil11.png">  
<img src="screenshot/hasil12.png">  
<img src="screenshot/hasil13.png">  
<img src="screenshot/hasil14.png">  

## Pengujian dan Skenario Praktikum

| No | Skenario | Hasil yang diharapkan | Bukti |
|----|----------|-----------------------|-------|
| 1 | Akses `/auth/register` | Form registrasi tampil | `hasil1` |
| 2 | Registrasi data kosong atau email tidak valid | Validasi server menolak data | Kode `register.php` |
| 3 | Password kurang dari 8 karakter | Registrasi ditolak | Kode `register.php` |
| 4 | Email sudah digunakan | Pesan "Email sudah terdaftar." | Kode `register.php` |
| 5 | Registrasi valid | Data tersimpan dan password berupa hash | `hasil2`, `hasil3` |
| 6 | Login dengan password salah | Ditolak dengan pesan umum | Kode `login.php` |
| 7 | Login benar | Session dibuat dan dashboard terbuka | `hasil4`, `hasil5` |
| 8 | Akses dashboard tanpa login | Dialihkan ke halaman login | `hasil7`, `hasil8` |
| 9 | Refresh dashboard | Status login tetap aktif (session) | Kode `Auth.php` |
| 10 | Logout lalu akses dashboard | Session berakhir dan akses ditolak | `hasil6` sampai `hasil8` |
| 11 | Akses route tak terdaftar | Router menampilkan 404 | Kode `index.php` |
| 12 | Role `user` membuka route admin | Server menolak dengan 403 | `hasil9` sampai `hasil11
` |
| 12.2 | Role `admin` membuka route admin | Halaman admin tampil | `hasil12` sampai `hasil14` |

## Kendala dan Solusi

1. **Error "Headers already sent" pada redirect login dan logout.** `session_start()` dan `header("Location: ...")` tidak boleh dipanggil setelah ada output. Solusinya, `session_start()` diletakkan di baris pertama `index.php` sebelum template menghasilkan output, ditambah `ob_start()`, dan tiap redirect diakhiri `exit`.
2. **Risiko pengguna memilih role admin lewat registrasi publik.** Jika role diambil dari form, siapa pun dapat mengirim `role=admin`. Solusinya, role tidak pernah dibaca dari input, tetapi di-*hardcode* `user` pada method `register_user()`. Akun admin diatur manual lewat phpMyAdmin dengan `UPDATE users SET role = 'admin' ...`.
3. **URL dan redirect tidak cocok dengan nama folder project.** Route auth dapat menghasilkan 404 atau redirect salah jika `RewriteBase`, URL pada `Auth.php`, dan tautan template tidak sama dengan nama folder di `htdocs`. Solusinya, semuanya disesuaikan dengan nama folder (`Lab10Web`) dan `mod_rewrite` dipastikan aktif.

## Pertanyaan Pemahaman

1. **Apa perbedaan autentikasi dan otorisasi?**
   * *Jawaban:* Autentikasi memastikan identitas pengguna, misalnya memeriksa email dan password saat login. Otorisasi menentukan hak akses pengguna setelah identitasnya terbukti, misalnya hanya role `admin` yang boleh membuka `admin/kelola`.

2. **Mengapa password tidak boleh disimpan sebagai teks biasa?**
   * *Jawaban:* Jika database bocor, semua password langsung terbaca dan bisa dipakai di layanan lain karena banyak orang memakai password yang sama. Dengan hash, yang tersimpan hanya representasi satu arah yang tidak bisa dikembalikan ke password asli, seperti terlihat pada kolom `password_hash` yang berawalan `$2y$10$`.

3. **Apa perbedaan `password_hash()` dan `password_verify()`?**
   * *Jawaban:* `password_hash()` membuat hash dari password (dengan salt acak) untuk disimpan saat registrasi. `password_verify()` membandingkan password yang diketik pengguna dengan hash tersimpan saat login dan mengembalikan `true` atau `false`.

4. **Apa fungsi `session_start()` dan mengapa dipanggil sebelum output?**
   * *Jawaban:* `session_start()` memulai atau melanjutkan session sehingga `$_SESSION` dapat dipakai, dan mengirim cookie session ID ke browser. Cookie dikirim lewat header HTTP, sehingga fungsi ini harus dipanggil sebelum ada output. Jika tidak, muncul error "headers already sent".

5. **Mengapa `session_regenerate_id(true)` dipanggil setelah login?**
   * *Jawaban:* Untuk mencegah *session fixation*, yaitu penyerang yang sudah mengetahui session ID sebelum login lalu memakainya setelah korban login. Dengan ID baru setelah login (dan ID lama dihapus), ID yang diketahui penyerang tidak berlaku lagi.

6. **Data apa yang layak disimpan ke session?**
   * *Jawaban:* Data identitas yang dibutuhkan dan tidak sensitif, yaitu `id`, `nama`, `email`, dan `role`. Password atau `password_hash` tidak boleh disimpan ke session.

7. **Mengapa route dashboard harus diperiksa di sisi server?**
   * *Jawaban:* Pengguna dapat membuka URL mana pun langsung lewat address bar tanpa melewati menu. Pemeriksaan di server (`Auth::requireLogin()`) memastikan permintaan tanpa session login ditolak, sedangkan pemeriksaan di sisi browser mudah dilewati.

8. **Apa perbedaan menyembunyikan menu dan membatasi akses route?**
   * *Jawaban:* Menyembunyikan menu hanya mengatur tampilan dan tidak mencegah orang membuka URL-nya secara langsung. Membatasi akses route dilakukan di server (router atau `Auth::requireLogin()` dan `requireRole()`), sehingga akses benar-benar ditolak meskipun URL diketik manual. Menu yang disembunyikan bukan pengganti pemeriksaan di router.

9. **Mengapa role tidak boleh dipilih bebas saat registrasi publik?**
   * *Jawaban:* Jika pengguna bebas memilih role, siapa pun dapat mendaftar sebagai `admin` dan mendapatkan hak akses penuh (*privilege escalation*). Karena itu role ditetapkan server (`user`), dan akun admin hanya diatur oleh pengelola lewat database.

10. **Jelaskan alur login hingga dashboard ditampilkan.**
    * *Jawaban:*
      1. Pengguna mengisi email dan password lalu mengirim form (POST) ke `auth/login`.
      2. Server mencari akun dengan `findUserByEmail()` (prepared statement).
      3. `password_verify()` memeriksa password terhadap `password_hash`.
      4. Jika cocok, `session_regenerate_id(true)` dipanggil dan data pengguna disimpan ke `$_SESSION["user"]`.
      5. Server mengalihkan pengguna ke `dashboard/index`.
      6. Router memeriksa route terlindungi dengan `Auth::requireLogin()`, lalu template dan modul dashboard ditampilkan dengan data dari session.