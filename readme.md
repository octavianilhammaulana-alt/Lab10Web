# LAPORAN PRAKTIKUM 12
# INTEGRASI API DAN WEB DINAMIS

## Identitas Mahasiswa

| Keterangan | Identitas |
|---|---|
| Nama | Octavian Ilham Maulana |
| NIM | 312510275 |
| Kelas | I251A |

---

## 1. Tujuan Praktikum

Praktikum 12 bertujuan untuk mempelajari integrasi API pada aplikasi web menggunakan REST API, JSON, HTTP Method, serta Fetch API (AJAX).

Tujuan yang ingin dicapai:

1. Memahami konsep API, REST API, endpoint, request, response, dan JSON.
2. Memahami penggunaan HTTP Method GET, POST, PUT, PATCH, dan DELETE.
3. Membuat endpoint API menggunakan PHP.
4. Menghasilkan dan membaca respons JSON.
5. Menggunakan Fetch API untuk mengambil dan mengirim data.
6. Mengintegrasikan API dengan database MySQL.
7. Menerapkan autentikasi dan perlindungan CSRF pada proses perubahan data.

## 2. Alat dan Bahan

1. Visual Studio Code.
2. XAMPP.
3. PHP.
4. MySQL.
5. Web Browser (Google Chrome).
6. Project Lab10Web hasil pengembangan praktikum sebelumnya.

## 3. Struktur Folder Project

Project praktikum 12 merupakan pengembangan dari project praktikum sebelumnya. Beberapa file baru ditambahkan untuk mengimplementasikan REST API dan Fetch API.

```text
lab10_php_oop/
│
├── api/
│   └── artikel.php
│
├── assets/
│   ├── css/
│   │   ├── api-demo.css
│   │   └── style.css
│   │
│   └── js/
│       └── artikel-api.js
│
├── class/
│   ├── Auth.php
│   ├── database.php
│   ├── Form.php
│   └── produk.php
│
├── config/
│   └── database.php
│
├── module/
│   ├── artikel/
│   │   ├── api-demo.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   │
│   ├── auth/
│   └── dashboard/
│
├── template/
│
├── config.php
├── index.php
└── README.md
```

**Keterangan:**

- `api/artikel.php`: Menangani request API untuk data artikel.
- `assets/js/artikel-api.js`: Menjalankan Fetch API menggunakan JavaScript.
- `assets/css/api-demo.css`: Mengatur tampilan halaman demo API.
- `module/artikel/api-demo.php`: Menampilkan halaman integrasi API.
- `class/database.php`: Mengelola koneksi dan operasi database artikel.
- `index.php`: Mengatur routing halaman aplikasi.

## 4. Langkah-Langkah Praktikum

### Langkah 1. Membuat Endpoint REST API

Pada langkah pertama, dibuat file `api/artikel.php` sebagai endpoint yang digunakan untuk menghubungkan frontend dengan database.

Endpoint ini menggunakan PHP dan menghasilkan respons dalam format JSON.

**File: `api/artikel.php`**

```php
<?php
session_start();

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

// Membuat token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(
        random_bytes(32)
    );
}

try {

    $db = new database();
    $method = $_SERVER['REQUEST_METHOD'];

    // METHOD GET
    if ($method === 'GET') {

        $data = $db->getAllArticles();

        echo json_encode([
            'success' => true,
            'data' => $data,
            'csrf_token' => $_SESSION['csrf_token']
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

}
catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
```

**Penjelasan:**

1. `session_start()` digunakan untuk mengaktifkan session.
2. `Database.php` digunakan untuk mengakses database.
3. `header()` menentukan format respons JSON.
4. `GET` digunakan untuk mengambil seluruh data artikel.
5. `json_encode()` mengubah data PHP menjadi JSON.


---

### Langkah 2. Membuat Fungsi GET untuk Mengambil Data Artikel

Pada langkah ini, endpoint menggunakan method GET untuk mengambil data artikel dari database MySQL.

**Kode pada `class/database.php`:**

```php
public function getAllArticles()
{
    $result = $this->conn->query(
        "SELECT * FROM artikel ORDER BY id DESC"
    );

    return $result->fetch_all(MYSQLI_ASSOC);
}
```

**Penjelasan:**

1. Fungsi `getAllArticles()` mengambil seluruh data dari tabel artikel.
2. Data diurutkan berdasarkan ID secara menurun.
3. `fetch_all(MYSQLI_ASSOC)` mengembalikan hasil query dalam bentuk array asosiatif.
4. Data tersebut kemudian dikirimkan oleh endpoint dalam format JSON.

**Pengujian Endpoint:**

