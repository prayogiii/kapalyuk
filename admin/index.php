<?php
require_once '../includes/auth.php';
requireAdmin();

// Hitung statistik
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalPaid = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM bookings WHERE payment_status='paid'")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role_id=2")->fetchColumn();
$activeSchedules = $pdo->query("SELECT COUNT(*) FROM schedules WHERE status='scheduled'")->fetchColumn();

// Data untuk grafik penjualan (7 hari terakhir)
$chartData = $pdo->query("
    SELECT DATE(booking_date) AS tgl, SUM(total_price) AS total
    FROM bookings 
    WHERE payment_status = 'paid' 
      AND booking_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(booking_date)
    ORDER BY tgl ASC
")->fetchAll();

$labels = [];
$values = [];

foreach ($chartData as $row) {
    $labels[] = date('d M', strtotime($row['tgl']));
    $values[] = (int)$row['total'];
}

// Jika tidak ada data, beri fallback agar grafik tetap muncul
if (empty($labels)) {
    $labels = ['Belum ada data'];
    $values = [0];
}
?>
<?php include '../includes/header.php'; ?>
<style>
    .stat-card {
        border-radius: 15px;
        border: none;
        color: white;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    .stat-card .card-body {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.7;
    }
    .welcome-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .recent-activity {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
</style>

<div class="welcome-section d-flex justify-content-between align-items-center">
    <div>
        <h2 class="fw-bold mb-1">Selamat Datang, <?= escape(getCurrentUser()['name'] ?? 'Admin') ?>!</h2>
        <p class="text-muted mb-0">Berikut adalah ringkasan data aplikasi FerryTicket hari ini.</p>
    </div>
    <i class="bi bi-speedometer2 display-4 text-primary opacity-75"></i>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-primary">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-ticket-perforated"></i></div>
                <div>
                    <h3 class="mb-0"><?= $totalBookings ?></h3>
                    <small>Total Booking</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-success">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <h3 class="mb-0">Rp<?= number_format($totalPaid,0,',','.') ?></h3>
                    <small>Pendapatan</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-info">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <div>
                    <h3 class="mb-0"><?= $totalUsers ?></h3>
                    <small>Pelanggan</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card bg-warning text-dark">
            <div class="card-body">
                <div class="stat-icon"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <h3 class="mb-0"><?= $activeSchedules ?></h3>
                    <small>Jadwal Aktif</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-0 pt-3 px-3">
                <h5 class="mb-0"><i class="bi bi-graph-up me-2"></i>Grafik Penjualan 7 Hari Terakhir</h5>
            </div>
            <div class="card-body">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="recent-activity">
            <h5 class="mb-3"><i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru</h5>
            <ul class="list-unstyled">
                <?php
                $recent = $pdo->query("SELECT b.booking_code, u.name, b.booking_date FROM bookings b JOIN users u ON b.user_id = u.id ORDER BY b.booking_date DESC LIMIT 5")->fetchAll();
                foreach ($recent as $item):
                ?>
                <li class="mb-3 pb-3 border-bottom">
                    <span class="fw-semibold"><?= escape($item['booking_code']) ?></span><br>
                    <small class="text-muted"><?= escape($item['name']) ?> - <?= date('d M H:i', strtotime($item['booking_date'])) ?></small>
                </li>
                <?php endforeach; ?>
                <?php if (empty($recent)): ?>
                    <li class="text-muted">Belum ada aktivitas booking.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const labels = <?= json_encode($labels) ?>;
const dataValues = <?= json_encode($values) ?>;

const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: dataValues,
            backgroundColor: 'rgba(13, 110, 253, 0.6)',
            borderColor: '#0d6efd',
            borderWidth: 2,
            borderRadius: 8,
            hoverBackgroundColor: '#0d6efd'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: true, position: 'top' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>

<?php include '../includes/footer.php'; ?>