<?php
require_once '../includes/auth.php';
requireAdmin();

$ports = $pdo->query("SELECT id, name FROM ports ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO routes (origin_port_id, destination_port_id, distance_km, est_duration) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_POST['origin_port_id'], $_POST['destination_port_id'], $_POST['distance_km'], $_POST['est_duration']]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE routes SET origin_port_id=?, destination_port_id=?, distance_km=?, est_duration=? WHERE id=?");
        $stmt->execute([$_POST['origin_port_id'], $_POST['destination_port_id'], $_POST['distance_km'], $_POST['est_duration'], $_POST['id']]);
    }
    redirect('/admin/routes.php');
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM routes WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    redirect('/admin/routes.php');
}

$routes = $pdo->query("
    SELECT r.*, 
           po.name AS origin_name, 
           pd.name AS destination_name 
    FROM routes r
    JOIN ports po ON r.origin_port_id = po.id
    JOIN ports pd ON r.destination_port_id = pd.id
    ORDER BY origin_name, destination_name
")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM routes WHERE id=?");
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
</style>

<div class="page-header">
    <h4 class="mb-0"><i class="bi bi-signpost-2 me-2 text-primary"></i>Manajemen Rute</h4>
    <button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#modalRoute">
        <i class="bi bi-plus-circle me-1"></i> Tambah Rute
    </button>
</div>

<div class="card card-table">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Pelabuhan Asal</th><th>Pelabuhan Tujuan</th><th>Jarak (km)</th><th>Estimasi (menit)</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (empty($routes)): ?>
                <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada data rute.</td></tr>
                <?php endif; ?>
                <?php foreach ($routes as $r): ?>
                <tr>
                    <td class="fw-semibold"><?= escape($r['origin_name']) ?></td>
                    <td class="fw-semibold"><?= escape($r['destination_name']) ?></td>
                    <td><?= escape($r['distance_km']) ?></td>
                    <td><?= escape($r['est_duration']) ?></td>
                    <td class="text-end">
                        <a href="?edit=<?= $r['id'] ?>" class="btn btn-warning btn-sm btn-action"><i class="bi bi-pencil-square"></i></a>
                        <a href="?delete=<?= $r['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus rute ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalRoute" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><?= $editData ? 'Edit' : 'Tambah' ?> Rute</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($editData): ?>
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php else: ?>
          <input type="hidden" name="action" value="add">
        <?php endif; ?>
        <div class="mb-3">
          <label>Pelabuhan Asal</label>
          <select name="origin_port_id" class="form-select" required>
            <option value="">Pilih</option>
            <?php foreach ($ports as $port): ?>
              <option value="<?= $port['id'] ?>" <?= (isset($editData) && $editData['origin_port_id'] == $port['id']) ? 'selected' : '' ?>><?= escape($port['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Pelabuhan Tujuan</label>
          <select name="destination_port_id" class="form-select" required>
            <option value="">Pilih</option>
            <?php foreach ($ports as $port): ?>
              <option value="<?= $port['id'] ?>" <?= (isset($editData) && $editData['destination_port_id'] == $port['id']) ? 'selected' : '' ?>><?= escape($port['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label>Jarak (km)</label>
          <input type="number" step="0.1" name="distance_km" class="form-control" value="<?= escape($editData['distance_km'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Estimasi Durasi (menit)</label>
          <input type="number" name="est_duration" class="form-control" value="<?= escape($editData['est_duration'] ?? '') ?>" required>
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
    new bootstrap.Modal(document.getElementById('modalRoute')).show();
  });
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>