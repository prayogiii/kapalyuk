<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FerryTicket - Naik Ferry, Easy!</title>
    <meta name="author" content="Ticketing Ferry App">
    <meta name="description" content="Pesan tiket kapal ferry mudah, aman dan cepat. FerryTicket - Naik Ferry, Easy!">

    <link rel="icon" type="image/png" href="<?= $base_url ?>/assets/images/yatch.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Navbar styling */
        .navbar-ferizy {
            background: linear-gradient(135deg, #0a4b7a 0%, #0d6efd 100%);
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            padding: 0.8rem 0;
        }
        .navbar-ferizy .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white;
        }
        .navbar-ferizy .nav-link {
            color: rgba(255,255,255,0.9) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.3s;
        }
        .navbar-ferizy .nav-link:hover {
            color: white !important;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
        .navbar-ferizy .btn-outline-light {
            border-radius: 20px;
            padding: 0.4rem 1.5rem;
            font-weight: 500;
        }
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -10px;
            background: #ffc107;
            color: #000;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Animasi transisi global */
        .card, .btn, .modal-content {
            transition: all 0.3s ease !important;
        }
        .schedule-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
        }

        /* ====== MODAL LOGIN & REGISTER: DESIGN DARI login.php ====== */
        #loginModal .modal-dialog,
        #registerModal .modal-dialog {
            max-width: 460px;
            width: calc(100% - 1.5rem);
        }
        #loginModal .modal-content,
        #registerModal .modal-content {
            background: transparent;
            border: none;
            box-shadow: none;
        }
        #loginModal .ferry-modal-wrapper,
        #registerModal .ferry-modal-wrapper {
            position: relative;
            width: 100%;
            min-height: 560px;
            border-radius: 22px;
            overflow: hidden;
            background: linear-gradient(180deg, #0a1628 0%, #0d2137 20%, #0c4a6e 50%, #075985 70%, #0369a1 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.2rem 1rem;
            box-shadow: 0 25px 60px rgba(0,0,0,0.55);
        }
        #loginModal .login-modal-close,
        #registerModal .login-modal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 30;
            background: rgba(255,255,255,0.15);
            color: #fff;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            line-height: 1;
            cursor: pointer;
            backdrop-filter: blur(6px);
        }
        #loginModal .login-modal-close:hover,
        #registerModal .login-modal-close:hover {
            background: rgba(255,255,255,0.3);
        }
        #loginModal .stars,
        #registerModal .stars {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 45%;
            pointer-events: none;
        }
        #loginModal .star,
        #registerModal .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0.6;
        }
        #loginModal .moon,
        #registerModal .moon {
            position: absolute;
            top: 28px;
            right: 48px;
            width: 54px;
            height: 54px;
            background: radial-gradient(circle at 30% 30%, #fef9c3, #fde047);
            border-radius: 50%;
            box-shadow: 0 0 30px rgba(253,224,71,0.3), 0 0 60px rgba(253,224,71,0.1);
            pointer-events: none;
        }
        #loginModal .seagulls,
        #registerModal .seagulls {
            position: absolute;
            top: 15%;
            left: 10%;
            pointer-events: none;
        }
        #loginModal .seagull,
        #registerModal .seagull {
            color: rgba(255,255,255,0.5);
            font-size: 1.2rem;
            margin: 0 8px;
            display: inline-block;
        }
        #loginModal .ferry-container,
        #registerModal .ferry-container {
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            height: 120px;
            pointer-events: none;
        }
        #loginModal .ferry,
        #registerModal .ferry {
            position: relative;
            width: 100%;
            height: 100%;
        }
        #loginModal .ferry-hull,
        #registerModal .ferry-hull {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 240px;
            height: 50px;
            background: linear-gradient(180deg, #1e3a5f 0%, #0f2440 100%);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }
        #loginModal .ferry-body,
        #registerModal .ferry-body {
            position: absolute;
            bottom: 55px;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 40px;
            background: linear-gradient(180deg, #f0f0f0 0%, #d0d0d0 100%);
            border-radius: 8px 8px 0 0;
            box-shadow: 0 -2px 6px rgba(0,0,0,0.2);
        }
        #loginModal .ferry-window,
        #registerModal .ferry-window {
            position: absolute;
            width: 12px;
            height: 12px;
            background: #fde047;
            border-radius: 50%;
            bottom: 10px;
            box-shadow: 0 0 4px rgba(253,224,71,0.6);
        }
        #loginModal .ferry-chimney,
        #registerModal .ferry-chimney {
            position: absolute;
            bottom: 90px;
            width: 16px;
            height: 30px;
            background: #1e3a5f;
            border-radius: 4px 4px 0 0;
        }
        #loginModal .waves-static,
        #registerModal .waves-static {
            position: absolute;
            bottom: 0; left: 0;
            width: 100%; height: 60px;
            pointer-events: none;
            background:
                radial-gradient(ellipse at 10% 100%, rgba(255,255,255,0.15) 0%, transparent 40%),
                radial-gradient(ellipse at 30% 100%, rgba(255,255,255,0.1) 0%, transparent 35%),
                radial-gradient(ellipse at 50% 100%, rgba(255,255,255,0.12) 0%, transparent 45%),
                radial-gradient(ellipse at 70% 100%, rgba(255,255,255,0.1) 0%, transparent 30%),
                radial-gradient(ellipse at 90% 100%, rgba(255,255,255,0.08) 0%, transparent 40%);
        }
        #loginModal .login-card,
        #registerModal .login-card {
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 0 30px rgba(14,165,233,0.2);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
            position: relative;
            z-index: 20;
            border: 1px solid rgba(255,255,255,0.4);
            animation: ferryCardAppear 0.8s ease;
        }
        @keyframes ferryCardAppear {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #loginModal .login-header,
        #registerModal .login-header {
            background: linear-gradient(135deg, #075985 0%, #0c4a6e 100%);
            color: white;
            padding: 1.6rem 1.5rem;
            text-align: center;
            position: relative;
        }
        #loginModal .login-header .icon-ship,
        #registerModal .login-header .icon-ship {
            font-size: 2.6rem;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
        }
        #loginModal .login-header h3,
        #registerModal .login-header h3 {
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 0.3rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        #loginModal .login-header p,
        #registerModal .login-header p {
            opacity: 0.8;
            font-size: 0.9rem;
        }
        #loginModal .login-body,
        #registerModal .login-body {
            padding: 1.8rem;
        }
        #loginModal .input-group-text,
        #registerModal .input-group-text {
            background: white;
            border-right: none;
            color: #075985;
        }
        #loginModal .form-control,
        #registerModal .form-control {
            border-left: none;
            border-color: #cbd5e1;
        }
        #loginModal .form-control:focus,
        #registerModal .form-control:focus {
            border-color: #075985;
            box-shadow: 0 0 0 0.2rem rgba(7, 89, 133, 0.15);
        }
        #loginModal .btn-login,
        #registerModal .btn-login {
            background: linear-gradient(135deg, #075985, #0c4a6e);
            border: none;
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            border-radius: 10px;
            transition: all 0.3s;
            color: white;
            box-shadow: 0 8px 20px rgba(7, 89, 133, 0.4);
        }
        #loginModal .btn-login:hover,
        #registerModal .btn-login:hover {
            background: linear-gradient(135deg, #0c4a6e, #0a1628);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(7, 89, 133, 0.6);
        }
        #loginModal .btn-login:disabled,
        #registerModal .btn-login:disabled {
            opacity: 0.75;
            cursor: not-allowed;
            transform: none;
        }
        #loginModal .register-link,
        #registerModal .register-link {
            color: #075985;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        #loginModal .register-link:hover,
        #registerModal .register-link:hover {
            text-decoration: underline;
            color: #0a1628;
        }
        @media (max-width: 500px) {
            #loginModal .ferry-hull, #registerModal .ferry-hull { width: 160px; height: 40px; }
            #loginModal .ferry-body, #registerModal .ferry-body { width: 140px; height: 30px; }
            #loginModal .moon, #registerModal .moon { width: 40px; height: 40px; top: 20px; right: 20px; }
            #loginModal .ferry-modal-wrapper, #registerModal .ferry-modal-wrapper { min-height: 520px; }
            #loginModal .login-body, #registerModal .login-body { padding: 1.4rem 1.2rem; }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-ferizy sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_url ?>/">
            <i class="bi bi-ship me-2"></i>FerryTicket
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"></li>
                <li class="nav-item"></li>
                <li class="nav-item"></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <?php if (checkRole('admin')): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-speedometer2 me-1"></i> Admin Panel
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/index.php">Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/ports.php">Pelabuhan</a></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/ships.php">Kapal</a></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/routes.php">Rute</a></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/schedules.php">Jadwal</a></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/vehicle_groups.php">Jenis Kendaraan</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= $base_url ?>admin/reports.php">Laporan</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base_url ?>customer/history.php"><i class="bi bi-clock-history me-1"></i> Riwayat</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <span class="nav-link text-white">
                            <i class="bi bi-person-circle me-1"></i> <?= escape(getCurrentUser()['name'] ?? 'User') ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2" href="#" onclick="confirmLogout()">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm ms-2" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light btn-sm ms-2 text-primary" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="bi bi-person-plus me-1"></i> Daftar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Banner Bergambar -->
<div id="mainBanner" style="background: linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.2)), url('<?= $base_url ?>/assets/images/banner.png') center/cover no-repeat;
            min-height: 350px;
            margin-bottom: 1.5rem;
            border-radius: 0 0 15px 15px;">
</div>

<?php if (!isLoggedIn()): ?>

<!-- ================= MODAL LOGIN ================= -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ferry-modal-wrapper">
                <button type="button" class="login-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="stars">
                    <?php for ($i = 0; $i < 30; $i++): ?>
                        <div class="star" style="left: <?= rand(0, 100) ?>%; top: <?= rand(0, 80) ?>%; width: <?= rand(1, 3) ?>px; height: <?= rand(1, 3) ?>px; opacity: <?= rand(2, 6) / 10 ?>;"></div>
                    <?php endfor; ?>
                </div>
                <div class="moon"></div>
                <div class="seagulls">
                    <span class="seagull">~</span>
                    <span class="seagull">~</span>
                    <span class="seagull" style="font-size:1rem;">~</span>
                    <span class="seagull">~</span>
                </div>
                <div class="ferry-container">
                    <div class="ferry">
                        <div class="ferry-chimney" style="left: 40%; transform: translateX(-50%);"></div>
                        <div class="ferry-chimney" style="left: 60%; transform: translateX(-50%);"></div>
                        <div class="ferry-body">
                            <div class="ferry-window" style="left: 20px;"></div>
                            <div class="ferry-window" style="left: 40px;"></div>
                            <div class="ferry-window" style="left: 60px;"></div>
                            <div class="ferry-window" style="left: 80px;"></div>
                            <div class="ferry-window" style="left: 100px;"></div>
                            <div class="ferry-window" style="left: 120px;"></div>
                            <div class="ferry-window" style="left: 140px;"></div>
                            <div class="ferry-window" style="left: 160px;"></div>
                        </div>
                        <div class="ferry-hull"></div>
                    </div>
                </div>
                <div class="waves-static"></div>

                <div class="login-card">
                    <div class="login-header">
                        <i class="bi bi-ship icon-ship"></i>
                        <h3>FerryTicket</h3>
                        <p>Jelajahi Nusantara dengan Mudah</p>
                    </div>
                    <div class="login-body">
                        <div id="loginError" class="alert alert-danger rounded-3 d-flex align-items-center mb-3 d-none" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span id="loginErrorText"></span>
                        </div>

                        <form id="loginForm" method="post">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">EMAIL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-secondary">PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <span class="text-secondary small">Belum punya akun?</span>
                            <a href="#" class="register-link" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal"> Daftar Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL REGISTER ================= -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="ferry-modal-wrapper">
                <button type="button" class="login-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="stars">
                    <?php for ($i = 0; $i < 30; $i++): ?>
                        <div class="star" style="left: <?= rand(0, 100) ?>%; top: <?= rand(0, 80) ?>%; width: <?= rand(1, 3) ?>px; height: <?= rand(1, 3) ?>px; opacity: <?= rand(2, 6) / 10 ?>;"></div>
                    <?php endfor; ?>
                </div>
                <div class="moon"></div>
                <div class="seagulls">
                    <span class="seagull">~</span>
                    <span class="seagull">~</span>
                    <span class="seagull" style="font-size:1rem;">~</span>
                    <span class="seagull">~</span>
                </div>
                <div class="ferry-container">
                    <div class="ferry">
                        <div class="ferry-chimney" style="left: 40%; transform: translateX(-50%);"></div>
                        <div class="ferry-chimney" style="left: 60%; transform: translateX(-50%);"></div>
                        <div class="ferry-body">
                            <div class="ferry-window" style="left: 20px;"></div>
                            <div class="ferry-window" style="left: 40px;"></div>
                            <div class="ferry-window" style="left: 60px;"></div>
                            <div class="ferry-window" style="left: 80px;"></div>
                            <div class="ferry-window" style="left: 100px;"></div>
                            <div class="ferry-window" style="left: 120px;"></div>
                            <div class="ferry-window" style="left: 140px;"></div>
                            <div class="ferry-window" style="left: 160px;"></div>
                        </div>
                        <div class="ferry-hull"></div>
                    </div>
                </div>
                <div class="waves-static"></div>

                <div class="login-card">
                    <div class="login-header">
                        <i class="bi bi-person-plus icon-ship"></i>
                        <h3>Daftar Akun</h3>
                        <p>Bergabung dengan FerryTicket</p>
                    </div>
                    <div class="login-body">
                        <div id="registerError" class="alert alert-danger rounded-3 d-flex align-items-center mb-3 d-none" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span id="registerErrorText"></span>
                        </div>

                        <form id="registerForm" method="post">
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">NAMA LENGKAP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">EMAIL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary">PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-semibold text-secondary">KONFIRMASI PASSWORD</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                    <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-person-plus me-2"></i>Daftar
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <span class="text-secondary small">Sudah punya akun?</span>
                            <a href="#" class="register-link" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal"> Masuk</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<!-- Container utama -->
<div class="container mt-4">

<!-- Script global -->
<script>
function confirmLogout() {
    Swal.fire({
        title: 'Yakin ingin keluar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, keluar',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= $base_url ?>/logout.php';
        }
    });
}

