<?php
require_once __DIR__ . "/helpers/functions.php";
require_once __DIR__ . "/class/database.php";
require_once __DIR__ . "/class/form.php";
require_once __DIR__ . "/class/auth.php";

session_start();

// Membaca URL
$path = $_SERVER["PATH_INFO"] ?? "/auth/login";

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "auth";
$page = $segments[1] ?? "login";

// Daftar route yang diizinkan
$routes = [
    // Route autentikasi
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",

    // Route dashboard
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",

    // Route artikel
    "user/list" => __DIR__ . "/module/user/index.php",
    "user/add" => __DIR__ . "/module/user/tambah.php",
    "user/edit" => __DIR__ . "/module/user/ubah.php",
    "user/delete" => __DIR__ . "/module/user/hapus.php",
    "user/api-demo" => __DIR__ . "/module/user/api-demo.php",

    // Route admin
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php"
];

$routeKey = $module . "/" . $page;

// Route yang memerlukan login
$protectedRoutes = [
    "dashboard/index",
    "user/list",
    "user/add",
    "user/edit",
    "user/delete",
    "user/api-demo",
    "admin/kelola"
];

// Periksa status login
if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

// Tampilkan header
include __DIR__ . "/template/header.php";

// Periksa route
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}

// Tampilkan footer
include __DIR__ . "/template/footer.php";
?>