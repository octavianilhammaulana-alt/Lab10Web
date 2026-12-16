
<link rel="stylesheet" href="<?= htmlspecialchars(app_url("assets/css/api-demo.css"), ENT_QUOTES, "UTF-8") ?>">

<div class="api-container" data-api-url="<?= htmlspecialchars(app_url("api/artikel.php"), ENT_QUOTES, "UTF-8") ?>">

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
                <label for="kategori">Kategori</label>
                <input type="text" id="kategori" placeholder="Masukkan kategori artikel..." required>
            </div>

            <div class="api-form-group">
                <label for="status">Status</label>
                <select id="status">
                    <option value="Draft">Draft</option>
                    <option value="Terbit">Terbit</option>
                </select>
            </div>

            <div class="api-form-group">
                <label for="tag">Tag</label>
                <input type="text" id="tag" placeholder="Tag artikel (opsional)">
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

<script src="<?= htmlspecialchars(app_url("assets/js/artikel-api.js"), ENT_QUOTES, "UTF-8") ?>" defer></script>