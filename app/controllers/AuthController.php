<?php

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new UserModel();
    }

    public function login()
{
    // Cek jika sudah login, lempar ke dashboard
    if (isset($_SESSION['login'])) {
    header("Location: index.php?route=dashboard_admin");
        exit;
    }

    $error = false;
    $error_msg = "";

    // CEK APAKAH ADA DATA POST (SAAT TOMBOL DIKLIK)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->getUserByUsername($username);

        // Gunakan verifikasi yang mendukung teks biasa & hash (seperti saran sebelumnya)
        if ($user && ($password === $user['password'] || password_verify($password, $user['password']))) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            header("Location: index.php?route=dashboard_admin");
            exit;
        } else {
            $error = true;
            $error_msg = "Kredensial tidak valid! Silakan coba lagi.";
        }
    }

    // Jika tidak ada POST (akses halaman biasa), tampilkan view login
    $data = [
        'error' => $error,
        'error_msg' => $error_msg
    ];
    $this->view('pages/login', $data);
}
// Fungsi pembantu sementara di dalam Controller jika Model bermasalah
private function verifyManual($password, $db_password) {
    return password_verify($password, $db_password) || $password === $db_password;
}

    public function logout()
    {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}