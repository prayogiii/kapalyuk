<?php
require_once '../includes/auth.php';
requireLogin();
$stmt = $pdo->prepare("SELECT b.*, s.departure_time, po.name AS origin, pd.name AS destination
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    JOIN ports po ON r.origin_port_id = po.id
    JOIN ports pd ON r.destination_port_id = pd.id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>
<?php include '../includes/header.php'; ?>
<h2>Riwayat Pemesanan</h2>
<table class="table">
  <thead><tr><th>Kode</th><th>Rute</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
    <?php foreach ($bookings as $b): ?>
    <tr>
      <td><?= escape($b['booking_code']) ?></td>
      <td><?= escape($b['origin']) ?> → <?= escape($b['destination']) ?></td>
      <td><?= date('d M Y H:i', strtotime($b['departure_time'])) ?></td>
      <td>Rp <?= number_format($b['total_price'],0,',','.') ?></td>
      <td><span class="badge bg-<?= $b['payment_status']=='paid'?'success':'warning' ?>"><?= $b['payment_status'] ?></span></td>
      <td>
        <?php if ($b['payment_status'] == 'paid'): ?>
          <a href="ticket.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-info">Lihat Tiket</a>
        <?php else: ?>
          <a href="payment.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-secondary">Bayar</a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php include '../includes/footer.php'; ?>