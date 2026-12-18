<?php
require_once '../includes/auth.php';
requireAdmin();

// Proses tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO ports (code, name, city) VALUES (?, ?, ?)");
        $stmt->execute([$_POST['code'], $_POST['name'], $_POST['city']]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE ports SET code=?, name=?, city=? WHERE id=?");
        $stmt->execute([$_POST['code'], $_POST['name'], $_POST['city'], $_POST['id']]);
    }
    redirect('admin/ports.php');
}

// Hapus
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM ports WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    redirect('admin/ports.php');
}

$ports = $pdo->query("SELECT * FROM ports ORDER BY name")->fetchAll();

// Data untuk edit (jika ada parameter)
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM ports WHERE id=?");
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
    <h4 class="mb-0"><i class="bi bi-geo-alt-fill me-2 text-primary"></i>Manajemen Pelabuhan</h4>
    <button class="btn btn-primary btn-action" data-bs-toggle="modal" data-bs-target="#modalPort">
        <i class="bi bi-plus-circle me-1"></i> Tambah Pelabuhan
    </button>
</div>

<div class="card card-table">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Kode</th><th>Nama Pelabuhan</th><th>Kota</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php if (empty($ports)): ?>
                <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data pelabuhan.</td></tr>
                <?php endif; ?>
                <?php foreach ($ports as $p): ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= escape($p['code']) ?></span></td>
                    <td class="fw-semibold"><?= escape($p['name']) ?></td>
                    <td><?= escape($p['city']) ?></td>
                    <td class="text-end">
                        <a href="?edit=<?= $p['id'] ?>" class="btn btn-warning btn-sm btn-action"><i class="bi bi-pencil-square"></i></a>
                        <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm btn-action" onclick="return confirm('Hapus pelabuhan ini?')"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalPort" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><?= $editData ? 'Edit' : 'Tambah' ?> Pelabuhan</h5>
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
          <label>Kode</label>
          <input type="text" name="code" class="form-control" value="<?= escape($editData['code'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Nama Pelabuhan</label>
          <input type="text" name="name" class="form-control" value="<?= escape($editData['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Kota</label>
          <input type="text" name="city" class="form-control" value="<?= escape($editData['city'] ?? '') ?>" required>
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
    new bootstrap.Modal(document.getElementById('modalPort')).show();
  });
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>