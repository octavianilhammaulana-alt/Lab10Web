<?php
session_start();

ob_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/helpers/functions.php";

$path = $_SERVER["PATH_INFO"] ?? "/dashboard/index";
$segments = array_values(array_filter(
    explode("/", trim($path, "/"))
));
$module = $segments[0] ?? "dashboard";
$page = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

$routes = [
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
    "user/list" => __DIR__ . "/module/user/index.php",
    "user/add" => __DIR__ . "/module/user/tambah.php",
    "user/edit" => __DIR__ . "/module/user/ubah.php",
    "user/delete" => __DIR__ . "/module/user/hapus.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
];

$protectedRoutes = [
    "dashboard/index",
    "admin/kelola",
    "user/list",
    "user/add",
    "user/edit",
    "user/delete"
];
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
?>