<?php
require_once __DIR__ . '/class/Form.php';
$pesan = "";
$judul = $_POST["judul"] ?? "";
$kategori = $_POST["kategori"] ?? "";
$status = $_POST["status"] ?? "Draft";
$tag = $_POST["tag"] ?? "";
$isi = $_POST["isi"] ?? "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (trim($judul) === "" || trim($kategori) === "" || trim($isi) === "") {
        $pesan = "Judul, kategori, dan isi wajib diisi.";
    } else {
        $pesan = "Data artikel valid dan siap diproses.";
    }
}
$form = new Form("index.php", "Periksa Artikel");
$form->addField("judul", "Judul", "text", [], true, $judul);
$form->addField("kategori", "Kategori", "text", [], true, $kategori);
$form->addField("status", "Status", "select", ["Draft" => "Draft", "Terbit" => "Terbit"], true, $status);
$form->addField("tag", "Tag", "text", [], false, $tag);
$form->addField("isi", "Isi", "textarea", [], true, $isi);
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pengayaan B - Form Artikel</title></head><body>
<h2>Form Artikel</h2><p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p><?php $form->displayForm(); ?>
</body></html>