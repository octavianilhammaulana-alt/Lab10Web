# Praktikum 10: PHP OOP dan Framework Modular - Lab10Web

Nama : Octavian Ilham maulana
NIM : 312510275  
Kelas : I251A  

## Latihan 1: Class dan Object

Dibuat class `Mahasiswa` dengan property `nim`, `nama`, dan `programStudi` (semuanya `private`). Constructor mengisi ketiga property, method `tampilkanData()` menampilkan data, dan `ubahProgramStudi()` mengubah program studi. Dibuat tiga object (Andi, Budi, Citra), lalu program studi object pertama diubah. Hasilnya hanya data Andi yang berubah, sedangkan Budi dan Citra tetap. Ini membuktikan bahwa setiap object bersifat independen.

<img src="screenshot/code1.png">  
<img src="screenshot/hasil1.png">  

## Latihan 2: Pengembangan Form

Class `Form` dikembangkan dari modul. Method `addField($name, $label, $type, $options, $required, $value)` kini mendukung tipe `text`, `textarea`, `select`, `radio`, `checkbox`, `password`, `date`, dan `file`. Pengembangan yang dilakukan:
- field **tanggal lahir** dengan input `type="date"`;
- atribut **required** pada definisi field;
- **nilai default** (misalnya select agama default Islam) dan nilai isian yang dipertahankan lewat parameter `$value`;
- semua output di-*escape* dengan `htmlspecialchars()` lewat method private `e()`;
- halaman penerima `hasil.php` yang menampilkan kembali data POST, termasuk checkbox yang mengirim banyak nilai (digabung dengan `implode()`).

Pengujian memakai data Raihan, tanggal lahir 10 November 2026, laki-laki, agama Islam, hobi Membaca dan Coding, serta alamat Perumahan Sukaraya. Semua nilai, termasuk dua hobi sekaligus, tampil di halaman hasil.

<img src="screenshot/code2.png">  
<img src="screenshot/code2lanjutan.png">  
<img src="screenshot/code2lanjutan1.png">  
<img src="screenshot/code2lanjutan2.png">  
<img src="screenshot/code2lanjutan3.png">
<img src="screenshot/code2lanjutan4.png">  
<img src="screenshot/hasil2.png">  
<img src="screenshot/hasil2lanjutan.png">  

## Latihan 3: Class Database

Dibuat database `latihan_oop` dengan tabel `users` (`id`, `nama`, `email` unik). Konfigurasi koneksi disimpan di `config.php`, sedangkan class `Database` (MySQLi) berisi method:

| Method | Fungsi |
|--------|--------|
| `__construct()` | Membuka koneksi memakai `config.php`, melempar `RuntimeException` jika gagal |
| `getAllUsers()` | Membaca seluruh data user |
| `insertUser($nama, $email)` | Menambah user dengan *prepared statement* |
| `deleteUser($id)` | Menghapus user dengan *prepared statement* |
| `close()` | Menutup koneksi |

Halaman `index.php` memuat class, memvalidasi input (nama wajib, email valid), lalu menampilkan pesan berhasil atau gagal beserta tabel user. Pengujian: user Raihan ditambahkan ("Data berhasil disimpan"), lalu dihapus lewat tombol Hapus ("Data berhasil dihapus"), sedangkan user Dika tetap ada.

**Mengapa input tidak boleh langsung digabungkan ke string SQL?** Karena nilai input bisa berisi potongan perintah SQL yang mengubah maksud query (*SQL injection*). Pada *prepared statement*, perintah SQL dan nilainya dikirim terpisah (`?` dan `bind_param`), sehingga nilai selalu diproses sebagai data.

<img src="screenshot/code3.png">  
<img src="screenshot/code3lanjutan.png">  
<img src="screenshot/code3lanjutan1.png">  
<img src="screenshot/code3lanjutan2.png">  
<img src="screenshot/code3lanjutan3.png">  
<img src="screenshot/hasil3.png">  
<img src="screenshot/hasil3lanjutan.png">  
<img src="screenshot/hasil3lanjutan1.png">  
<img src="screenshot/hasil3lanjutan2.png">  

