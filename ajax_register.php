<?php
require_once 'includes/auth.php';
require_once 'includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? ($_POST['password_confirm'] ?? ($_POST['confirm'] ?? ''));

    if ($name === '' || $email === '' || $password === '') {
        $response['message'] = 'Nama, email, dan password wajib diisi.';
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Format email tidak valid.';
        echo json_encode($response);
        exit;
    }

    if ($confirm !== '' && $password !== $confirm) {
        $response['message'] = 'Password dan konfirmasi password tidak sama.';
        echo json_encode($response);
        exit;
    }

    // Cek email sudah terdaftar atau belum
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $response['message'] = 'Email sudah terdaftar. Silakan login.';
        echo json_encode($response);
        exit;
    }

    try {
        // role_id 2 = customer
        // Catatan: mengikuti sistem login lama yang masih plaintext.
        // Idealnya pakai password_hash($password, PASSWORD_DEFAULT) dan login pakai password_verify().
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $password, 2]);

        $response['success']  = true;
        $response['message']  = 'Registrasi berhasil. Silakan masuk.';
        $response['redirect'] = '/index.php';
    } catch (PDOException $e) {
        $response['message'] = 'Gagal menyimpan data: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'Metode tidak diizinkan.';
}

echo json_encode($response);