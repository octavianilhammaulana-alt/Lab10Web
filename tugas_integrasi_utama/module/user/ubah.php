<?php
$pesan = "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$data = null;
if ($id !== false && $id !== null) {
    try {
        $db = new Database();
        $data = $db->getBarang($id);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Data tidak dapat dibaca. Periksa koneksi database.";
    }
} else {
    $pesan = "ID barang tidak valid.";
}
if (!$data) {
    echo "<h2>Data barang tidak ditemukan.</h2>";
    if ($pesan !== "") {
        echo '<p>' . htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") . '</p>';
    }
} else {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama = post_string("nama");
        $kategori = post_string("kategori");
        $harga_jual = post_string("harga_jual");
        $harga_beli = post_string("harga_beli");
        $stok = post_string("stok");
        if (!valid_barang_input($nama, $kategori, $harga_jual, $harga_beli, $stok)) {
            $pesan = "Nama dan kategori wajib diisi. Harga harus berupa angka nonnegatif dan stok harus bilangan bulat nonnegatif.";
        } else {
            try {
                $gambar = upload_gambar("file_gambar");
                if ($db->updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
                    header("Location: " . app_url("user/list"));
                    exit;
                }
                $pesan = "Data gagal diperbarui.";
            } catch (Throwable $e) {
                error_log($e->getMessage());
                $pesan = $e instanceof RuntimeException
                    ? $e->getMessage()
                    : "Terjadi kesalahan saat memperbarui data.";
            }
        }
        $data["nama"] = $nama;
        $data["kategori"] = $kategori;
        $data["harga_jual"] = $harga_jual;
        $data["harga_beli"] = $harga_beli;
        $data["stok"] = $stok;
    }
    $form = new Form(app_url("user/edit?id=" . urlencode($id)), "Simpan Perubahan");
    $form->addField("nama", "Nama Barang", "text", [], true, $data["nama"]);
    $form->addField("kategori", "Kategori", "select", ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"], true, $data["kategori"]);
    $form->addField("harga_jual", "Harga Jual", "text", [], true, $data["harga_jual"]);
    $form->addField("harga_beli", "Harga Beli", "text", [], true, $data["harga_beli"]);
    $form->addField("stok", "Stok", "text", [], true, $data["stok"]);
    $form->addField("file_gambar", "File Gambar", "file");
    ?>
    <section class="main"><h2>Ubah Barang</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php if (!empty($data["gambar"])): ?><p>Gambar saat ini: <img src="<?= htmlspecialchars(app_url($data["gambar"]), ENT_QUOTES, "UTF-8") ?>" alt="Gambar barang"></p><?php endif; ?>
    <?php $form->displayForm(); ?>
    </section>
    <?php
}
?>