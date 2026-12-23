# LAPORAN PRAKTIKUM 12# LAPORAN PRAKTIKUM 13
# TESTING, DEBUGGING, EVALUASI PERFORMA DAN USABILITY

## Identitas Mahasiswa

| Keterangan | Identitas |
| --- | --- |
| Nama | Octavian Ilham Maulana |
| NIM | 312510275 |
| Mata Kuliah | Pemrograman Web |
| Praktikum | 13 |
| Materi | Testing, Debugging, Evaluasi Performa, Usability, serta Pagination & Pencarian AJAX |

## 1. Deskripsi Praktikum

Praktikum 13 berfokus pada pemeriksaan kualitas aplikasi web yang telah dikembangkan pada praktikum sebelumnya, yaitu proyek **Lab10Web (`Lab10Web`)** berbasis PHP OOP dan MySQL/MariaDB. Kegiatan meliputi pengujian fungsional (`TC-01` s.d. `TC-10`), *debugging* dan *regression testing*, audit performa halaman menggunakan Chrome DevTools (Network & Lighthouse), evaluasi *usability* melalui skenario tugas pengguna, serta materi tambahan *pagination* dan pencarian data berbasis AJAX menggunakan Fetch API.

Fitur yang diuji meliputi:
1. Autentikasi dan sesi pengguna (login, logout, dan proteksi halaman).
2. Pengelolaan data artikel (validasi form, tambah, ubah, dan hapus).
3. Integrasi REST API (`api/artikel.php`).
4. *Pagination* dan pencarian *asynchronous* (`api/artikel-list.php`).

## 2. Lingkungan Pengujian

| Komponen | Keterangan |
| --- | --- |
| Sistem Operasi | Windows |
| Web Server / PHP | Apache (XAMPP) — PHP |
| Database | MySQL/MariaDB (`latihan_oop`) |
| Browser & DevTools | Google Chrome (Konsol, Jaringan, Lighthouse) |
| URL Pengujian | `http://localhost/Lab10Web/` (*localhost*, tanpa *throttling*) |
| Akun Uji | Akun uji ber-role `owner` *(data email disensor pada screenshot)* |

## 3. Praktik A & B — Test Case dan Hasil Pengujian Fungsional

Pengujian fungsional dilakukan terhadap 10 *test case* (`TC-01` s.d. `TC-10`). Pada pengujian awal, `TC-07` dan `TC-08` sempat mengalami kegagalan (*FAIL*) sehingga diperbaiki pada tahap **Praktik C (Debugging)** dan diuji ulang (*regression testing*) hingga seluruhnya berstatus **PASS**.