<?php if (!isLoggedIn()): ?>
document.addEventListener('DOMContentLoaded', function() {

    // ===== LOGIN AJAX =====
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const btn = form.querySelector('button[type="submit"]');
            const errorDiv = document.getElementById('loginError');
            const errorText = document.getElementById('loginErrorText');
            const originalHtml = btn.innerHTML;

            errorDiv.classList.add('d-none');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

            fetch('<?= $base_url ?>/ajax_login.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Berhasil! Mengalihkan...';
                    if (data.redirect) {
                        window.location.href = '<?= $base_url ?>' + data.redirect;
                    } else {
                        window.location.reload();
                    }
                } else {
                    errorText.textContent = data.message || 'Login gagal.';
                    errorDiv.classList.remove('d-none');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            })
            .catch(err => {
                errorText.textContent = 'Terjadi kesalahan jaringan.';
                errorDiv.classList.remove('d-none');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });
    }

    // ===== REGISTER AJAX =====
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const btn = form.querySelector('button[type="submit"]');
            const errorDiv = document.getElementById('registerError');
            const errorText = document.getElementById('registerErrorText');
            const originalHtml = btn.innerHTML;

            errorDiv.classList.add('d-none');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memproses...';

            fetch('<?= $base_url ?>/ajax_register.php', {
                method: 'POST',
                body: new FormData(form)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    errorDiv.className = 'alert alert-success rounded-3 d-flex align-items-center mb-3';
                    errorText.textContent = data.message || 'Registrasi berhasil.';
                    errorDiv.classList.remove('d-none');
                    btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Berhasil! Mengalihkan...';
                    setTimeout(() => {
                        window.location.href = '<?= $base_url ?>' + (data.redirect || '/index.php');
                    }, 1200);
                } else {
                    errorDiv.className = 'alert alert-danger rounded-3 d-flex align-items-center mb-3';
                    errorText.textContent = data.message || 'Registrasi gagal.';
                    errorDiv.classList.remove('d-none');
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            })
            .catch(err => {
                errorDiv.className = 'alert alert-danger rounded-3 d-flex align-items-center mb-3';
                errorText.textContent = 'Terjadi kesalahan jaringan.';
                errorDiv.classList.remove('d-none');
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        });
    }
});
<?php endif; ?>
</script>