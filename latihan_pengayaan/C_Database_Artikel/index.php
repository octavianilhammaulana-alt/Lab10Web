<?php
require_once __DIR__ . '/class/Databaseartikel.php';
$pesan = "";
try {
    $db = new DatabaseArtikel();
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $judul = isset($_POST["judul"]) && is_string($_POST["judul"]) ? trim($_POST["judul"]) : "";
        $kategori = isset($_POST["kategori"]) && is_string($_POST["kategori"]) ? trim($_POST["kategori"]) : "";
        $status = isset($_POST["status"]) && is_string($_POST["status"]) ? trim($_POST["status"]) : "";
        $tag = isset($_POST["tag"]) && is_string($_POST["tag"]) ? trim($_POST["tag"]) : "";
        $isi = isset($_POST["isi"]) && is_string($_POST["isi"]) ? trim($_POST["isi"]) : "";

        if ($judul === "" || $kategori === "" || $isi === "") {
            $pesan = "Judul, kategori, dan isi wajib diisi.";
        } elseif (!in_array($status, ["Draft", "Terbit"], true)) {
            $pesan = "Status artikel tidak valid.";
        } else {
            $pesan = $db->insertArtikel($judul, $kategori, $status, $tag, $isi)
                ? "Artikel berhasil disimpan."
                : "Artikel gagal disimpan.";
        }
    }
    $artikel = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = [];
    $pesan = "Terjadi kesalahan saat memproses data artikel. Periksa koneksi dan tabel database.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengayaan C - Database Artikel</title>
</head>
<body>
    <h2>Database Artikel</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <form method="post">
        <label for="judul">Judul</label>
        <input id="judul" name="judul" required>
        <label for="kategori">Kategori</label>
        <input id="kategori" name="kategori" required>
        <label for="status">Status</label>
        <select id="status" name="status">
            <option>Draft</option>
            <option>Terbit</option>
        </select>
        <label for="tag">Tag</label>
        <input id="tag" name="tag">
        <label for="isi">Isi</label>
        <textarea id="isi" name="isi" required></textarea>
        <button type="submit">Simpan</button>
    </form>
    <h3>Daftar Artikel</h3>
    <?php foreach ($artikel as $row): ?>
        <p><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?> - <?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></p>
    <?php endforeach; ?>
</body>
</html>