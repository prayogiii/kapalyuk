<?php
require_once '../includes/auth.php';
requireLogin();

// Jika tidak ada booking_id, kembali ke halaman utama
if (!isset($_GET['booking_id'])) {
    redirect('/index.php');
}

$booking_id = $_GET['booking_id'];
$stmt = $pdo->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
$stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $stmt->fetch();

if (!$booking) {
    die("Booking tidak ditemukan.");
}

// Jika sudah dibayar, langsung ke e-ticket
if ($booking['payment_status'] === 'paid') {
    redirect('/customer/ticket.php?booking_id=' . $booking_id);
}

// Proses pembayaran (simulasi)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay'])) {
    $stmt = $pdo->prepare("UPDATE bookings SET payment_status = 'paid' WHERE id = ?");
    $stmt->execute([$booking_id]);

    // Set session untuk toast sukses di halaman tiket
    $_SESSION['payment_success'] = true;

    redirect('/customer/ticket.php?booking_id=' . $booking_id);
}

// Cek apakah ada session booking_success dari halaman booking
$showBookingToast = isset($_SESSION['booking_success']);
if ($showBookingToast) {
    unset($_SESSION['booking_success']);
}
?>
<?php include '../includes/header.php'; ?>

<style>
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
</style>

<h2>Pembayaran</h2>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p><strong>Kode Booking:</strong> <?= escape($booking['booking_code']) ?></p>
        <p><strong>Total Tagihan:</strong> <span class="text-primary fs-4">Rp <?= number_format($booking['total_price'],0,',','.') ?></span></p>
        <p><strong>Status:</strong> <span class="badge bg-warning"><?= $booking['payment_status'] ?></span></p>
    </div>
</div>

<?php if ($booking['payment_status'] === 'unpaid'): ?>
<form method="post" id="paymentForm">
    <button type="submit" name="pay" class="btn btn-success btn-lg" id="btnPay">
        <i class="bi bi-credit-card me-1"></i>Bayar Sekarang (Simulasi)
    </button>
</form>
<?php endif; ?>

<!-- SweetAlert2 Toast untuk Booking Berhasil -->
<?php if ($showBookingToast): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: 'Booking Berhasil!',
        text: 'Silakan selesaikan pembayaran.',
        timer: 2500,
        showConfirmButton: false
    });
});
</script>
<?php endif; ?>

<!-- Loading state script (perbaikan) -->
<script>
(function() {
    const form = document.getElementById('paymentForm');
    if (!form) return; // form hanya ada jika status unpaid
    form.addEventListener('submit', function() {
        const btn = document.getElementById('btnPay');
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses...';
        btn.style.pointerEvents = 'none';  // mencegah klik ganda, tapi name="pay" tetap terkirim
        btn.style.opacity = '0.8';         // indikator visual
    });
})();
</script>

<?php include '../includes/footer.php'; ?>