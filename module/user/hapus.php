<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);

    if ($id !== false && $id !== null) {
        try {
            $db = new Database();
            if ($db->deleteArticle($id)) {
                $db->close();
                header("Location: " . app_url("user/list"));
                exit;
            }
            $db->close();
            echo "<h2>Artikel gagal dihapus.</h2>";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            echo "<h2>Artikel gagal dihapus.</h2>";
        }
    } else {
        echo "<h2>ID artikel tidak valid.</h2>";
    }
} else {
    echo "<h2>Permintaan tidak valid.</h2>";
}
?>

<br>
<a href="<?= htmlspecialchars(app_url("user/list"), ENT_QUOTES, "UTF-8") ?>">Kembali ke Daftar Artikel</a>