<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/functions.php';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function checkRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

function requireLogin() {
    if (!isLoggedIn()) {
        global $base_url;
        $base = rtrim($base_url, '/');
        $basePath = rtrim(parse_url($base_url, PHP_URL_PATH) ?? '', '/');

        $request_uri = $_SERVER['REQUEST_URI'] ?? '/';

        // Buang base path aplikasi (misal /kapalyuk) dari request_uri
        if ($basePath !== '' && strpos($request_uri, $basePath) === 0) {
            $request_uri = substr($request_uri, strlen($basePath));
        }

        // Normalisasi semua slash ganda jadi satu
        $request_uri = preg_replace('#/+#', '/', $request_uri);

        if ($request_uri === '' || $request_uri[0] !== '/') {
            $request_uri = '/' . $request_uri;
        }

        $_SESSION['intended_url'] = $request_uri;
        header("Location: $base/login.php");
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!checkRole('admin')) {
        global $base_url;
        $base = rtrim($base_url, '/');
        header("Location: $base/customer/index.php");
        exit;
    }
}

function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>