## Tugas Integrasi Utama

Aplikasi CRUD data barang dari praktikum sebelumnya diintegrasikan dengan class library dan struktur modular.

```
Tugas_Integrasi/
├── .htaccess              # URL rewrite ke index.php
├── config.php             # konfigurasi koneksi database
├── index.php              # front controller + router (whitelist)
├── class/
│   ├── Database.php       # akses database (prepared statement)
│   └── Form.php           # pembuat form dinamis
├── module/
│   ├── dashboard.php
│   └── user/              # index, tambah, ubah, hapus
├── template/              # header, sidebar, footer
├── helpers/functions.php
├── assets/css/style.css
└── gambar/                # hasil upload gambar
```

Tahapan yang dikerjakan:
1. Project CRUD sebelumnya disalin, lalu dibuat direktori `class`, `module`, dan `template`.
2. `Form.php` dan `Database.php` ditempatkan di `class/`. Class `Database` memiliki method `getAllBarang()`, `getBarang()`, `insertBarang()`, `updateBarang()`, dan `deleteBarang()`, semuanya dengan *prepared statement*.
3. Konfigurasi koneksi dipindah ke `config.php`.
4. Form tambah dan ubah barang dibangun memakai class `Form`, termasuk upload gambar dan nilai isian yang tetap tampil saat validasi gagal.
5. Halaman CRUD dikelompokkan di `module/user/`, sedangkan header, sidebar, dan footer dipakai bersama lewat `template/`.
6. `index.php` menjadi front controller yang membaca `PATH_INFO`, memeriksa rute pada whitelist, lalu memuat template dan modul. Rute yang tidak terdaftar menghasilkan status 404.
7. `.htaccess` menambahkan aturan rewrite agar URL tidak perlu menuliskan `index.php`.
8. Penghapusan dilakukan lewat form POST dengan konfirmasi.

Daftar rute (dengan awalan `/lab10_php_oop/tugas_integrasi/`):

| Rute | File | Fungsi |
|------|------|--------|
| `dashboard` | `module/dashboard.php` | Halaman awal |
| `user/list` | `module/user/index.php` | Menampilkan data barang |
| `user/add` | `module/user/tambah.php` | Menambah barang |
| `user/edit?id=` | `module/user/ubah.php` | Mengubah barang |
| `user/delete` | `module/user/hapus.php` | Menghapus barang (POST) |
| selain di atas | pesan 404 | Modul atau halaman tidak ditemukan |

Hasil pengujian CRUD:

| Operasi | Hasil |
|---------|-------|
| Dashboard | Halaman awal tampil dengan template bersama |
| Read | Daftar barang tampil di tabel |
| Create | Barang **Kulkas Sharp** ditambahkan dan muncul di daftar |
| Update | Barang **TV Sharp** diubah namanya menjadi **TV CooCaa** |
| Delete | Muncul konfirmasi "Yakin ingin menghapus data ini?", lalu **PC Asus** hilang dari daftar |

<img src="screenshot/code4.png">  
<img src="screenshot/code4lanjutan.png">  
<img src="screenshot/code4lanjutan1.png">  
<img src="screenshot/code4lanjutan2.png">  
<img src="screenshot/code4lanjutan3.png">  
<img src="screenshot/code4lanjutan4.png">  
<img src="screenshot/code4lanjutan5.png">  
<img src="screenshot/code4lanjutan6.png">  
<img src="screenshot/code4lanjutan7.png">  
<img src="screenshot/code4lanjutan8.png">  
<img src="screenshot/code4lanjutan9.png">  
<img src="screenshot/code4lanjutan10.png">  
<img src="screenshot/code4lanjutan11.png">  
<img src="screenshot/code4lanjutan12.png">  
<img src="screenshot/code4lanjutan13.png">  
<img src="screenshot/code4lanjutan14.png">  
<img src="screenshot/hasil4.png">  
<img src="screenshot/hasil4lanjutan.png">  
<img src="screenshot/hasil4lanjutan1.png">  
<img src="screenshot/hasil4lanjutan2.png">  
<img src="screenshot/hasil4lanjutan3.png">  
<img src="screenshot/hasil4lanjutan4.png">  