| ID | Fitur | Langkah / Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti |
| --- | --- | --- | --- | --- | --- | --- |
| TC-01 | Login valid | Masukkan email & password akun uji benar pada `/auth/login`. | Pengguna masuk sesuai hak akses. | Berhasil masuk dan diarahkan ke `/dashboard/index` (role `owner`). | **PASS** | `ss/tc1.png` *(email disensor)* |
| TC-02 | Login tidak valid | Masukkan password salah pada form login. | Login ditolak tanpa membocorkan info sensitif. | Muncul pesan `"Email atau password tidak sesuai."` | **PASS** | `ss/tc2.png` |
| TC-03 | Akses tanpa sesi | Buka `/dashboard/index` di tab Incognito tanpa login. | Dialihkan ke login / akses ditolak. | Otomatis dialihkan ke `/auth/login`. | **PASS** | `ss/tc3.png` |
| TC-04 | Logout | Klik logout, lalu tekan tombol Back browser. | Sesi berakhir; halaman terlindungi tidak dapat diakses. | Kembali ke `/auth/login` dan sesi berakhir. | **PASS** | `ss/tc4.png` |
| TC-05 | Validasi form | Kirim form `/artikel/tambah` dalam keadaan kosong. | Validasi tampil; data tidak disimpan. | Muncul `"Judul dan isi artikel wajib diisi."` | **PASS** | `ss/tc5.png` |
| TC-06 | Create | Tambah 1 artikel uji valid. | Data tersimpan dan terlihat pada daftar. | Artikel uji `praktikum` tampil pada Daftar Artikel. | **PASS** | `ss/tc6.png` |
| TC-07 | Update | Ubah judul/isi artikel uji lewat `/artikel/ubah`. | Perubahan tersimpan dan tampil pada daftar. | Judul berubah menjadi `praktikum modul 13` *(setelah perbaikan `ubah.php`)*. | **PASS** | `ss/tc7.png` |
| TC-08 | Delete | Hapus artikel uji lewat tombol Hapus. | Data terhapus dari daftar. | Muncul `"Artikel berhasil dihapus."` *(setelah `hapus.php` diisi)*. | **PASS** | `ss/tc8.png` |
| TC-09 | API berhasil | Panggil `GET /Lab10Web/api/artikel.php`. | HTTP `200` dan JSON valid. | Respons JSON valid berisi `success: true` dan `data`. | **PASS** | `ss/tc9.png` *(sensor `csrf_token`)* |
| TC-10 | API gagal | Panggil `DELETE /api/artikel.php?id=99999` tanpa token CSRF. | Respons error JSON tanpa detail internal. | Ditolak HTTP `403 Forbidden` dengan JSON `{success: false, message: "Token CSRF tidak valid"}`. | **PASS** | `ss/tc10.png` *(crop panel Konsol)* |

### Screenshot Pengujian Fungsional

*(Pastikan file gambar di folder `ss/` sudah disensor untuk email pribadi pada `tc1.png` dan `csrf_token` pada `tc9.png`/`tc10.png`.)*

- **TC-01 — Login valid:**
![ss/tc1.png](ss/tc1.png)

- **TC-02 — Login tidak valid:**
![ss/tc2.png](ss/tc2.png)

- **TC-03 — Akses tanpa sesi:**
![ss/tc3.png](ss/tc3.png)

- **TC-04 — Logout:**
![ss/tc4.png](ss/tc4.png)

- **TC-05 — Validasi form:**
![ss/tc5.png](ss/tc5.png)

- **TC-06 — Create:**
![ss/tc6.png](ss/tc6.png)

- **TC-07 — Update:**
![ss/tc7.png](ss/tc7.png)

- **TC-08 — Delete:**
![ss/tc8.png](ss/tc8.png)

- **TC-09 — API berhasil:**
![ss/tc9.png](ss/tc9.png)

- **TC-10 — API gagal:**
![ss/tc10.png](ss/tc10.png)

## 4. Praktik C — Debugging dan Verifikasi (Regression Testing)

Proses *debugging* dilakukan dengan tahapan: **Reproduksi → Isolasi → Inspeksi → Hipotesis → Perbaikan minimal → Verifikasi**. Pemeriksaan tab **Konsol** pada `/artikel/index` juga memastikan tidak terdapat error JavaScript (`Tidak ada masalah`).

| Aspek | Temuan 1 (`TC-07` — Ubah Artikel) | Temuan 2 (`TC-08` — Hapus Artikel) |
| --- | --- | --- |
| Gejala | Setelah klik *Update Artikel*, muncul `"Artikel berhasil diubah."`, tetapi artikel hilang dari `/artikel/index`. | Saat klik tombol *Hapus*, artikel tidak terhapus dan halaman kosong. |
| Isolasi & Inspeksi | Pemeriksaan file `module/artikel/ubah.php` di editor kode. | Pemeriksaan file `module/artikel/hapus.php` di editor kode. |
| Penyebab | Potongan kode `hapus.php` beserta teks markdown ikut tertempel di bagian bawah `ubah.php`, sehingga request `POST` dengan `id` langsung menjalankan `deleteArticle($id)`. \vert{} File `module/artikel/hapus.php` masih kosong (0 byte). \vert{} \vert{} Perbaikan \vert{} Menghapus kode hapus & teks markdown dari bawah `ubah.php`, menghapus baris kosong sebelum `<?php`, serta menyesuaikan huruf besar/kecil `require_once` di `index.php`. \vert{} Memindahkan logika hapus artikel (`deleteArticle($id)`) ke `module/artikel/hapus.php`. |
| Regression Test | `TC-07` diuji ulang dan berhasil (`PASS` — data tetap ada dengan judul `praktikum modul 13`). | `TC-08` diuji ulang dan berhasil (`PASS` — muncul `"Artikel berhasil dihapus."`). |