Buka alamat berikut melalui browser:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Jika berhasil, browser akan menampilkan data artikel dalam format JSON.

**Screenshot:**

![Hasil GET JSON](ss/ss1.png)

---

### Langkah 3. Membuat JavaScript Fetch API

Selanjutnya dibuat file `assets/js/artikel-api.js` untuk mengambil data dari endpoint API dan menampilkannya pada halaman web.

**Kode:**

```javascript
let csrfToken = '';

const API_URL = '/lab10_php_oop/api/artikel.php';

async function loadArtikel() {

    const container = document.getElementById(
        'daftar-artikel'
    );

    container.textContent = 'Memuat data...';

    try {

        const response = await fetch(API_URL);

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Gagal mengambil data'
            );
        }

        csrfToken = result.csrf_token;

        container.replaceChildren();

        result.data.forEach((artikel) => {

            const item = document.createElement('article');

            const judul = document.createElement('h3');
            const isi = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;

            item.append(judul, isi);

            container.appendChild(item);

        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {

        container.textContent =
            'Gagal memuat data: ' + error.message;

        console.error(error);

    }
}

document.addEventListener(
    'DOMContentLoaded',
    loadArtikel
);
```

**Penjelasan:**

1. `fetch()` digunakan untuk mengambil data dari endpoint.
2. `response.json()` digunakan untuk membaca respons JSON.
3. `response.ok` memeriksa keberhasilan respons HTTP.
4. `forEach()` digunakan untuk menampilkan setiap artikel.
5. `createElement()` membuat elemen HTML secara dinamis.
6. `textContent` menampilkan isi artikel sebagai teks.
7. `DOMContentLoaded` menjalankan fungsi ketika halaman selesai dimuat.

---

### Langkah 4. Membuat Halaman Demo API

Pada langkah ini dibuat halaman `module/artikel/api-demo.php` sebagai tampilan frontend untuk melakukan pengelolaan artikel melalui API.

**Kode:**

```html
<link rel="stylesheet"
href="/lab10_php_oop/assets/css/api-demo.css">

<div class="api-container">

    <div class="api-heading">
        <h2>Integrasi API Artikel</h2>
        <p>Kelola artikel menggunakan REST API dan Fetch</p>
    </div>

    <div class="api-card">

        <h3>Tambah Artikel</h3>

        <form id="form-artikel">

            <div class="api-form-group">
                <label for="judul">Judul Artikel</label>

                <input
                    type="text"
                    id="judul"
                    placeholder="Masukkan judul artikel..."
                    required
                >
            </div>

            <div class="api-form-group">
                <label for="isi">Isi Artikel</label>

                <textarea
                    id="isi"
                    rows="5"
                    placeholder="Tuliskan isi artikel..."
                    required
                ></textarea>
            </div>

            <button type="submit" class="api-button">
                + Simpan Artikel
            </button>

            <p id="pesan-api" aria-live="polite"></p>

        </form>

    </div>

    <div class="api-card">

        <h3>Daftar Artikel</h3>

        <div id="daftar-artikel" aria-live="polite">
            Memuat data...
        </div>

    </div>

</div>

<script
src="/lab10_php_oop/assets/js/artikel-api.js"
defer>
</script>
```

**Penjelasan:**

1. Form digunakan untuk memasukkan judul dan isi artikel.
2. Tombol Simpan Artikel digunakan untuk mengirimkan data.
3. `pesan-api` digunakan untuk menampilkan informasi proses API.
4. `daftar-artikel` digunakan untuk menampilkan data artikel.
5. File JavaScript dipanggil menggunakan tag `script`.

**Screenshot:**

![Hasil Halaman Integrasi API Artikel](ss/ss2.png)

---

### Langkah 5. Mengirim Data Menggunakan POST

Method POST digunakan untuk menambahkan artikel baru ke dalam database melalui Fetch API.

**Kode pada `api/artikel.php`:**

```php
if ($method === 'POST') {

    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (!is_array($input)) {
        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Format JSON tidak valid'
        ]);

        exit;
    }

    $judul = trim($input['judul'] ?? '');
    $isi = trim($input['isi'] ?? '');

    if ($judul === '' || $isi === '') {

        http_response_code(400);

        echo json_encode([
            'success' => false,
            'message' => 'Judul dan isi wajib diisi'
        ]);

        exit;
    }

    if ($db->insertArticle($judul, $isi)) {

        http_response_code(201);

        echo json_encode([
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan'
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Gagal menyimpan artikel'
        ]);
    }

    exit;
}
```

**Kode Fetch POST pada `artikel-api.js`:**

