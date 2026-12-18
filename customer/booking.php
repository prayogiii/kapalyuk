<?php
require_once '../includes/auth.php';
requireLogin();
require_once '../includes/vehicle_groups.php';   // getVehiclePrice() dll.

if (!isset($_GET['schedule_id']) || !isset($_GET['pax'])) {
    redirect('/index.php');
}

$schedule_id = $_GET['schedule_id'];
$pax = max(1, (int)$_GET['pax']);
$vehicle_group = intval($_GET['vehicle_group'] ?? 0);

// Ambil kategori penumpang untuk informasi
$adult   = intval($_GET['adult'] ?? 0);
$elderly = intval($_GET['elderly'] ?? 0);
$child   = intval($_GET['child'] ?? 0);
$infant  = intval($_GET['infant'] ?? 0);

// Ambil data jadwal
$stmt = $pdo->prepare("SELECT s.*, r.origin_port_id, r.destination_port_id, 
                       po.name AS origin, pd.name AS destination, 
                       sh.name AS ship_name, s.base_price
                FROM schedules s
                JOIN routes r ON s.route_id = r.id
                JOIN ports po ON r.origin_port_id = po.id
                JOIN ports pd ON r.destination_port_id = pd.id
                JOIN ships sh ON s.ship_id = sh.id
                WHERE s.id = ?");
$stmt->execute([$schedule_id]);
$schedule = $stmt->fetch();

if (!$schedule) {
    die("Jadwal tidak ditemukan.");
}

// Ambil info kendaraan jika ada
$vehicle = null;
$vehicle_price = 0;
if ($vehicle_group > 0) {
    $vehicle = getVehicleGroup($vehicle_group);
    if ($vehicle) {
        $vehicle_price = getVehiclePrice($vehicle_group, $schedule['service_class'] ?? 'reguler');
    } else {
        die("Golongan kendaraan tidak valid.");
    }
}

// Proses form booking
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi plat jika ada kendaraan
    if ($vehicle && empty($_POST['plate_number'])) {
        die("Plat nomor kendaraan harus diisi.");
    }

    // Validasi data penumpang
    $passenger_names = $_POST['passenger_name'] ?? [];
    $passenger_ids   = $_POST['passenger_id'] ?? [];
    $passenger_ages  = $_POST['passenger_age'] ?? [];

    if (count($passenger_names) != $pax || count($passenger_ids) != $pax || count($passenger_ages) != $pax) {
        die("Data penumpang tidak lengkap.");
    }

    for ($i = 0; $i < $pax; $i++) {
        if (empty(trim($passenger_names[$i])) || empty(trim($passenger_ids[$i]))) {
            die("Nama dan nomor identitas penumpang harus diisi.");
        }
        $age = intval($passenger_ages[$i]);
        if ($age < 0) {
            die("Umur penumpang tidak boleh negatif.");
        }
    }

    // Hitung total
    $total = $schedule['base_price'] * $pax + $vehicle_price;

    // Generate kode booking
    $booking_code = 'BOOK' . strtoupper(uniqid());
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("INSERT INTO bookings (booking_code, user_id, schedule_id, total_price, payment_status) VALUES (?, ?, ?, ?, 'unpaid')");
        $stmt->execute([$booking_code, $_SESSION['user_id'], $schedule_id, $total]);
        $booking_id = $pdo->lastInsertId();

        // Simpan penumpang
        $passStmt = $pdo->prepare("INSERT INTO passengers (booking_id, full_name, id_number, age) VALUES (?, ?, ?, ?)");
        for ($i = 0; $i < $pax; $i++) {
            $name  = trim($passenger_names[$i]);
            $idnum = trim($passenger_ids[$i]);
            $age   = intval($passenger_ages[$i]);
            $passStmt->execute([$booking_id, $name, $idnum, $age]);
        }

        // Simpan kendaraan jika ada
        if ($vehicle) {
            $plate = trim($_POST['plate_number']);
            $vehStmt = $pdo->prepare("INSERT INTO booking_vehicles (booking_id, vehicle_type_id, plate_number, price) VALUES (?, ?, ?, ?)");
            $vehStmt->execute([$booking_id, $vehicle_group, $plate, $vehicle_price]);
        }

        $pdo->commit();

        // Set session untuk SweetAlert di halaman pembayaran
        $_SESSION['booking_success'] = true;
        $_SESSION['booking_id'] = $booking_id;

        redirect('/customer/payment.php?booking_id=' . $booking_id);
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Gagal booking: " . $e->getMessage());
    }
}
?>
<?php include '../includes/header.php'; ?>

