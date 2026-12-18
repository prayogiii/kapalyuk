<?php
require_once '../includes/auth.php';
requireAdmin();

// Proses tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO ships (name, capacity_passenger, capacity_vehicle) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['name'], $_POST['capacity_passenger'], $_POST['capacity_vehicle']]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE ships SET name=?, capacity_passenger=?, capacity_vehicle=? WHERE id=?");
        $stmt->execute([$_POST['name'], $_POST['capacity_passenger'], $_POST['capacity_vehicle'], $_POST['id']]);
    }
    redirect('/admin/ships.php');
}

// Hapus
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM ships WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    redirect('/admin/ships.php');
}

$ships = $pdo->query("SELECT * FROM ships ORDER BY name")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM ships WHERE id=?");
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
    <h4 class="mb-0"><i class="bi bi-ship me-2 text-primary"></i>Manajemen Kapal</h4>
    <button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#modalShip">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kapal
    </button>
</div>

<div class="card card-table">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Nama Kapal</th><th>Kapasitas Penumpang</th><th>Kapasitas Kendaraan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (empty($ships)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data kapal.</td></tr>
                <?php endif; ?>
                <?php foreach ($ships as $ship): ?>
                <tr>
                    <td class="fw-semibold"><?= escape($ship['name']) ?></td>
                    <td><?= escape($ship['capacity_passenger']) ?> orang</td>
                    <td><?= escape($ship['capacity_vehicle']) ?> unit</td>
                    <td class="text-end">
                        <a href="?edit=<?= $ship['id'] ?>" class="btn btn-warning btn-sm btn-action"><i class="bi bi-pencil-square"></i></a>
                        <a href="?delete=<?= $ship['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus kapal ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalShip" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><?= $editData ? 'Edit' : 'Tambah' ?> Kapal</h5>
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
          <label>Nama Kapal</label>
          <input type="text" name="name" class="form-control" value="<?= escape($editData['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Kapasitas Penumpang</label>
          <input type="number" name="capacity_passenger" class="form-control" value="<?= escape($editData['capacity_passenger'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Kapasitas Kendaraan</label>
          <input type="number" name="capacity_vehicle" class="form-control" value="<?= escape($editData['capacity_vehicle'] ?? '') ?>" required>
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
    new bootstrap.Modal(document.getElementById('modalShip')).show();
  });
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>