```javascript
const response = await fetch(API_URL, {

    method: 'POST',

    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': csrfToken
    },

    body: JSON.stringify(payload)

});

const result = await response.json();

if (!response.ok) {
    throw new Error(result.message);
}
```

**Penjelasan:**

1. POST digunakan untuk menambahkan artikel.
2. `json_decode()` membaca data JSON yang dikirim browser.
3. `trim()` menghilangkan spasi di awal dan akhir input.
4. Validasi memastikan judul dan isi tidak kosong.
5. `JSON.stringify()` mengubah objek JavaScript menjadi JSON.
6. Token CSRF dikirim melalui header request.
7. Status HTTP 201 menunjukkan data berhasil dibuat.

---

### Langkah 6. Mengubah Data Menggunakan PUT

Method PUT digunakan untuk memperbarui seluruh data artikel berdasarkan ID.

**Kode pada `artikel-api.js`:**

```javascript
async function editArtikel(id) {

    const judul = prompt(
        'Masukkan judul artikel baru:'
    );

    if (judul === null) return;

    const isi = prompt(
        'Masukkan isi artikel baru:'
    );

    if (isi === null) return;

    if (!judul.trim() || !isi.trim()) {
        alert('Judul dan isi tidak boleh kosong!');
        return;
    }

    try {

        const response = await fetch(
            API_URL + '?id=' + id,
            {
                method: 'PUT',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },

                body: JSON.stringify({
                    judul: judul.trim(),
                    isi: isi.trim()
                })
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert(
            'Gagal mengubah artikel: ' + error.message
        );

    }
}
```

**Penjelasan:**

1. PUT digunakan untuk memperbarui seluruh data artikel.
2. ID artikel dikirim melalui query string.
3. Pengguna memasukkan judul dan isi artikel yang baru.
4. Data dikirim menggunakan JSON.
5. Setelah berhasil, daftar artikel dimuat kembali.

**Screenshot:**

![Hasil Proses Edit Artikel Menggunakan PUT](ss/ss3.png)

---

### Langkah 7. Mengubah Sebagian Data Menggunakan PATCH

Method PATCH digunakan untuk memperbarui sebagian informasi artikel tanpa mengganti seluruh data.

**Kode:**

```javascript
async function patchArtikel(id) {

    const judul = prompt(
        'Masukkan judul artikel baru:'
    );

    if (judul === null) return;

    if (!judul.trim()) {
        alert('Judul tidak boleh kosong!');
        return;
    }

    try {

        const response = await fetch(
            API_URL + '?id=' + id,
            {
                method: 'PATCH',

                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },

                body: JSON.stringify({
                    judul: judul.trim()
                })
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert(
            'Gagal mengubah artikel: ' + error.message
        );

    }
}
```

**Penjelasan:**

1. PATCH digunakan untuk memperbarui sebagian data.
2. Pada implementasi ini, pengguna hanya mengubah judul artikel.
3. Data dikirim dalam bentuk JSON.
4. Isi artikel yang lama tetap dipertahankan.
5. Daftar artikel diperbarui setelah proses berhasil.

**Screenshot:**

![Hasil Proses Edit Artikel Menggunakan PUT](ss/ss4.png)

---

### Langkah 8. Menghapus Data Menggunakan DELETE

Method DELETE digunakan untuk menghapus artikel berdasarkan ID.

**Kode:**

```javascript
async function hapusArtikel(id) {

    const konfirmasi = confirm(
        'Apakah kamu yakin ingin menghapus artikel ini?'
    );

    if (!konfirmasi) return;

    try {

        const response = await fetch(
            API_URL + '?id=' + id,
            {
                method: 'DELETE',

                headers: {
                    'X-CSRF-Token': csrfToken
                }
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert(
            'Gagal menghapus artikel: ' + error.message
        );

    }
}
```

**Penjelasan:**

1. DELETE digunakan untuk menghapus data artikel.
2. ID artikel dikirim melalui query string.
3. Konfirmasi digunakan sebelum proses penghapusan.
4. Token CSRF dikirim melalui header.
5. Jika berhasil, daftar artikel dimuat kembali.

**Screenshot:**

![Hasil Proses Hapus Artikel Menggunakan DELETE](ss/ss5.png)

---

### Langkah 9. Menerapkan Keamanan API

Pada praktikum ini diterapkan beberapa mekanisme keamanan untuk melindungi data dan endpoint API.

**1. Autentikasi**

```php
if (!isset($_SESSION['user'])) {

    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Silakan login terlebih dahulu'
    ]);

    exit;
}
```

Kode tersebut memastikan bahwa pengguna harus login sebelum melakukan perubahan data melalui API.

