<h3>Tambah Kategori</h3>
<form method="post" action="<?= htmlspecialchars($baseUrl . "/kategori/tambah", ENT_QUOTES, "UTF-8") ?>">
    <label for="nama">Nama Kategori</label>
    <input id="nama" type="text" name="nama" required>
    <button type="submit">Simpan</button>
</form>