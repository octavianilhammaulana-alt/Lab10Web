<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = post_string("nama");
    $kategori = post_string("kategori");
    $harga_jual = post_string("harga_jual");
    $harga_beli = post_string("harga_beli");
    $stok = post_string("stok");
    $gambar = null;

    if (!valid_barang_input($nama, $kategori, $harga_jual, $harga_beli, $stok)) {
        $pesan = "Nama dan kategori wajib diisi. Harga harus berupa angka nonnegatif dan stok harus bilangan bulat nonnegatif.";
    } else {
        try {
            $gambar = upload_gambar("file_gambar");
            $db = new Database();
            if ($db->insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
                header("Location: " . app_url("user/list"));
                exit;
            }
            $pesan = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = $e instanceof RuntimeException
                ? $e->getMessage()
                : "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
$form = new Form(app_url("user/add"), "Simpan Barang");
$form->addField("nama", "Nama Barang", "text", [], true, post_string("nama"));
$form->addField("kategori", "Kategori", "select", ["Komputer" => "Komputer", "Elektronik" => "Elektronik", "Hand Phone" => "Hand Phone"], true, post_string("kategori") ?: "Komputer");
$form->addField("harga_jual", "Harga Jual", "text", [], true, post_string("harga_jual"));
$form->addField("harga_beli", "Harga Beli", "text", [], true, post_string("harga_beli"));
$form->addField("stok", "Stok", "text", [], true, post_string("stok"));
$form->addField("file_gambar", "File Gambar", "file");
?>
<section class="main"><h2>Tambah Barang</h2>
<p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php $form->displayForm(); ?>
</section>