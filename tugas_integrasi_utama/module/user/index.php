<?php
try {
    $db = new Database();
    $data_barang = $db->getAllBarang();
} catch (Throwable $e) {
    $data_barang = [];
    $pesan = "Data barang tidak dapat dibaca. Periksa koneksi dan tabel data_barang.";
}
?>
<section class="main">
    <h2>Data Barang</h2>
    <p><a href="<?= htmlspecialchars(app_url("user/add"), ENT_QUOTES, "UTF-8") ?>">Tambah Barang</a></p>
    <?php if (isset($pesan)): ?>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>
    <table>
        <tr>
            <th>Gambar</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Jual</th>
            <th>Harga Beli</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php if (count($data_barang) > 0): ?>
            <?php foreach ($data_barang as $row): ?>
                <tr>
                    <td>
                        <?php if (!empty($row["gambar"])): ?>
                            <img
                                src="<?= htmlspecialchars(app_url($row["gambar"]), ENT_QUOTES, "UTF-8") ?>"
                                alt="<?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?>"
                            >
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["kategori"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["harga_jual"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["harga_beli"], ENT_QUOTES, "UTF-8") ?></td>
                    <td><?= htmlspecialchars($row["stok"], ENT_QUOTES, "UTF-8") ?></td>
                    <td>
                        <a href="<?= htmlspecialchars(app_url("user/edit") . "?id=" . urlencode($row["id_barang"]), ENT_QUOTES, "UTF-8") ?>">
                            Ubah
                        </a>
                        <form
                            method="post"
                            action="<?= htmlspecialchars(app_url("user/delete"), ENT_QUOTES, "UTF-8") ?>"
                            class="inline-form"
                            onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                        >
                            <input
                                type="hidden"
                                name="id"
                                value="<?= htmlspecialchars($row["id_barang"], ENT_QUOTES, "UTF-8") ?>"
                            >
                            <button type="submit" name="submit" value="1">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">Belum ada data</td>
            </tr>
        <?php endif; ?>
    </table>
</section>