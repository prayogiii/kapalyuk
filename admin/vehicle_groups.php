<?php
require_once '../includes/auth.php';
requireAdmin();
require_once '../config/database.php';

// Proses tambah/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO vehicle_groups (group_code, name, description, price_reguler, price_express) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['group_code'], $_POST['name'], $_POST['description'], $_POST['price_reguler'], $_POST['price_express']]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE vehicle_groups SET group_code=?, name=?, description=?, price_reguler=?, price_express=? WHERE id=?");
        $stmt->execute([$_POST['group_code'], $_POST['name'], $_POST['description'], $_POST['price_reguler'], $_POST['price_express'], $_POST['id']]);
    }
    redirect('admin/vehicle_groups.php');
}

// Hapus
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM vehicle_groups WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    redirect('admin/vehicle_groups.php');
}

$groups = $pdo->query("SELECT * FROM vehicle_groups ORDER BY id")->fetchAll();

// Data edit
$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM vehicle_groups WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch();
}
?>
<?php include '../includes/header.php'; ?>
<h2>Manajemen Golongan Kendaraan</h2>
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalGroup">Tambah Golongan</button>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Kode</th><th>Nama</th><th>Deskripsi</th>
      <th>Harga Reguler</th><th>Harga Express</th><th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($groups as $g): ?>
    <tr>
      <td><?= escape($g['group_code']) ?></td>
      <td><?= escape($g['name']) ?></td>
      <td><small><?= escape($g['description']) ?></small></td>
      <td>Rp <?= number_format($g['price_reguler'],0,',','.') ?></td>
      <td>Rp <?= number_format($g['price_express'],0,',','.') ?></td>
      <td>
        <a href="?edit=<?= $g['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="?delete=<?= $g['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus golongan ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<!-- Modal Form -->
<div class="modal fade" id="modalGroup" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><?= $editData ? 'Edit' : 'Tambah' ?> Golongan Kendaraan</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if ($editData): ?>
          <input type="hidden" name="action" value="edit">
          <input type="hidden" name="id" value="<?= $editData['id'] ?>">
        <?php else: ?>
          <input type="hidden" name="action" value="add">
        <?php endif; ?>
        <div class="mb-3">
          <label>Kode Golongan</label>
          <input type="text" name="group_code" class="form-control" value="<?= escape($editData['group_code'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Nama Golongan</label>
          <input type="text" name="name" class="form-control" value="<?= escape($editData['name'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label>Deskripsi</label>
          <textarea name="description" class="form-control" rows="2"><?= escape($editData['description'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label>Harga Reguler (Rp)</label>
          <input type="number" name="price_reguler" class="form-control" value="<?= $editData['price_reguler'] ?? 0 ?>" required>
        </div>
        <div class="mb-3">
          <label>Harga Express (Rp)</label>
          <input type="number" name="price_express" class="form-control" value="<?= $editData['price_express'] ?? 0 ?>" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php if ($editData): ?>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    new bootstrap.Modal(document.getElementById('modalGroup')).show();
  });
</script>
<?php endif; ?>
<?php include '../includes/footer.php'; ?>