## 5. Praktik D — Audit Performa Halaman

Audit performa dilakukan menggunakan **Chrome DevTools** tab **Jaringan** (filter `Semua`, `Nonaktifkan cache` aktif) dan tab **Lighthouse** kategori *Performance* pada kondisi *localhost* tanpa *throttling* (Google Translate dinonaktifkan).

| Indikator | Halaman 1 (`/auth/login`) | Halaman 2 (`/artikel/index`) | Catatan |
| --- | --- | --- | --- |
| Jumlah request | 3 permintaan | 4 permintaan | `Simpan log` aktif saat perekaman |
| Transferred size | 34,1 kB (33,5 kB resource) | 73,1 kB (71,7 kB resource) | `/artikel/index` tercatat 2× reload (≈36,5 kB/muat) |
| Resource paling besar | `favicon.ico` (31,2 kB) | `favicon.ico` (31,2 kB) | Lebih besar dari dokumen HTML |
| Request paling lambat | `login` (36 md) | `index` (57 md) | Lingkungan lokal tanpa *throttling* |
| Skor Performance Lighthouse | **100** | **100** | Aksesibilitas: 85 / 88 • Praktik Terbaik: 100 • SEO: 90 |
| Temuan utama | Dokumen ringan (2,9 kB); `favicon.ico` paling besar. | Dokumen 5,3 kB; tanpa *pagination* beban akan naik saat data bertambah. | Skor Aksesibilitas & SEO masih dapat ditingkatkan |

### Perbandingan Sebelum–Sesudah Optimasi

| Indikator (`/artikel/index`) | Sebelum Optimasi | Sesudah Optimasi | Perubahan |
| --- | --- | --- | --- |
| Optimasi yang diterapkan | Menampilkan seluruh data artikel | *Pagination* (`LIMIT 10`) / kompres `favicon.ico` | *(isi setelah uji ulang)* |
| Jumlah request / ukuran transfer | 4 permintaan / 73,1 kB (≈36,5 kB/muat) | *(isi setelah uji ulang)* | *(selisih)* |
| Skor Performance Lighthouse | 100 | *(isi setelah uji ulang)* | *(selisih)* |

## 6. Praktik E — Evaluasi Usability

Evaluasi dilakukan kepada **3 responden** berkode (`R1`, `R2`, `R3`) menggunakan 5 skenario tugas tanpa diarahkan langkah demi langkah:
- `U-01`: Masuk ke aplikasi menggunakan akun yang diberikan.
- `U-02`: Temukan menu untuk melihat daftar data.
- `U-03`: Tambahkan satu data contoh melalui form.
- `U-04`: Ubah data yang baru dibuat.
- `U-05`: Keluar dari aplikasi (*logout*).

### 6.1 Tabel Observasi Tugas

| Responden | Tugas | Berhasil? (Ya/Tidak) | Waktu (detik) | Kesalahan / Komentar |
| --- | --- | --- | --- | --- |
| R1 | U-01 s.d. U-05 | | | |
| R2 | U-01 s.d. U-05 | | | |
| R3 | U-01 s.d. U-05 | | | |

### 6.2 Kuesioner Persepsi Sederhana (Skala 1–5)

Keterangan: `1` = sangat tidak setuju hingga `5` = sangat setuju. Kuesioner ini merupakan evaluasi kelas sederhana (jumlah responden = 3), bukan pengukuran SUS standar, dan hasilnya tidak mewakili seluruh populasi pengguna.