## Latihan Pengayaan

### A. Pengembangan Class (Class Produk)
Dibuat class `Produk` dengan property `kode`, `nama`, `harga`, dan `stok` yang semuanya `private`, sehingga perubahan hanya bisa dilakukan lewat method `ubahHarga()` dan `tambahStok()`. Pengujian: produk BRG001 (Keyboard, Rp 150.000, stok 10) diubah menjadi harga Rp 175.000 dan stok 15 setelah ditambah 5.

<img src="screenshot/code5.png">  
<img src="screenshot/hasil5.png">  

### B. Form Dinamis (Form Artikel)
Form artikel dibuat dengan class `Form` berisi judul, kategori, status (Draft atau Terbit), tag, dan isi. Validasi server-side memastikan judul, kategori, dan isi wajib diisi. Jika kosong, muncul pesan kesalahan, dan data yang sudah diketik tetap tampil karena nilainya diteruskan kembali ke form. Jika valid, muncul pesan "Data artikel valid dan siap diproses."

<img src="screenshot/code6.png">  
<img src="screenshot/code6lanjutan.png">  
<img src="screenshot/code6lanjutan1.png">  
<img src="screenshot/code6lanjutan2.png">  
<img src="screenshot/code6lanjutan3.png">  
<img src="screenshot/hasil6.png"> 
<img src="screenshot/hasil6lanjutan.png"> 

### C. Database (Class DatabaseArtikel)
Dibuat class `DatabaseArtikel` dengan method `getAllArtikel()`, `insertArtikel()`, `updateArtikel()`, dan `deleteArtikel()`. Operasi yang menerima input memakai *prepared statement*. Pada pengujian, artikel "Pemrograman Web" disimpan ("Artikel berhasil disimpan") dan muncul di daftar artikel.

<img src="screenshot/code7.png">  
<img src="screenshot/code7lanjutan.png">  
<img src="screenshot/code7lanjutan1.png">  
<img src="screenshot/hasil7.png">  
<img src="screenshot/hasil7lanjutan.png">  

### D. Routing dan Template (Modul Kategori)
Dibuat modul `kategori` dengan halaman `index`, `tambah`, dan `ubah` yang diakses lewat `PATH_INFO` dan `.htaccess`. Rute didaftarkan pada whitelist (`kategori/index`, `kategori/tambah`, `kategori/ubah`), dan rute yang tidak terdaftar menghasilkan 404. Menu Daftar Kategori dan Tambah Kategori ditampilkan sebagai navigasi di bagian atas halaman.

<img src="screenshot/code8.png">  
<img src="screenshot/code8lanjutan.png">  
<img src="screenshot/code8lanjutan1.png">  
<img src="screenshot/code8lanjutan2.png">  
<img src="screenshot/hasil8.png">  
<img src="screenshot/">  

## Pertanyaan Pemahaman

1. **Jelaskan perbedaan class dan object dengan contoh.**
   * *Jawaban:* Class adalah cetak biru yang mendefinisikan property dan method, sedangkan object adalah instance yang dibuat dari class itu. Contohnya `class Mahasiswa` adalah class, sedangkan `$mahasiswaA = new Mahasiswa("2024001", "Andi", "Informatika")` adalah object. Dari satu class bisa dibuat banyak object dengan data berbeda.

2. **Apa fungsi constructor dan kapan `__construct()` dijalankan?**
   * *Jawaban:* Constructor dipakai untuk memberi nilai awal pada property saat object dibuat. Method `__construct()` dijalankan otomatis pada saat object dibuat dengan operator `new`.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**
   * *Jawaban:* `public` bisa diakses dari dalam maupun luar class. `private` hanya bisa diakses dari class yang mendeklarasikannya. `protected` bisa diakses dari class itu sendiri dan class turunannya. Contohnya property `$conn` pada class `Database` dibuat `protected`, sedangkan property di class `Mahasiswa` dibuat `private`.

