<?php
ob_start();
session_start();

const BASE_URL = '/lab10_php_oop/';

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$path = $_SERVER["PATH_INFO"] ?? "/artikel/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";

$routes = [
    "artikel/index"  => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah"   => __DIR__ . "/module/artikel/ubah.php",
];

$routeKey = $module . "/" . $page;
$ditemukan = count($segments) <= 2 && isset($routes[$routeKey]);

if (!$ditemukan) {
    http_response_code(404);
}

include __DIR__ . "/template/header.php";
if ($ditemukan) {
    require $routes[$routeKey];
} else {
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
include __DIR__ . "/template/footer.php";