<?php
$pesan = "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);
$artikel = null;

if ($id !== false && $id !== null) {
    try {
        $db = new Database();
        $artikel = $db->getArticleById($id);

        if ($artikel && $_SERVER["REQUEST_METHOD"] === "POST") {
            $judul = post_string("judul");
            $kategori = post_string("kategori");
            $status = post_string("status");
            $tag = post_string("tag");
            $isi = post_string("isi");

            if (
                $judul === "" || $kategori === "" || $isi === "" ||
                !in_array($status, ["Draft", "Terbit"], true)
            ) {
                $pesan = "Judul, kategori, status, dan isi wajib diisi dengan benar.";
            } elseif ($db->updateArticle($id, $judul, $kategori, $status, $tag, $isi)) {
                $artikel = $db->getArticleById($id);
                $pesan = "Artikel berhasil diubah.";
            } else {
                $pesan = "Artikel gagal diubah.";
            }
        }

        $db->close();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Artikel tidak dapat dibaca. Periksa koneksi database.";
    }
} else {
    $pesan = "ID artikel tidak valid.";
}

if (!$artikel) {
    echo "<h2>Artikel tidak ditemukan.</h2>";
    if ($pesan !== "") {
        echo '<p>' . htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") . '</p>';
    }
} else {
    $form = new Form(
        app_url("user/edit") . "?id=" . urlencode($id),
        "Simpan Perubahan"
    );
    $form->addField("judul", "Judul Artikel", "text", [], true, $artikel["judul"]);
    $form->addField("kategori", "Kategori", "text", [], true, $artikel["kategori"]);
    $form->addField(
        "status",
        "Status",
        "select",
        ["Draft" => "Draft", "Terbit" => "Terbit"],
        true,
        $artikel["status"]
    );
    $form->addField("tag", "Tag", "text", [], false, $artikel["tag"]);
    $form->addField("isi", "Isi Artikel", "textarea", [], true, $artikel["isi"]);
?>
<section class="main">
    <h2>Ubah Artikel</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php $form->displayForm(); ?>
    <p><a href="<?= htmlspecialchars(app_url("user/list"), ENT_QUOTES, "UTF-8") ?>">Kembali ke daftar artikel</a></p>
</section>
<?php
}
?>