**2. Validasi CSRF**

```php
$csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

if (!hash_equals($_SESSION['csrf_token'], $csrf)) {

    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'Token CSRF tidak valid'
    ]);

    exit;
}
```

Kode tersebut memeriksa token CSRF yang dikirim melalui request untuk melindungi operasi perubahan data.

**3. Prepared Statement**

Operasi database pada class Database menggunakan prepared statement untuk proses penambahan, perubahan, dan penghapusan artikel.

---

## 5. Pengujian Praktikum

Pengujian dilakukan untuk memastikan setiap HTTP Method dapat berjalan sesuai fungsinya.

| No. | Pengujian | Hasil yang Diharapkan |
|---|---|---|
| 1 | GET artikel | Data artikel ditampilkan dalam JSON |
| 2 | POST artikel | Artikel berhasil ditambahkan |
| 3 | PUT artikel | Seluruh data artikel diperbarui |
| 4 | PATCH artikel | Sebagian data artikel diperbarui |
| 5 | DELETE artikel | Artikel berhasil dihapus |
| 6 | Input kosong | Sistem menolak data |
| 7 | Pengguna belum login | Request ditolak dengan status 401 |
| 8 | Token CSRF tidak valid | Request ditolak dengan status 403 |
| 9 | ID tidak valid | Sistem memberikan pesan kesalahan |

### Pengujian melalui Browser

Endpoint API yang digunakan:

```text
http://localhost/lab10_php_oop/api/artikel.php
```

Halaman demo API:

```text
http://localhost/lab10_php_oop/index.php/artikel/api-demo
```

### Pengujian melalui Developer Tools

Pengujian juga dapat dilakukan menggunakan fitur Network pada Google Chrome.

Langkah-langkah:

1. Buka halaman demo API.
2. Tekan tombol F12.
3. Pilih tab Network.
4. Tambahkan atau ubah artikel.
5. Perhatikan request yang dikirim.
6. Periksa method, status HTTP, payload, dan response.

**Screenshot:**

![Hasil Pengujian pada Network Tab](ss/ss6.png)

---

## 6. Hasil Praktikum

Berdasarkan praktikum yang telah dikerjakan, project berhasil dikembangkan dengan menambahkan fitur integrasi REST API dan Fetch API.

Beberapa hasil yang diperoleh:

1. Endpoint API berhasil dibuat menggunakan PHP.
2. Data artikel dapat diambil menggunakan method GET.
3. Data artikel dapat ditambahkan menggunakan method POST.
4. Data artikel dapat diperbarui menggunakan method PUT dan PATCH.
5. Data artikel dapat dihapus menggunakan method DELETE.
6. Fetch API dapat mengirim dan menerima data tanpa memuat ulang seluruh halaman.
7. Respons API menggunakan format JSON.
8. Sistem menerapkan autentikasi dan validasi token CSRF untuk operasi perubahan data.

## 7. Kesimpulan

Berdasarkan Praktikum 12 yang telah dilaksanakan, dapat disimpulkan bahwa REST API dan Fetch API dapat digunakan untuk mengintegrasikan frontend dengan backend sehingga pertukaran data dapat dilakukan secara dinamis tanpa harus memuat ulang seluruh halaman. Penggunaan HTTP Method GET, POST, PUT, PATCH, dan DELETE memungkinkan pengelolaan data artikel dilakukan secara lebih terstruktur.

Selain itu, penggunaan JSON mempermudah proses pertukaran data antara JavaScript dan PHP. Penerapan autentikasi, validasi input, prepared statement, serta perlindungan CSRF juga menjadi bagian penting dalam menjaga keamanan aplikasi web.

Dengan praktikum ini, mahasiswa dapat memahami bagaimana membangun aplikasi web dinamis yang mengintegrasikan PHP, MySQL, REST API, dan JavaScript Fetch API.

---

