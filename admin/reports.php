<?php
require_once '../includes/auth.php';
requireAdmin();

// --- Filter tanggal ---
$startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$endDate   = $_GET['end_date']   ?? date('Y-m-d');

// Penjualan harian
$stmt = $pdo->prepare("
    SELECT DATE(booking_date) AS tanggal, COUNT(*) AS jumlah_tiket, SUM(total_price) AS pendapatan
    FROM bookings 
    WHERE payment_status = 'paid' 
      AND DATE(booking_date) BETWEEN ? AND ?
    GROUP BY DATE(booking_date)
    ORDER BY tanggal DESC
");
$stmt->execute([$startDate, $endDate]);
$sales = $stmt->fetchAll();

$totalTiket = array_sum(array_column($sales, 'jumlah_tiket'));
$totalPendapatan = array_sum(array_column($sales, 'pendapatan'));
$avgPendapatan = $totalTiket > 0 ? $totalPendapatan / $totalTiket : 0;

// Manifest
$schedules = $pdo->query("SELECT id, departure_time FROM schedules WHERE status != 'cancelled' ORDER BY departure_time")->fetchAll();
$manifest = [];
$selectedSchedule = null;
if (isset($_GET['schedule_id'])) {
    $schedId = $_GET['schedule_id'];
    $stmt = $pdo->prepare("
        SELECT p.full_name, p.id_number, b.booking_code 
        FROM passengers p 
        JOIN bookings b ON p.booking_id = b.id 
        WHERE b.schedule_id = ? AND b.payment_status = 'paid'
        ORDER BY b.booking_code
    ");
    $stmt->execute([$schedId]);
    $manifest = $stmt->fetchAll();

    $scStmt = $pdo->prepare("SELECT s.*, po.name AS origin, pd.name AS destination, sh.name AS ship_name
                             FROM schedules s
                             JOIN routes r ON s.route_id = r.id
                             JOIN ports po ON r.origin_port_id = po.id
                             JOIN ports pd ON r.destination_port_id = pd.id
                             JOIN ships sh ON s.ship_id = sh.id
                             WHERE s.id = ?");
    $scStmt->execute([$schedId]);
    $selectedSchedule = $scStmt->fetch();
}
?>
<?php include '../includes/header.php'; ?>

<style>
    .filter-card {
        background: #fff;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        margin-bottom: 2rem;
    }
    .stat-box {
        border-radius: 12px;
        padding: 1.2rem;
        color: white;
        margin-bottom: 1rem;
    }
    .card-report {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    .table thead { background: #f8f9fa; }

    .print-only { display: none; }

    @media print {
        .no-print, .navbar, .footer, .btn, form, .filter-card, .preview-area {
            display: none !important;
        }
        .print-only {
            display: block;
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0.5cm;
        }
        .print-only * { visibility: visible; }
        .table thead {
            background: #e9ecef !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page { size: A4; margin: 1.5cm; }
    }
</style>

<!-- Tombol Cetak -->
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h4 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Laporan</h4>
    <button id="btnPrint" class="btn btn-primary"><i class="bi bi-printer me-1"></i> Cetak Laporan</button>
</div>

<!-- Filter -->
<div class="filter-card no-print">
    <form method="get" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="<?= $startDate ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="<?= $endDate ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
        </div>
        <div class="col-md-2">
            <a href="reports.php" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
    </form>

    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-4">
            <select name="schedule_id" class="form-select">
                <option value="">Pilih Jadwal untuk Manifest</option>
                <?php foreach ($schedules as $sc): ?>
                    <option value="<?= $sc['id'] ?>" <?= ($_GET['schedule_id']??'')==$sc['id']?'selected':'' ?>>
                        <?= date('d M Y H:i', strtotime($sc['departure_time'])) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i>Manifest</button>
        </div>
        <input type="hidden" name="start_date" value="<?= $startDate ?>">
        <input type="hidden" name="end_date" value="<?= $endDate ?>">
    </form>
</div>

<!-- PRATINJAU DI LAYAR -->
<div class="preview-area">
    <div class="row mb-4">
        <div class="col-md-4"><div class="stat-box bg-primary"><small class="text-white-50">TOTAL TIKET</small><h3 class="mb-0"><?= $totalTiket ?></h3></div></div>
        <div class="col-md-4"><div class="stat-box bg-success"><small class="text-white-50">TOTAL PENDAPATAN</small><h3 class="mb-0">Rp <?= number_format($totalPendapatan,0,',','.') ?></h3></div></div>
        <div class="col-md-4"><div class="stat-box bg-info"><small class="text-white-50">RATA-RATA / TIKET</small><h3 class="mb-0">Rp <?= number_format($avgPendapatan,0,',','.') ?></h3></div></div>
    </div>

    <div class="card card-report">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Penjualan Harian</h5>
            <small class="text-muted">Periode: <?= date('d M Y', strtotime($startDate)) ?> – <?= date('d M Y', strtotime($endDate)) ?></small>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead><tr><th>Tanggal</th><th>Jumlah Tiket</th><th>Pendapatan</th></tr></thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                    <tr><td colspan="3" class="text-center py-4 text-muted">Belum ada penjualan.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($sales as $s): ?>
                    <tr><td><?= date('d M Y', strtotime($s['tanggal'])) ?></td><td><?= $s['jumlah_tiket'] ?></td><td>Rp <?= number_format($s['pendapatan'],0,',','.') ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!empty($sales)): ?>
                    <tr class="fw-bold bg-light"><td>TOTAL</td><td><?= $totalTiket ?></td><td>Rp <?= number_format($totalPendapatan,0,',','.') ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($manifest) && $selectedSchedule): ?>
    <div class="card card-report">
        <div class="card-header bg-white border-0">
            <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Manifest Penumpang</h5>
            <small class="text-muted"><?= date('d M Y H:i', strtotime($selectedSchedule['departure_time'])) ?> | <?= escape($selectedSchedule['origin']) ?> → <?= escape($selectedSchedule['destination']) ?> | <?= escape($selectedSchedule['ship_name']) ?></small>
        </div>
        <div class="card-body">
            <table class="table table-hover mb-0">
                <thead><tr><th>Nama Penumpang</th><th>No. Identitas</th><th>Kode Booking</th></tr></thead>
                <tbody>
                    <?php foreach ($manifest as $m): ?>
                    <tr><td><?= escape($m['full_name']) ?></td><td><?= escape($m['id_number']) ?></td><td><span class="badge bg-secondary"><?= escape($m['booking_code']) ?></span></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- AREA CETAK PROFESIONAL -->
<div class="print-only">
    <div style="text-align:center; margin-bottom:0.6cm; border-bottom:2px solid #0d6efd; padding-bottom:0.3cm;">
        <h2 style="margin:0; font-size:18pt; font-weight:700;">FERRYTICKET</h2>
        <p style="margin:2px 0; font-size:10pt;">Jln. Pelabuhan Raya No. 1, Jakarta | Telp: (021) 12345678</p>
        <p style="margin:2px 0; font-size:10pt;">Email: info@ferryticket.com | Website: www.ferryticket.com</p>
    </div>

    <div style="page-break-after: always;">
        <div style="padding:0.4cm;">
            <h5 style="font-size:14pt; margin-bottom:0.2cm;">LAPORAN PENJUALAN TIKET</h5>
            <p style="font-size:10pt; margin-bottom:0.4cm;">Periode: <?= date('d M Y', strtotime($startDate)) ?> – <?= date('d M Y', strtotime($endDate)) ?></p>

            <table style="width:100%; margin-bottom:0.4cm; font-size:10pt; border-collapse:collapse;">
                <tr>
                    <td style="width:33%; padding:0.2cm; background:#0d6efd; color:white; font-weight:bold;">Total Tiket</td>
                    <td style="width:33%; padding:0.2cm; background:#198754; color:white; font-weight:bold;">Total Pendapatan</td>
                    <td style="width:33%; padding:0.2cm; background:#0dcaf0; color:white; font-weight:bold;">Rata-rata / Tiket</td>
                </tr>
                <tr>
                    <td style="padding:0.2cm; border:1px solid #ddd;"><?= $totalTiket ?> tiket</td>
                    <td style="padding:0.2cm; border:1px solid #ddd;">Rp <?= number_format($totalPendapatan,0,',','.') ?></td>
                    <td style="padding:0.2cm; border:1px solid #ddd;">Rp <?= number_format($avgPendapatan,0,',','.') ?></td>
                </tr>
            </table>

            <table style="width:100%; border-collapse:collapse; font-size:10pt;">
                <thead><tr style="background:#e9ecef;"><th style="padding:0.2cm; border:1px solid #ccc;">No</th><th style="padding:0.2cm; border:1px solid #ccc;">Tanggal</th><th style="padding:0.2cm; border:1px solid #ccc;">Jumlah Tiket</th><th style="padding:0.2cm; border:1px solid #ccc;">Pendapatan</th></tr></thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                    <tr><td colspan="4" style="text-align:center; padding:0.3cm;">Belum ada penjualan.</td></tr>
                    <?php endif; ?>
                    <?php $no = 1; foreach ($sales as $s): ?>
                    <tr><td style="padding:0.15cm; border:1px solid #ddd;"><?= $no++ ?></td><td style="padding:0.15cm; border:1px solid #ddd;"><?= date('d M Y', strtotime($s['tanggal'])) ?></td><td style="padding:0.15cm; border:1px solid #ddd;"><?= $s['jumlah_tiket'] ?></td><td style="padding:0.15cm; border:1px solid #ddd;">Rp <?= number_format($s['pendapatan'],0,',','.') ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!empty($sales)): ?>
                    <tr style="font-weight:bold; background:#f8f9fa;"><td colspan="2" style="padding:0.2cm; border:1px solid #ccc;">TOTAL</td><td style="padding:0.2cm; border:1px solid #ccc;"><?= $totalTiket ?></td><td style="padding:0.2cm; border:1px solid #ccc;">Rp <?= number_format($totalPendapatan,0,',','.') ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php if (!empty($manifest) && $selectedSchedule): ?>
    <div>
        <div style="padding:0.4cm;">
            <h5 style="font-size:14pt; margin-bottom:0.2cm;">MANIFEST PENUMPANG</h5>
            <p style="font-size:10pt; margin-bottom:0.3cm;">Jadwal: <?= date('d M Y H:i', strtotime($selectedSchedule['departure_time'])) ?> | Rute: <?= escape($selectedSchedule['origin']) ?> → <?= escape($selectedSchedule['destination']) ?> | Kapal: <?= escape($selectedSchedule['ship_name']) ?></p>
            <table style="width:100%; border-collapse:collapse; font-size:10pt;">
                <thead><tr style="background:#e9ecef;"><th style="padding:0.2cm; border:1px solid #ccc;">No</th><th style="padding:0.2cm; border:1px solid #ccc;">Nama Penumpang</th><th style="padding:0.2cm; border:1px solid #ccc;">No. Identitas</th><th style="padding:0.2cm; border:1px solid #ccc;">Kode Booking</th></tr></thead>
                <tbody>
                    <?php $no = 1; foreach ($manifest as $m): ?>
                    <tr><td style="padding:0.15cm; border:1px solid #ddd;"><?= $no++ ?></td><td style="padding:0.15cm; border:1px solid #ddd;"><?= escape($m['full_name']) ?></td><td style="padding:0.15cm; border:1px solid #ddd;"><?= escape($m['id_number']) ?></td><td style="padding:0.15cm; border:1px solid #ddd;"><?= escape($m['booking_code']) ?></td></tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:bold; background:#f8f9fa;"><td colspan="4" style="padding:0.2cm; border:1px solid #ccc;">Total Penumpang: <?= count($manifest) ?> orang</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top:1cm; font-size:10pt;">
        <table style="width:100%; border:none;"><tr><td style="width:60%;"></td><td style="text-align:center;"><p style="margin-bottom:1cm;">Jakarta, <?= date('d M Y') ?></p><p style="margin-top:0.5cm;">(_______________________)</p><p>Admin</p></td></tr></table>
        <p id="printDateTime" style="text-align:center; font-size:9pt; color:#666; margin-top:0.5cm;"></p>
    </div>
</div>

<script>
(function() {
    function updatePrintTime() {
        const now = new Date();
        const day = String(now.getDate()).padStart(2, '0');
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        const month = months[now.getMonth()];
        const year = now.getFullYear();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const formatted = day + ' ' + month + ' ' + year + ' ' + hours + ':' + minutes + ' WIB';
        const el = document.getElementById('printDateTime');
        if (el) el.textContent = 'Dicetak pada: ' + formatted;
    }

    const printBtn = document.getElementById('btnPrint');
    if (printBtn) {
        printBtn.addEventListener('click', function() {
            updatePrintTime();
            window.print();
        });
    }
})();
</script>

<?php include '../includes/footer.php'; ?>