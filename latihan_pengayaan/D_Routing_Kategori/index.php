<?php
$scriptName = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"] ?? "");
$baseUrl = rtrim(dirname($scriptName), "/.");
$routes = [
    "kategori/index" => __DIR__ . "/module/index.php",
    "kategori/tambah" => __DIR__ . "/module/tambah.php",
    "kategori/ubah" => __DIR__ . "/module/ubah.php"
];
$path = $_SERVER["PATH_INFO"] ?? "/kategori/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "kategori";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Pengayaan D - Routing Kategori</title>
    </head>
    <body>
        <h2>Modul Kategori</h2>
        <nav>
            <a href="<?= htmlspecialchars($baseUrl . "/kategori/index", ENT_QUOTES, "UTF-8") ?>">Daftar Kategori</a>
            <a href="<?= htmlspecialchars($baseUrl . "/kategori/tambah", ENT_QUOTES, "UTF-8") ?>">Tambah Kategori</a>
            <a href="<?= htmlspecialchars($baseUrl . "/kategori/ubah", ENT_QUOTES, "UTF-8") ?>">Ubah Kategori</a>
        </nav>
        <?php
        if (isset($routes[$routeKey])) {
            require $routes[$routeKey];
        } else {
            http_response_code(404);
            echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
        }
        ?>
    </body>
</html>