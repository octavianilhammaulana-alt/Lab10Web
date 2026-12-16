<?php
$rawId = $_POST["id"] ?? $_GET["id"] ?? null;
$id = filter_var($rawId, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && $id !== false) {
    try {
        $db = new Database();
        $barang = $db->getBarang($id);

        if (!$barang) {
            $pesan = "Data barang tidak ditemukan.";
        } elseif (!$db->deleteBarang($id)) {
            $pesan = "Data barang gagal dihapus.";
        } else {
            if (!empty($barang["gambar"]) && strpos($barang["gambar"], "gambar/") === 0) {
                $filename = basename($barang["gambar"]);
                $gambarPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR
                    . "gambar" . DIRECTORY_SEPARATOR . $filename;
                if (is_file($gambarPath) && !unlink($gambarPath)) {
                    error_log("Gambar barang gagal dihapus: " . $gambarPath);
                }
            }

            header("Location: " . app_url("user/list"));
            exit;
        }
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