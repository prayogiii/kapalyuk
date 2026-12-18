<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

// Pastikan session sudah dimulai (auth.php mungkin sudah, tapi ini untuk keamanan)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $response['message'] = 'Email dan password harus diisi.';
        echo json_encode($response);
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Perbandingan password plaintext (ganti dengan password_verify() jika sudah di-hash)
    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = ($user['role_id'] == 1) ? 'admin' : 'customer';

        // Tentukan redirect URL
        $redirect = 'index.php'; // fallback default
        if (isset($_SESSION['intended_url'])) {
            $redirect = $_SESSION['intended_url'];
            unset($_SESSION['intended_url']);
        } else {
            // Jika tidak ada intended URL, gunakan default berdasarkan role
            if ($user['role_id'] == 1) {
                $redirect = 'admin/index.php';
            } else {
                $redirect = 'index.php';
            }
        }

        $response['success']  = true;
        $response['redirect'] = $redirect;
    } else {
        $response['message'] = 'Email atau password salah.';
    }
} else {
    $response['message'] = 'Metode tidak diizinkan.';
}

echo json_encode($response);