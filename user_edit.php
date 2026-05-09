<?php
include __DIR__ . '/koneksi.php';

$id   = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM tb_user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("User tidak ditemukan!");
$row = $result->fetch_assoc();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">✏️ Edit User</h4>
    <a href="index.php?page=user" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success">✅ User berhasil diupdate!</div>
<?php endif; ?>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <form action="pages/user_proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Username</label>
                <input type="text" name="username" class="form-control"
                       value="<?= htmlspecialchars($row['username']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Password Baru</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Kosongkan jika tidak ingin mengubah">
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Level</label>
                <select name="level" class="form-select">
                    <option value="user"  <?= $row['level'] == 'user'  ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= $row['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-warning">💾 Simpan Perubahan</button>
            <a href="index.php?page=user" class="btn btn-outline-secondary ms-2">Batal</a>
        </form>
    </div>
</div>