<?php
$id = $_POST["id"] ?? $_GET["id"] ?? null;
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && is_numeric($id)) {
    try {
        $db = new Database();
        $barang = $db->getBarang((int) $id);

        if ($barang) {
            if (!empty($barang["gambar"])) {
                $gambarPath = __DIR__ . "/../../" . str_replace("/", DIRECTORY_SEPARATOR, $barang["gambar"]);
                if (is_file($gambarPath)) {
                    unlink($gambarPath);
                }
            }

            $db->deleteBarang((int) $id);
            header("Location: " . app_url("user/list"));
            exit;
        }

        $pesan = "Data barang tidak ditemukan.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Data barang gagal dihapus.";
    }
} else {
    $pesan = "Permintaan hapus tidak valid.";
}
?>
<section class="main">
    <h2>Hapus Barang</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <p><a href="<?= htmlspecialchars(app_url("user/list"), ENT_QUOTES, "UTF-8") ?>">Kembali ke daftar barang</a></p>
</section>