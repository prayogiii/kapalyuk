<?php
session_start();
session_destroy();

// Arahkan ke login menggunakan fungsi redirect (pastikan functions.php sudah di-load)
require_once __DIR__ . '/includes/functions.php';
redirect('/index.php');