4. **Apa fungsi `$this` di dalam method class?**
   * *Jawaban:* `$this` adalah referensi ke object yang sedang menjalankan method. Misalnya `$this->nama` berarti property `nama` milik object itu sendiri, bukan milik object lain dari class yang sama.

5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**
   * *Jawaban:* File class hanya berisi deklarasi class dan method, bukan perintah yang mencetak tampilan. Class baru bekerja setelah file dimuat dengan `require_once`, object dibuat dengan `new`, dan method-nya dipanggil oleh halaman aplikasi.

6. **Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**
   * *Jawaban:* File `Form.php` dimuat dengan `require_once`. Object dibuat dengan `new Form($action, $teksTombol)`. Field ditambahkan satu per satu dengan `addField()`. Terakhir `displayForm()` dipanggil untuk mencetak elemen form HTML.
     ```php
     require_once __DIR__ . '/class/Form.php';
     $form = new Form("hasil.php", "Kirim Data");
     $form->addField("nama", "Nama Lengkap", "text", [], true);
     $form->displayForm();
     ```

7. **Apa tanggung jawab class Database?**
   * *Jawaban:* Class `Database` mengelola koneksi ke database dan operasi data (membaca, menambah, mengubah, dan menghapus). Pada project ini, operasi tabel `data_barang` dilakukan lewat method seperti `getAllBarang()`, `insertBarang()`, `updateBarang()`, dan `deleteBarang()`.

8. **Mengapa konfigurasi koneksi dipisahkan dari class Database?**
   * *Jawaban:* Agar host, username, password, dan nama database berada di satu file (`config.php`). Konfigurasi jadi mudah disesuaikan tanpa mengubah logika class, dan kredensial lebih mudah dijaga agar tidak ikut terunggah ke repository publik.

9. **Apa perbedaan module dan template?**
   * *Jawaban:* Module berisi halaman atau fitur aplikasi, misalnya daftar, tambah, dan ubah barang. Template berisi komponen tampilan yang dipakai bersama oleh banyak halaman, yaitu header, sidebar, dan footer.

10. **Apa fungsi `index.php` sebagai front controller?**
    * *Jawaban:* `index.php` menjadi gerbang utama aplikasi. Semua request masuk lewat file ini, lalu ia membaca path, mencocokkannya dengan rute di whitelist, memuat template, menjalankan file modul yang sesuai, dan menampilkan 404 jika rute tidak terdaftar.

11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?**
    * *Jawaban:* Dengan `mod_rewrite`. Dua `RewriteCond` memeriksa bahwa URL bukan file (`!-f`) dan bukan direktori (`!-d`) yang sudah ada. Jika syarat terpenuhi, `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan URL ke `index.php` sehingga router dapat membaca path-nya lewat `PATH_INFO`. Misalnya `/user/list` menjadi `index.php/user/list`.

12. **Mengapa router perlu whitelist route?**
    * *Jawaban:* Whitelist membatasi halaman yang boleh dipanggil. Router hanya memuat file yang sudah didaftarkan, sehingga input URL tidak pernah dipakai langsung untuk membentuk path file. Hal ini mencegah pemanggilan file yang tidak direncanakan.

13. **Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**
    * *Jawaban:* SQL injection terjadi jika input pengguna disisipkan langsung ke string SQL sehingga bisa mengubah maksud perintah, misalnya membaca atau menghapus data yang tidak seharusnya. Prepared statement memisahkan perintah SQL dari nilainya lewat parameter (`?` dan `bind_param`), sehingga nilai input selalu diproses sebagai data, bukan bagian dari perintah SQL.

14. **Jelaskan alur request browser hingga konten modul ditampilkan.**
    * *Jawaban:*
      1. Browser mengirim request, misalnya `/user/list`.
      2. Apache menerapkan aturan `.htaccess` dan meneruskannya ke `index.php`.
      3. `index.php` membaca path, lalu memilih rute dari whitelist.
      4. Template `header.php` (beserta `sidebar.php`) dimuat.
      5. File modul dijalankan, dan jika perlu memakai class `Form` atau `Database`.
      6. Template `footer.php` melengkapi halaman.
      7. HTML hasilnya dikirim kembali ke browser.