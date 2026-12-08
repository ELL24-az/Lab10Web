<?php
ob_start(); // supaya header() redirect di modul tetap bisa dipakai
session_start();

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require __DIR__ . "/config.php";
define("BASE_URL", $config["base_url"]);

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page   = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

// Whitelist route
$routes = [
    "artikel/index"    => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah"   => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"     => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus"    => __DIR__ . "/module/artikel/hapus.php",
    "auth/register"    => __DIR__ . "/module/auth/register.php",
    "auth/login"       => __DIR__ . "/module/auth/login.php",
    "auth/logout"      => __DIR__ . "/module/auth/logout.php",
    "dashboard/index"  => __DIR__ . "/module/dashboard/index.php",
    "dashboard/profil" => __DIR__ . "/module/dashboard/profil.php",
    "admin/kelola"     => __DIR__ . "/module/admin/kelola.php",
];

// Route yang wajib login
$protectedRoutes = [
    "dashboard/index",
    "dashboard/profil",
    "artikel/tambah",
    "artikel/ubah",
    "artikel/hapus",
];

// Route yang wajib role tertentu
$roleRoutes = [
    "admin/kelola" => "admin",
];

if (isset($routes[$routeKey])) {
    if (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }
    if (isset($roleRoutes[$routeKey])) {
        Auth::requireRole($roleRoutes[$routeKey]);
    }
    $file = $routes[$routeKey];
} else {
    http_response_code(404);
    $file = null;
}

include __DIR__ . "/template/header.php";
if ($file) {
    require $file;
} else {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";
ob_end_flush();
