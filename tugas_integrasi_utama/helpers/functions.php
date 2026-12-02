<?php
function app_url($path = "")
{
    $scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
    $base = rtrim(dirname($scriptName), "/.");
    if ($base === "") {
        $base = "";
    }

    return $base . ($path === "" ? "" : "/" . ltrim($path, "/"));
}

function is_select($var, $val)
{
    if ($var == $val) {
        return 'selected="selected"';
    }

    return false;
}

function valid_barang_input($nama, $kategori, $harga_jual, $harga_beli, $stok)
{
    return $nama !== ""
        && $kategori !== ""
        && is_numeric($harga_jual)
        && (float)$harga_jual >= 0
        && is_numeric($harga_beli)
        && (float)$harga_beli >= 0
        && filter_var($stok, FILTER_VALIDATE_INT) !== false
        && (int)$stok >= 0;
}

function post_string($key)
{
    $value = $_POST[$key] ?? "";
    return is_string($value) ? trim($value) : "";
}

function upload_gambar($fieldName)
{
    if (!isset($_FILES[$fieldName])) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload gambar gagal. Silakan coba lagi.");
    }

    $image = getimagesize($file["tmp_name"]);
    $extensions = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    if ($image === false || !isset($extensions[$image["mime"]])) {
        throw new RuntimeException("File harus berupa gambar JPG, PNG, GIF, atau WebP.");
    }

    $directory = dirname(__DIR__) . DIRECTORY_SEPARATOR . "gambar";
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException("Folder penyimpanan gambar tidak dapat dibuat.");
    }
    if (!is_writable($directory)) {
        throw new RuntimeException("Folder penyimpanan gambar tidak dapat ditulis.");
    }

    $filename = bin2hex(random_bytes(8)) . "." . $extensions[$image["mime"]];
    if (!move_uploaded_file($file["tmp_name"], $directory . DIRECTORY_SEPARATOR . $filename)) {
        throw new RuntimeException("Gambar gagal disimpan.");
    }

    return "gambar/" . $filename;
}
?>