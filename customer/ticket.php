<?php
require_once '../includes/auth.php';
requireLogin();
// 🔧 Atur zona waktu ke Indonesia (WIB)
date_default_timezone_set('Asia/Jakarta');

if (!isset($_GET['booking_id'])) redirect('index.php');

$booking_id = $_GET['booking_id'];
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();
if (!$booking || $booking['payment_status'] != 'paid') redirect('payment.php?booking_id='.$booking_id);

// Ambil detail jadwal
$schedule = $pdo->prepare("SELECT s.*, po.name AS origin, pd.name AS destination, sh.name AS ship_name
    FROM schedules s
    JOIN routes r ON s.route_id = r.id
    JOIN ports po ON r.origin_port_id = po.id
    JOIN ports pd ON r.destination_port_id = pd.id
    JOIN ships sh ON s.ship_id = sh.id
    WHERE s.id = ?");
$schedule->execute([$booking['schedule_id']]);
$schedule = $schedule->fetch();

// Ambil penumpang
$passengers = $pdo->prepare("SELECT * FROM passengers WHERE booking_id = ?");
$passengers->execute([$booking_id]);
$passengers = $passengers->fetchAll();

// Ambil kendaraan
$vehicles = $pdo->prepare("SELECT bv.*, vt.name AS vehicle_type FROM booking_vehicles bv JOIN vehicle_types vt ON bv.vehicle_type_id = vt.id WHERE booking_id = ?");
$vehicles->execute([$booking_id]);
$vehicles = $vehicles->fetchAll();

// QR Code
$qrCodeUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&color=000000&bgcolor=FFFFFF&data=" . urlencode($booking['booking_code']);
?>
<?php include '../includes/header.php'; ?>

<style>
    /* ========== STYLE UNTUK LAYAR ========== */
    .ticket-wrapper {
        max-width: 800px;
        margin: 20px auto;
        background: #fff;
        border: 2px solid #1a5276;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .ticket-header {
        background: linear-gradient(135deg, #1a5276, #2980b9);
        color: #fff;
        padding: 20px;
        text-align: center;
    }

    .ticket-header h2 {
        margin: 0;
        font-size: 24px;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .ticket-header .ticket-subtitle {
        font-size: 12px;
        opacity: 0.9;
        margin-top: 5px;
    }

    .ticket-body {
        padding: 20px;
    }

    .ticket-route {
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        color: #1a5276;
        margin-bottom: 15px;
        padding: 10px;
        background: #eaf2f8;
        border-radius: 8px;
    }

    .ticket-route .arrow {
        margin: 0 15px;
        color: #2980b9;
    }

    .ticket-info-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .ticket-info-item {
        flex: 1;
        min-width: 150px;
        padding: 10px;
        border: 1px solid #d5dbdb;
        border-radius: 6px;
        margin: 5px;
        text-align: center;
    }

    .ticket-info-item .label {
        font-size: 11px;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .ticket-info-item .value {
        font-size: 16px;
        font-weight: bold;
        color: #2c3e50;
        margin-top: 3px;
    }

    .ticket-qr {
        text-align: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 15px;
    }

    .ticket-qr img {
        border: 3px solid #1a5276;
        border-radius: 8px;
        padding: 5px;
        background: #fff;
    }

    .ticket-qr .booking-code {
        font-size: 20px;
        font-weight: bold;
        color: #1a5276;
        letter-spacing: 3px;
        margin-top: 10px;
    }

    .ticket-section-title {
        font-size: 14px;
        font-weight: bold;
        color: #1a5276;
        border-bottom: 2px solid #1a5276;
        padding-bottom: 5px;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .ticket-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
    }

    .ticket-table th {
        background: #1a5276;
        color: #fff;
        padding: 8px 10px;
        font-size: 13px;
        text-align: left;
    }

    .ticket-table td {
        padding: 8px 10px;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    .ticket-table tr:nth-child(even) td {
        background: #f8f9fa;
    }

    .ticket-total {
        text-align: right;
        font-size: 18px;
        font-weight: bold;
        color: #1a5276;
        padding: 10px;
        background: #eaf2f8;
        border-radius: 8px;
        margin-top: 10px;
    }

    .ticket-footer {
        text-align: center;
        padding: 15px;
        font-size: 11px;
        color: #7f8c8d;
        border-top: 1px solid #ddd;
    }

    .no-print {
        text-align: center;
        margin: 20px 0;
    }

    .no-print button {
        background: #1a5276;
        color: #fff;
        border: none;
        padding: 12px 30px;
        font-size: 16px;
        border-radius: 6px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .no-print button:hover {
        background: #2980b9;
    }

    /* ========== STYLE UNTUK PRINT ========== */
    @media print {
        body * {
            visibility: hidden;
        }
        .ticket-wrapper, .ticket-wrapper * {
            visibility: visible;
        }
        .ticket-wrapper {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 100%;
            margin: 0;
            border: none;
            border-radius: 0;
            box-shadow: none;
            page-break-after: avoid;
        }
        .no-print {
            display: none !important;
        }
        .ticket-header {
            background: #1a5276 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .ticket-table th {
            background: #1a5276 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .ticket-route {
            background: #eaf2f8 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .ticket-total {
            background: #eaf2f8 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page {
            size: A4;
            margin: 10mm;
        }
    }
</style>

<div class="ticket-wrapper">
    <!-- HEADER TIKET -->
    <div class="ticket-header">
        <h2>🛳️ E-Ticket Ferry</h2>
        <div class="ticket-subtitle">Tiket Perjalanan Resmi - Harap Dibawa Saat Boarding</div>
    </div>

    <!-- BODY TIKET -->
    <div class="ticket-body">
        <!-- RUTE -->
        <div class="ticket-route">
            <?= escape($schedule['origin']) ?>
            <span class="arrow">➡️</span>
            <?= escape($schedule['destination']) ?>
        </div>

        <!-- INFO UTAMA -->
        <div class="ticket-info-row">
            <div class="ticket-info-item">
                <div class="label">Kode Booking</div>
                <div class="value" style="letter-spacing: 2px;"><?= escape($booking['booking_code']) ?></div>
            </div>
            <div class="ticket-info-item">
                <div class="label">Kapal</div>
                <div class="value"><?= escape($schedule['ship_name']) ?></div>
            </div>
            <div class="ticket-info-item">
                <div class="label">Tanggal Berangkat</div>
                <div class="value"><?= date('d M Y', strtotime($schedule['departure_time'])) ?></div>
            </div>
        </div>

        <div class="ticket-info-row">
            <div class="ticket-info-item">
                <div class="label">Jam Berangkat</div>
                <div class="value"><?= date('H:i', strtotime($schedule['departure_time'])) ?> WIB</div>
            </div>
            <div class="ticket-info-item">
                <div class="label">Estimasi Tiba</div>
                <div class="value"><?= date('H:i', strtotime($schedule['arrival_time'])) ?> WIB</div>
            </div>
            <div class="ticket-info-item">
                <div class="label">Jumlah Penumpang</div>
                <div class="value"><?= count($passengers) ?> Orang</div>
            </div>
        </div>

        <!-- QR CODE -->
        <div class="ticket-qr">
            <img src="<?= $qrCodeUrl ?>" alt="QR Code" width="150" height="150">
            <div class="booking-code"><?= escape($booking['booking_code']) ?></div>
            <small style="color: #7f8c8d;">Scan QR Code ini saat check-in</small>
        </div>

        <!-- DAFTAR PENUMPANG -->
        <div class="ticket-section-title">👤 Daftar Penumpang</div>
        <table class="ticket-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>No. Identitas</th>
                    <th>Usia</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($passengers as $p): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= escape($p['full_name']) ?></td>
                    <td><?= escape($p['id_number']) ?></td>
                    <td><?= $p['age'] ?> th</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- DAFTAR KENDARAAN (JIKA ADA) -->
        <?php if (!empty($vehicles)): ?>
        <div class="ticket-section-title">🚗 Kendaraan</div>
        <table class="ticket-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tipe Kendaraan</th>
                    <th>Plat Nomor</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($vehicles as $v): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= escape($v['vehicle_type']) ?></td>
                    <td><?= escape($v['plate_number']) ?></td>
                    <td>Rp <?= number_format($v['price'],0,',','.') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <!-- TOTAL -->
        <div class="ticket-total">
            Total Dibayar: Rp <?= number_format($booking['total_price'],0,',','.') ?>
        </div>

        <!-- FOOTER -->
        <div class="ticket-footer">
            <p>⚠️ Harap tiba di pelabuhan minimal 1 jam sebelum keberangkatan.</p>
            <p>Tiket ini berlaku untuk tanggal dan jam yang tertera. Tidak dapat dipindahtangankan.</p>
            <p>Dicetak pada: <?= date('d M Y H:i:s') ?></p>
        </div>
    </div>
</div>

<!-- TOMBOL CETAK (TIDAK MUNCUL SAAT PRINT) -->
<div class="no-print">
    <button onclick="window.print()">🖨️ Cetak Tiket</button>
    <br><br>
    <a href="my-bookings.php" style="color: #1a5276;">← Kembali ke Daftar Booking</a>
</div>

<?php include '../includes/footer.php'; ?>