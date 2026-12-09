<?php
$pesan = "";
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
        try {
            $db = new Database();
            if ($db->insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
                header("Location: " . app_url("user/list"));
                exit;
            }
            $pesan = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
$form = new Form(app_url("user/add"), "Simpan Barang");
$form->addField("nama", "Nama Barang", "text", [], true, $_POST["nama"] ?? "");
$form->addField(
    "kategori",
    "Kategori",
    "select",
    ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"],
    true,
    $_POST["kategori"] ?? "Komputer"
);
$form->addField("harga_jual", "Harga Jual", "text", [], true, $_POST["harga_jual"] ?? "");
$form->addField("harga_beli", "Harga Beli", "text", [], true, $_POST["harga_beli"] ?? "");
$form->addField("stok", "Stok", "text", [], true, $_POST["stok"] ?? "");
$form->addField("file_gambar", "File Gambar", "file");
?>
<section class="main">
    <h2>Tambah Barang</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php $form->displayForm(); ?>
</section>