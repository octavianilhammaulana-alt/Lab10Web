<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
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
    } else {
        try {
            $db = new Database();
            if ($db->insertArticle($judul, $kategori, $status, $tag, $isi)) {
                $db->close();
                header("Location: " . app_url("user/list"));
                exit;
            }
            $db->close();
            $pesan = "Data gagal disimpan.";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}
$form = new Form(app_url("user/add"), "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, post_string("judul"));
$form->addField("kategori", "Kategori", "text", [], true, post_string("kategori"));
$form->addField(
    "status",
    "Status",
    "select",
    ["Draft" => "Draft", "Terbit" => "Terbit"],
    true,
    post_string("status") ?: "Draft"
);
$form->addField("tag", "Tag", "text", [], false, post_string("tag"));
$form->addField("isi", "Isi Artikel", "textarea", [], true, post_string("isi"));
?>
<section class="main">
    <h2>Tambah Artikel</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php $form->displayForm(); ?>
</section>