<?php
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
if ($_SERVER["REQUEST_METHOD"] === "POST" && $id !== false && $id !== null) {
    try {
        $db = new Database();
        if ($db->deleteBarang($id)) {
            $_SESSION["flash"] = "Data barang berhasil dihapus.";
        } else {
            $_SESSION["flash"] = "Data barang gagal dihapus.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $_SESSION["flash"] = "Terjadi kesalahan saat menghapus data barang.";
    }
} else {
    $_SESSION["flash"] = "Permintaan hapus tidak valid.";
}
header("Location: " . app_url("user/list"));
exit;
?>