| No | Pernyataan | R1 | R2 | R3 | Rata-rata |
| --- | --- | --- | --- | --- | --- |
| 1 | Saya dapat memahami struktur navigasi aplikasi. | | | | |
| 2 | Label menu dan tombol mudah dipahami. | | | | |
| 3 | Formulir mudah diisi dan memberikan umpan balik yang jelas. | | | | |
| 4 | Saya dapat menyelesaikan tugas tanpa banyak bantuan. | | | | |
| 5 | Tampilan aplikasi konsisten pada halaman yang saya gunakan. | | | | |
| 6 | Saya merasa nyaman menggunakan aplikasi ini. | | | | |
| | **Rata-rata Keseluruhan** | | | | |

## 7. Analisis Prioritas dan Rekomendasi

| No | Temuan | Dampak bagi Pengguna | Prioritas | Rekomendasi / Perbaikan |
| --- | --- | --- | --- | --- |
| 1 | Bug tempelan kode hapus di `module/artikel/ubah.php` & `module/artikel/hapus.php` kosong (0 byte). | Data hilang setelah diubah; fitur hapus tidak berjalan. | **Tinggi** | Pisahkan logika hapus ke `hapus.php`, bersihkan `ubah.php`, dan lakukan *regression test* *(selesai)*. |
| 2 | Kapitalisasi `require_once` di `index.php` berbeda dengan nama file asli & ada baris kosong sebelum `<?php`. | Berisiko error di server Linux dan merusak respons JSON/header. | **Sedang** | Samakan penulisan nama file dan hapus baris kosong di baris 1 *(selesai sebagian)*. |
| 3 | `favicon.ico` 31,2 kB; skor Aksesibilitas Lighthouse 85/88 dan SEO 90. | Ukuran muat lebih besar dan aksesibilitas form belum optimal. | **Sedang** | Kompres `favicon.ico`, rapikan label/kontras form, dan tambahkan `<meta name="description">`. |
| 4 | Daftar artikel belum memakai *pagination* & pencarian AJAX. | Halaman melambat ketika jumlah data bertambah banyak. | **Sedang** | Terapkan `LIMIT/OFFSET` server-side dan pencarian AJAX dengan *debounce*. |
| 5 | File `module/barang/delete.php` masih kosong (0 byte). | Fitur hapus pada modul barang belum berjalan. | **Rendah** | Implementasikan logika hapus pada `module/barang/delete.php`. |

## 8. Materi Tambahan — Pagination dan Pencarian Data Berbasis AJAX

### 8.1 File yang Ditambahkan / Disesuaikan
1. `class/database.php` — menambahkan method `countArticlesByKeyword()` dan `getArticlesPaginated()` menggunakan *prepared statement*.
2. `api/artikel-list.php` — endpoint JSON berisi `success`, `data`, dan `pagination`.
3. `module/artikel/index.php` — menyediakan elemen pencarian (`#keyword`), status (`#status`), wadah daftar (`#article-list`), dan navigasi (`#pagination`).
4. `assets/js/artikel-list.js` — permintaan data menggunakan Fetch API, `textContent` (aman XSS), *debounce* `350 ms`, dan reset ke halaman 1 saat kata kunci berubah.

### 8.2 Cara Kerja `LIMIT/OFFSET`, Fetch API, dan Debounce
- **`LIMIT` dan `OFFSET`**: Membatasi jumlah baris yang dikirim server (`LIMIT 10`). Nilai `OFFSET` dihitung `(page - 1) × perPage` sehingga halaman 1 mulai dari baris ke-0 dan halaman 2 mulai dari baris ke-10.
- **`Fetch API`**: Mengambil data JSON dari `api/artikel-list.php` secara *asynchronous* di latar belakang tanpa *reload* penuh halaman.
- **`Debounce`**: Menunda pengiriman request pencarian selama `350 ms` setelah pengguna berhenti mengetik (`clearTimeout` + `setTimeout`) agar server tidak menerima request berlebihan.

