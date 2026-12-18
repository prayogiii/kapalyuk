<?php
require_once '../includes/auth.php';
requireAdmin();

$ships = $pdo->query("SELECT id, name FROM ships ORDER BY name")->fetchAll();
$routes = $pdo->query("
    SELECT r.id, CONCAT(po.name, ' → ', pd.name) AS route_name 
    FROM routes r
    JOIN ports po ON r.origin_port_id = po.id
    JOIN ports pd ON r.destination_port_id = pd.id
    ORDER BY route_name
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO schedules (ship_id, route_id, departure_time, arrival_time, base_price, service_class, status) VALUES (?, ?, ?, ?, ?, ?, 'scheduled')");
        $stmt->execute([$_POST['ship_id'], $_POST['route_id'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['base_price'], $_POST['service_class']]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE schedules SET ship_id=?, route_id=?, departure_time=?, arrival_time=?, base_price=?, service_class=?, status=? WHERE id=?");
        $stmt->execute([$_POST['ship_id'], $_POST['route_id'], $_POST['departure_time'], $_POST['arrival_time'], $_POST['base_price'], $_POST['service_class'], $_POST['status'], $_POST['id']]);
    }
    redirect('/admin/schedules.php');
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    redirect('/admin/schedules.php');
}

$schedules = $pdo->query("
    SELECT s.*, 
           sh.name AS ship_name,
           CONCAT(po.name, ' → ', pd.name) AS route_name
    FROM schedules s
    JOIN ships sh ON s.ship_id = sh.id
    JOIN routes r ON s.route_id = r.id
    JOIN ports po ON r.origin_port_id = po.id
    JOIN ports pd ON r.destination_port_id = pd.id
    ORDER BY s.departure_time DESC
")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM schedules WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}
?>
<?php include '../includes/header.php'; ?>
<style>
    .page-header {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-table {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .table thead {
        background: #f8f9fa;
    }
    .btn-action {
        border-radius: 10px;
        font-weight: 500;
    }
    .status-badge {
        font-size: 0.8rem;
        padding: 0.35em 0.65em;
        border-radius: 20px;
    }
</style>

<div class="page-header">
    <h4 class="mb-0"><i class="bi bi-calendar3 me-2 text-primary"></i>Manajemen Jadwal</h4>
    <button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#modalSchedule">
        <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
    </button>
</div>

<div class="card card-table">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Kapal</th>
                    <th>Rute</th>
                    <th>Berangkat</th>
                    <th>Tiba</th>
                    <th>Harga</th>
                    <th>Kelas</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($schedules)): ?>
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada jadwal.</td></tr>
                <?php endif; ?>
                <?php foreach ($schedules as $s): ?>
                <tr>
                    <td class="fw-semibold"><?= escape($s['ship_name']) ?></td>
                    <td><?= escape($s['route_name']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($s['departure_time'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($s['arrival_time'])) ?></td>
                    <td>Rp <?= number_format($s['base_price'],0,',','.') ?></td>
                    <td>
                        <span class="badge bg-<?= $s['service_class'] == 'express' ? 'warning' : 'info' ?> status-badge">
                            <?= strtoupper($s['service_class']) ?>
                        </span>
                    </td>
                    <td>
                        <?php
                        $statusClass = [
                            'scheduled' => 'primary',
                            'boarding' => 'warning',
                            'departed' => 'success',
                            'cancelled' => 'danger'
                        ];
                        $class = $statusClass[$s['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $class ?> status-badge"><?= $s['status'] ?></span>
                    </td>
                    <td class="text-end">
                        <a href="?edit=<?= $s['id'] ?>" class="btn btn-warning btn-sm btn-action"><i class="bi bi-pencil-square"></i></a>
                        <a href="?delete=<?= $s['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus jadwal?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalSchedule" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><?= $editData ? 'Edit' : 'Tambah' ?> Jadwal</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($editData): ?>
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php else: ?>
          <input type="hidden" name="action" value="add">
        <?php endif; ?>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Kapal</label>
            <select name="ship_id" class="form-select" required>
              <option value="">Pilih Kapal</option>
              <?php foreach ($ships as $ship): ?>
                <option value="<?= $ship['id'] ?>" <?= (isset($editData) && $editData['ship_id'] == $ship['id']) ? 'selected' : '' ?>><?= escape($ship['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6 mb-3">
            <label>Rute</label>
            <select name="route_id" class="form-select" required>
              <option value="">Pilih Rute</option>
              <?php foreach ($routes as $route): ?>
                <option value="<?= $route['id'] ?>" <?= (isset($editData) && $editData['route_id'] == $route['id']) ? 'selected' : '' ?>><?= escape($route['route_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Waktu Keberangkatan</label>
            <input type="datetime-local" name="departure_time" class="form-control" value="<?= isset($editData) ? date('Y-m-d\TH:i', strtotime($editData['departure_time'])) : '' ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label>Waktu Tiba</label>
            <input type="datetime-local" name="arrival_time" class="form-control" value="<?= isset($editData) ? date('Y-m-d\TH:i', strtotime($editData['arrival_time'])) : '' ?>" required>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Harga Dasar (Rp)</label>
            <input type="number" name="base_price" class="form-control" value="<?= escape($editData['base_price'] ?? '') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label>Kelas Layanan</label>
            <select name="service_class" class="form-select" required>
              <option value="reguler" <?= (isset($editData) && $editData['service_class'] == 'reguler') ? 'selected' : '' ?>>Reguler</option>
              <option value="express" <?= (isset($editData) && $editData['service_class'] == 'express') ? 'selected' : '' ?>>Express</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Status</label>
            <select name="status" class="form-select" required>
              <option value="scheduled" <?= (isset($editData) && $editData['status'] == 'scheduled') ? 'selected' : '' ?>>Terjadwal</option>
              <option value="boarding" <?= (isset($editData) && $editData['status'] == 'boarding') ? 'selected' : '' ?>>Boarding</option>
              <option value="departed" <?= (isset($editData) && $editData['status'] == 'departed') ? 'selected' : '' ?>>Berangkat</option>
              <option value="cancelled" <?= (isset($editData) && $editData['status'] == 'cancelled') ? 'selected' : '' ?>>Dibatalkan</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php if ($editData): ?>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    new bootstrap.Modal(document.getElementById('modalSchedule')).show();
  });
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>