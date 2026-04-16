<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'app/controllers/PageController.php';
require_once 'app/controllers/AdminController.php';
require_once 'app/controllers/AuthController.php';

$script_dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$base_path = ($script_dir === '/' || $script_dir === '.') ? '' : rtrim($script_dir, '/');

// Get request URI and method
$request_uri = $_SERVER['REQUEST_URI'];
$request_method = $_SERVER['REQUEST_METHOD'];

// Parse query string and path
$uri_parts = parse_url($request_uri);
$path = $uri_parts['path'] ?? '/';
$query_string = $uri_parts['query'] ?? '';

// Extract just the path portion after domain
// Handle cases like /salmashofa/index.php or /salmashofa/informasi etc
$path_segments = explode('/', trim($path, '/'));

// Filter out empty segments and get the actual route
$path_segments = array_filter($path_segments, function ($segment) {
    return !empty($segment);
});

// If first segment looks like a directory (e.g., 'salmashofa'), skip it
$first = reset($path_segments);
if ($first && !in_array($first, [
    'index.php',
    'informasi',
    'fasilitas',
    'gazebo',
    'pricelist',
    'faq',
    'login',
    'proses_login',
    'logout',
    'dashboard_admin',
    'status_gazebo',
    'kelola_harga',
    'kelola_fasilitas',
    'pengaturan_akun',
    'edit_harga',
    'edit_fasilitas',
    'proses_gazebo',
    'proses_fasilitas',
    'index'
])) {
    // Likely a folder name, skip it
    array_shift($path_segments);
}

// Get the actual route (first remaining segment or empty for home)
$route = reset($path_segments) ?: '';
$route = str_replace('.php', '', $route); // Remove .php if present

// Fallback routing without rewrite: index.php?route=informasi
if (!empty($_GET['route'])) {
    $route = trim((string) $_GET['route'], '/');
}

// Parse query parameters
if ($query_string) {
    parse_str($query_string, $params);
    $_GET = array_merge($_GET, $params);
}

// Routing logic
$pageController = new PageController();
$adminController = new AdminController();
$authController = new AuthController();

try {
    // Public pages
    if ($route === '' || $route === 'index') {
        $pageController->home();
    } elseif ($route === 'informasi') {
        $pageController->informasi();
    } elseif ($route === 'fasilitas') {
        $pageController->fasilitas();
    } elseif ($route === 'gazebo') {
        $pageController->gazebo();
    } elseif ($route === 'pricelist') {
        $pageController->pricelist();
    } elseif ($route === 'faq') {
        $pageController->faq();
    } elseif ($route === 'login') {
        $pageController->login();
    }
    // Authentication routes
    elseif ($route === 'proses_login') {
        if ($request_method === 'POST') {
            $authController->login(); 
            exit; // Tambahkan ini agar tidak melompat ke bagian lain
        } else {
            header("Location: " . $base_path . "/index.php?route=login");
            exit;
        }
    } elseif ($route === 'logout') {
        $authController->logout();
    }
    // Admin routes (protected)
    elseif ($route === 'dashboard_admin') {
        $adminController->dashboard();
    } elseif ($route === 'status_gazebo') {
        $adminController->statusGazebo();
    } elseif ($route === 'kelola_harga') {
        $adminController->kelolaHarga();
    } elseif ($route === 'kelola_fasilitas') {
        $adminController->kelolaFasilitas();
    } elseif ($route === 'pengaturan_akun') {
        $adminController->pengaturanAkun();
    } elseif ($route === 'edit_harga') {
        $adminController->editHarga();
    } elseif ($route === 'edit_fasilitas') {
        $adminController->editFasilitas();
    }
    // Form processing routes
    elseif ($route === 'proses_gazebo') {
        $adminController->prosesGazebo();
    } elseif ($route === 'proses_fasilitas') {
        $adminController->prosesFasilitas();
    } else {
        header("HTTP/1.0 404 Not Found");
        echo "404 - Page not found: $route";
    }
} catch (Exception $e) {
    header("HTTP/1.0 500 Internal Server Error");
    echo "Error: " . $e->getMessage();
}