### 8.3 Tabel Pengujian Fitur (`AJ-01` s.d. `AJ-08`)

| ID | Skenario | Langkah | Hasil yang Diharapkan | Status | Bukti |
| --- | --- | --- | --- | --- | --- |
| AJ-01 | Halaman pertama | Buka halaman daftar artikel. | Maksimal 10 data tampil dan info halaman benar. | | |
| AJ-02 | Halaman berikutnya | Klik tombol **Berikutnya**. | Berpindah halaman tanpa reload penuh. | | |
| AJ-03 | Halaman sebelumnya | Klik tombol **Sebelumnya**. | Kembali ke halaman sebelumnya. | | |
| AJ-04 | Pencarian cocok | Ketik kata yang terdapat pada judul. | Hanya data yang cocok ditampilkan. | | |
| AJ-05 | Pencarian tidak cocok | Ketik kata acak yang tidak ada. | Pesan `"Data tidak ditemukan."` tampil. | | |
| AJ-06 | Pencarian di halaman akhir | Pindah ke halaman akhir lalu ubah kata kunci. | Hasil pencarian dimulai dari halaman 1. | | |
| AJ-07 | Input kosong | Hapus kata kunci. | Seluruh data tampil kembali dengan *pagination*. | | |
| AJ-08 | Request gagal | Uji endpoint saat server mati / URL salah. | Pesan `"Data gagal dimuat."` tampil dan aplikasi tidak *crash*. | | |

## 9. Pertanyaan Refleksi

1. **Perbedaan pengujian fungsional dan nonfungsional:** Pengujian fungsional memeriksa kesesuaian fitur terhadap kebutuhan (login, logout, validasi form, CRUD artikel, API). Pengujian nonfungsional memeriksa karakteristik kualitas seperti performa, keamanan dasar (sesi & CSRF), dan *usability*.
2. **Alasan *test case* memiliki hasil diharapkan dan hasil aktual:** Sebagai tolok ukur objektif untuk menentukan status `PASS` atau `FAIL` dan mempermudah pelacakan ketidaksesuaian.
3. **Cara membedakan masalah *frontend*, *backend*, *database*, dan API:** Tab **Konsol** untuk error JavaScript/DOM (*frontend*), tab **Jaringan** untuk status HTTP & JSON (*API*), serta log PHP/MySQL untuk kesalahan server (*backend*) atau query (*database*).
4. **Alasan detail error tidak ditampilkan di produksi:** Untuk mencegah kebocoran struktur folder, query SQL, versi PHP, atau kredensial kepada pengguna.
5. **Indikator performa paling relevan:** Jumlah request, ukuran transfer (*transferred size*), durasi request paling lambat, dan skor *Performance* Lighthouse.
6. **Temuan *usability* dan perbaikan:** *(Lengkapi berdasarkan catatan komentar responden `R1–R3` pada Praktik E.)*
7. **Alasan pengujian ulang diperlukan setelah perbaikan kode:** Memastikan bug benar-benar selesai dan perubahan tidak merusak fitur lain yang sebelumnya sudah berjalan.

## 10. Kesimpulan

Seluruh 10 *test case* fungsional (`TC-01` s.d. `TC-10`) pada aplikasi **Lab10Web (`lab10_php_oop`)** berhasil berstatus **PASS** setelah perbaikan bug pada `module/artikel/ubah.php` dan `module/artikel/hapus.php`. Audit performa pada *localhost* mencatat skor **Performance Lighthouse 100** pada halaman `/auth/login` dan `/artikel/index`, dengan peluang peningkatan pada kompresi `favicon.ico` (31,2 kB), skor Aksesibilitas (85/88), SEO (90), serta penerapan *pagination* dan pencarian berbasis AJAX.

**Pemrograman Web – Praktikum 13**