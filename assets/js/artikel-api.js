// Token CSRF dari server
let csrfToken = '';
let artikelList = [];

const apiContainer = document.querySelector('.api-container');
const API_URL = apiContainer ? apiContainer.dataset.apiUrl : '';


// ===================================
// 1. MENAMPILKAN ARTIKEL (GET)
// ===================================

async function loadArtikel() {

    const container = document.getElementById('daftar-artikel');

    container.textContent = 'Memuat data...';

    try {

        const response = await fetch(API_URL);

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Gagal mengambil data');
        }

        // Menyimpan token CSRF
        csrfToken = result.csrf_token;
        artikelList = result.data;

        container.replaceChildren();

        result.data.forEach((artikel) => {

            const item = document.createElement('article');

            const judul = document.createElement('h3');
            const isi = document.createElement('p');
            const kategori = document.createElement('p');

            judul.textContent = artikel.judul;
            isi.textContent = artikel.isi;
            kategori.textContent = `${artikel.kategori} · ${artikel.status}`;

            // Tombol Edit PUT
            const tombolEdit = document.createElement('button');
            tombolEdit.textContent = 'Edit (PUT)';
            tombolEdit.onclick = () => editArtikel(artikel.id);

            // Tombol Edit PATCH
            const tombolPatch = document.createElement('button');
            tombolPatch.textContent = 'Edit Judul (PATCH)';
            tombolPatch.onclick = () => patchArtikel(artikel.id);

            // Tombol Hapus
            const tombolHapus = document.createElement('button');
            tombolHapus.textContent = 'Hapus';
            tombolHapus.onclick = () => hapusArtikel(artikel.id);

            item.append(
                judul,
                kategori,
                isi,
                tombolEdit,
                tombolPatch,
                tombolHapus
            );

            container.appendChild(item);

        });

        if (result.data.length === 0) {
            container.textContent = 'Belum ada artikel.';
        }

    } catch (error) {

        container.textContent = 'Gagal memuat data: ' + error.message;

        console.error(error);

    }
}


// ===================================
// 2. MENAMBAHKAN ARTIKEL (POST)
// ===================================

const form = document.getElementById('form-artikel');

if (form) {

    form.addEventListener('submit', async (event) => {

        event.preventDefault();

        const payload = {
            judul: document.getElementById('judul').value.trim(),
            isi: document.getElementById('isi').value.trim(),
            kategori: document.getElementById('kategori').value.trim(),
            status: document.getElementById('status').value,
            tag: document.getElementById('tag').value.trim()
        };

        const pesan = document.getElementById('pesan-api');

        pesan.textContent = 'Mengirim data...';

        try {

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

            pesan.textContent = result.message;

            form.reset();

            await loadArtikel();

        } catch (error) {

            pesan.textContent = 'Gagal: ' + error.message;

        }

    });

}


// ===================================
// 3. MENGUBAH ARTIKEL (PUT)
// ===================================

async function editArtikel(id) {
    const artikel = artikelList.find((item) => Number(item.id) === Number(id));
    if (!artikel) {
        alert('Artikel tidak ditemukan.');
        return;
    }

    const judul = prompt('Masukkan judul artikel baru:');

    if (judul === null) return;

    const isi = prompt('Masukkan isi artikel baru:');

    if (isi === null) return;

    if (!judul.trim() || !isi.trim()) {
        alert('Judul dan isi tidak boleh kosong!');
        return;
    }

    try {

        const response = await fetch(API_URL + '?id=' + id, {

            method: 'PUT',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },

            body: JSON.stringify({
                judul: judul.trim(),
                isi: isi.trim(),
                kategori: artikel.kategori,
                status: artikel.status,
                tag: artikel.tag
            })

        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert('Gagal mengubah artikel: ' + error.message);

    }

}


// ===================================
// 4. MENGUBAH SEBAGIAN DATA (PATCH)
// ===================================

async function patchArtikel(id) {

    const judul = prompt('Masukkan judul artikel baru:');

    if (judul === null) return;

    if (!judul.trim()) {
        alert('Judul tidak boleh kosong!');
        return;
    }

    try {

        const response = await fetch(API_URL + '?id=' + id, {

            method: 'PATCH',

            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': csrfToken
            },

            body: JSON.stringify({
                judul: judul.trim()
            })

        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert('Gagal mengubah artikel: ' + error.message);

    }

}


// ===================================
// 5. MENGHAPUS ARTIKEL (DELETE)
// ===================================

async function hapusArtikel(id) {

    const konfirmasi = confirm(
        'Apakah kamu yakin ingin menghapus artikel ini?'
    );

    if (!konfirmasi) return;

    try {

        const response = await fetch(API_URL + '?id=' + id, {

            method: 'DELETE',

            headers: {
                'X-CSRF-Token': csrfToken
            }

        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message);
        }

        alert(result.message);

        await loadArtikel();

    } catch (error) {

        alert('Gagal menghapus artikel: ' + error.message);

    }

}


// ===================================
// 6. MENJALANKAN GET SAAT HALAMAN DIBUKA
// ===================================

document.addEventListener('DOMContentLoaded', loadArtikel);