<style>
    /* Animasi transisi untuk card dan tombol */
    .card, .btn {
        transition: all 0.3s ease;
    }
    .card:hover {
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
</style>

<h2>Booking Tiket</h2>

<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <h5><?= escape($schedule['origin']) ?> <i class="bi bi-arrow-right"></i> <?= escape($schedule['destination']) ?></h5>
        <p class="mb-1"><strong>Kapal:</strong> <?= escape($schedule['ship_name']) ?></p>
        <p class="mb-1"><strong>Berangkat:</strong> <?= date('d M Y H:i', strtotime($schedule['departure_time'])) ?></p>
        <?php if (!empty($schedule['service_class'])): ?>
            <p class="mb-1"><strong>Kelas:</strong> <?= strtoupper($schedule['service_class']) ?></p>
        <?php endif; ?>
        <p class="mb-1"><strong>Harga per orang:</strong> Rp <?= number_format($schedule['base_price'], 0, ',', '.') ?></p>
    </div>
</div>

<?php if ($adult + $elderly + $child + $infant > 0): ?>
<div class="alert alert-light border">
    <strong>Rincian Penumpang:</strong><br>
    <?php if ($adult > 0): ?><i class="bi bi-person-fill me-1"></i> Dewasa: <?= $adult ?> orang<br><?php endif; ?>
    <?php if ($elderly > 0): ?><i class="bi bi-person-fill me-1"></i> Lansia: <?= $elderly ?> orang<br><?php endif; ?>
    <?php if ($child > 0): ?><i class="bi bi-person-fill me-1"></i> Anak: <?= $child ?> orang<br><?php endif; ?>
    <?php if ($infant > 0): ?><i class="bi bi-person-fill me-1"></i> Bayi: <?= $infant ?> orang<br><?php endif; ?>
</div>
<?php endif; ?>

<?php if ($vehicle): ?>
<div class="alert alert-info">
    <strong>Kendaraan:</strong> <?= escape($vehicle['name']) ?> - <?= escape($vehicle['description']) ?><br>
    <strong>Biaya Kendaraan:</strong> Rp <?= number_format($vehicle_price, 0, ',', '.') ?>
</div>
<?php endif; ?>

<form method="post" id="bookingForm">
    <h4>Data Penumpang (<?= $pax ?> orang)</h4>
    <?php for ($i = 0; $i < $pax; $i++): ?>
    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <h5>Penumpang <?= $i + 1 ?></h5>
            <div class="row">
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="passenger_name[]" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="col-12 col-md-4 mb-2">
                    <label class="form-label">No. Identitas (KTP/SIM)</label>
                    <input type="text" name="passenger_id[]" class="form-control" placeholder="No. KTP/SIM" required>
                </div>
                <div class="col-12 col-md-2 mb-2">
                    <label class="form-label">Umur</label>
                    <input type="number" name="passenger_age[]" class="form-control" placeholder="Umur" min="0" value="0" required>
                </div>
            </div>
        </div>
    </div>
    <?php endfor; ?>

    <?php if ($vehicle): ?>
    <h4>Data Kendaraan</h4>
    <div class="mb-3">
        <label class="form-label">Plat Nomor</label>
        <input type="text" name="plate_number" class="form-control" placeholder="Masukkan plat nomor" required>
    </div>
    <?php endif; ?>

    <div class="mb-3 p-3 bg-light rounded">
        <h5>Total Pembayaran: <span class="text-primary">Rp <?= number_format($schedule['base_price'] * $pax + $vehicle_price, 0, ',', '.') ?></span></h5>
        <input type="hidden" name="total" value="<?= $schedule['base_price'] * $pax + $vehicle_price ?>">
    </div>

    <div class="d-flex justify-content-between">
        <a href="/index.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success" id="btnBooking">Lanjut ke Pembayaran</button>
    </div>
</form>

<!-- Loading state script -->
<script>
document.getElementById('bookingForm').addEventListener('submit', function() {
    const btn = document.getElementById('btnBooking');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Menyimpan...';
    btn.disabled = true;
});
</script>

<?php include '../includes/footer.php'; ?>