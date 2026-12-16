
<?php
require_once __DIR__ . "/helpers/functions.php";
require_once __DIR__ . "/class/database.php";
require_once __DIR__ . "/class/form.php";
require_once __DIR__ . "/class/auth.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$path = $_SERVER["PATH_INFO"] ?? "";
if ($path === "" && isset($_GET["page"]) && is_string($_GET["page"])) {
    $path = "/" . trim($_GET["page"], "/");
}
if ($path === "") {
    $path = "/auth/login";
}

$segments = array_values(
    array_filter(explode("/", trim($path, "/")))
);

$module = $segments[0] ?? "auth";
$page = $segments[1] ?? "login";

$routes = [
    "auth/register" => __DIR__ . "/module/auth/register.php",
    "auth/login" => __DIR__ . "/module/auth/login.php",
    "auth/logout" => __DIR__ . "/module/auth/logout.php",
    "dashboard/index" => __DIR__ . "/module/dashboard/index.php",
    "user/list" => __DIR__ . "/module/user/index.php",
    "user/add" => __DIR__ . "/module/user/tambah.php",
    "user/edit" => __DIR__ . "/module/user/ubah.php",
    "user/delete" => __DIR__ . "/module/user/hapus.php",
    "admin/kelola" => __DIR__ . "/module/admin/kelola.php",
    "artikel/api-demo" => __DIR__ . "/modules/api-demo.php"
];

$routeKey = $module . "/" . $page;

$protectedRoutes = [
    "dashboard/index",
    "user/list",
    "user/add",
    "user/edit",
    "user/delete",
    "admin/kelola"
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