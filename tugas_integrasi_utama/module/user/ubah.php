<?php
$pesan = "";
$id = $_GET["id"] ?? "";
try {
    $db = new Database();
    $data = $db->getBarang($id);
} catch (Throwable $e) {
    $data = null;
    $pesan = "Data tidak dapat dibaca. Periksa koneksi database.";
}
if (!$data) {
    echo "<h2>Data barang tidak ditemukan.</h2>";
} else {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nama = trim($_POST["nama"] ?? "");
        $kategori = trim($_POST["kategori"] ?? "");
        $harga_jual = $_POST["harga_jual"] ?? "";
        $harga_beli = $_POST["harga_beli"] ?? "";
        $stok = $_POST["stok"] ?? "";
        $gambar = null;
        if (
            $nama === "" || $kategori === "" || !is_numeric($harga_jual) ||
            !is_numeric($harga_beli) || !is_numeric($stok)
        ) {
            $pesan = "Semua field wajib diisi dengan nilai harga dan stok berupa angka.";
        } else {
            if (isset($_FILES["file_gambar"]) && $_FILES["file_gambar"]["error"] === 0) {
                $filename = time() . "_" . preg_replace(
                    '/[^A-Za-z0-9._-]/',
                    '_',
                    basename($_FILES["file_gambar"]["name"])
                );
                $gambarDir = dirname(__DIR__, 2) . "/gambar";
                if (!is_dir($gambarDir)) {
                    mkdir($gambarDir, 0755, true);
                }
                $destination = $gambarDir . "/" . $filename;
                if (
                    move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $destination)
                ) $gambar = "gambar/" . $filename;
            }
            if ($db->updateBarang($id, $nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
                header("Location: " . app_url("user/list"));
                exit;
            }
            $pesan = "Data gagal diperbarui.";
        }
        $data["nama"] = $nama;
        $data["kategori"] = $kategori;
        $data["harga_jual"] = $harga_jual;
        $data["harga_beli"] = $harga_beli;
        $data["stok"] = $stok;
    }
    $form = new Form(
        app_url("user/edit") . "?id=" . urlencode($id),
        "Simpan Perubahan"
    );
    $form->addField("nama", "Nama Barang", "text", [], true, $data["nama"]);
    $form->addField(
        "kategori",
        "Kategori",
        "select",
        ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"],
        true,
        $data["kategori"]
    );
    $form->addField("harga_jual", "Harga Jual", "text", [], true, $data["harga_jual"]);
    $form->addField("harga_beli", "Harga Beli", "text", [], true, $data["harga_beli"]);
    $form->addField("stok", "Stok", "text", [], true, $data["stok"]);
    $form->addField("file_gambar", "File Gambar", "file");
    ?>
    <section class="main">
        <h2>Ubah Barang</h2>
        <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
        <?php if (!empty($data["gambar"])): ?>
            <p>
                Gambar saat ini:
                <img
                    src="<?= htmlspecialchars(app_url($data["gambar"]), ENT_QUOTES, "UTF-8") ?>"
                    alt="Gambar barang"
                >
            </p>
        <?php endif; ?>
        <?php $form->displayForm(); ?>
    </section>
    <?php
}
?>