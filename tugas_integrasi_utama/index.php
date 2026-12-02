<?php
ob_start();
require_once __DIR__ . "/class/database.php";
require_once __DIR__ . "/class/form.php";
require_once __DIR__ . "/helpers/functions.php";
session_start();

$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "" && isset($_GET["page"])) {
    $path = "/" . $_GET["page"];
}
if ($path === "") $path = "/dashboard";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "dashboard";
$page = $segments[1] ?? "index";

$routes = [
    "dashboard" => __DIR__ . "/module/dashboard.php",
    "user/list" => __DIR__ . "/module/user/index.php",
    "user/add" => __DIR__ . "/module/user/tambah.php",
    "user/edit" => __DIR__ . "/module/user/ubah.php",
    "user/delete" => __DIR__ . "/module/user/hapus.php",
];

$routeKey = ($module === "dashboard") ? "dashboard" : $module . "/" . $page;
include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
?>