## 8. Pertanyaan Pemahaman
1. Apa perbedaan API dan REST API?
• API (Application Programming Interface): Konsep umum berupa sekumpulan aturan, protokol, atau antarmuka yang memungkinkan dua aplikasi perangkat lunak berbeda untuk saling berkomunikasi dan bertukar data.
• REST API (Representational State Transfer API): Salah satu jenis implementasi API berbasis web yang mengikuti gaya arsitektur REST. REST API menggunakan protokol HTTP standar (seperti GET, POST, PUT, DELETE), bersifat stateless (server tidak menyimpan status sesi klien di antara permintaan), dan umumnya bertukar data menggunakan format JSON atau XML.
2. Apa fungsi endpoint?
Endpoint adalah alamat URL spesifik (misalnya https://contoh.com) yang menjadi titik temu atau tujuan akhir bagi klien untuk mengakses sumber daya (resource) maupun menjalankan operasi tertentu di server.
3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.
• GET: Mengambil atau membaca data dari server tanpa mengubah isi data tersebut.
• POST: Mengirim data baru ke server untuk membuat resource baru.
• PUT: Memperbarui seluruh bagian dari data yang sudah ada di server (mengganti data lama secara keseluruhan).
• PATCH: Memperbarui sebagian kecil atau kolom tertentu saja dari data yang sudah ada di server.
• DELETE: Menghapus data atau resource tertentu dari server.
4. Mengapa API sering menggunakan JSON?
• Ringan dan Cepat: Ukuran teks JSON lebih ringkas dibandingkan XML sehingga mempercepat proses pengiriman data melalui jaringan.
• Mudah Dibaca: Strukturnya berupa pasangan key-value yang rapi sehingga mudah dipahami oleh manusia maupun mesin.
• Dukungan Luas: Didukung secara bawaan (native) oleh JavaScript dan memiliki pustaka pengurai (parser) yang mudah digunakan hampir di semua bahasa pemrograman modern.
5. Apa perbedaan request body JSON dengan form-urlencoded?
• JSON (application/json): Data dikirim sebagai teks berstruktur objek JavaScript (contoh: {"nama": "Budi", "hobi": ["coding", "baca"]}). Format ini sangat baik untuk mengirim data kompleks, bersarang (nested), maupun tipe data beragam (angka, boolean, array).
• form-urlencoded (application/x-www-form-urlencoded): Data dikirim dalam satu baris string panjang dengan format pasangan kunci-nilai yang dipisahkan tanda & serta karakter khusus yang dikodekan (contoh: nama=Budi&usia=20). Format ini merupakan standar bawaan formulir HTML sederhana dan kurang cocok untuk struktur data bertingkat.
6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?
Pada JavaScript, fungsi fetch() tidak otomatis melempar error (reject) ketika server mengembalikan status error HTTP seperti 404 Not Found atau 500 Internal Server Error (Fetch hanya gagal jika koneksi jaringan terputus). Memeriksa response.ok (yang bernilai true jika status kode berada di rentang 200–299) memastikan aplikasi hanya memproses data ketika permintaan benar-benar berhasil dan mencegah aplikasi crash saat mencoba mengurai halaman error sebagai JSON.
7. Apa fungsi JSON.stringify() dan response.json()?
• JSON.stringify(): Mengubah objek atau nilai dalam JavaScript menjadi string berformat JSON. Biasanya digunakan untuk menyiapkan data sebelum dikirim di dalam body permintaan HTTP (seperti pada metode POST atau PUT).
• response.json(): Membaca aliran respons dari fetch() dan menguraikan (parse) teks JSON dari server kembali menjadi objek JavaScript agar dapat diolah di dalam kode.
8. Mengapa POST harus divalidasi di server?
Validasi di sisi klien (browser) sangat mudah dilewati atau dimanipulasi oleh pengguna melalui Developer Tools, ekstensi browser, atau pengiriman permintaan langsung menggunakan aplikasi seperti Postman dan cURL. Validasi di sisi server menjadi benteng keamanan utama untuk mencegah masuknya data korup, tidak sesuai format, maupun serangan keamanan seperti SQL Injection dan Cross-Site Scripting (XSS).
9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?
Browser secara otomatis menyertakan session cookie yang tersimpan setiap kali ada permintaan yang mengarah ke domain terkait. Dalam serangan CSRF (Cross-Site Request Forgery), situs berbahaya dapat diam-diam memicu browser korban untuk mengirim permintaan palsu (misalnya transfer dana atau ganti kata sandi) ke server API menggunakan sesi korban yang sedang aktif. Oleh karena itu, diperlukan perlindungan tambahan seperti token CSRF atau pengaturan atribut cookie SameSite.
10. Apa perbedaan status 401, 403, 404, dan 500?
• 401 (Unauthorized): Klien belum terautentikasi (belum login atau token/kredensial tidak valid) sehingga akses ditolak.
• 403 (Forbidden): Klien sudah terautentikasi (server tahu siapa penggunanya), tetapi akun tersebut tidak memiliki hak akses atau izin untuk membuka halaman/data yang diminta.
• 404 (Not Found): Sumber daya (resource) atau alamat endpoint yang diminta tidak ditemukan di server.
• 500 (Internal Server Error): Terjadi kesalahan tak terduga di sisi server (misalnya bug pada kode backend atau kegagalan koneksi database) saat memproses permintaan klien.
