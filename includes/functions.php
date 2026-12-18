<?php
// includes/functions.php

// Ganti dengan nama folder proyek Anda, akhiri dengan '/' jika perlu
$base_url = '/kapalyuk/';   // ⬅️ tambahkan garis miring di akhir

function redirect($url) {
    global $base_url;
    // Hapus garis miring di depan $url jika ada, agar tidak dobel
    $url = ltrim($url, '/');
    header("Location: $base_url$url");
    exit;
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
?>