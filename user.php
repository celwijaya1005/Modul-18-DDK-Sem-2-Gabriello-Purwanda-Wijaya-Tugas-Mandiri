<?php include __DIR__ . '/koneksi.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">👤 Manajemen User</h4>
    <a href="index.php?page=user_tambah" class="btn btn-primary btn-sm">+ Tambah User</a>
</div>

<?php if (isset($_GET['hapus'])): ?>
    <div class="alert alert-success alert-dismissible fade show py-2">
        ✅ User berhasil dihapus!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success alert-dismissible fade show py-2">
        ✅ Data user berhasil disimpan!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Level</th>
                    <th width="210">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM tb_user ORDER BY id ASC");
                $no = 1;
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td>
                        <span class="badge bg-<?= $row['level'] == 'admin' ? 'danger' : 'secondary' ?>">
                            <?= strtoupper($row['level']) ?>
                        </span>
                    </td>
                    <td>
                        <a href="index.php?page=user_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">Detail</a>
                        <a href="index.php?page=user_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <?php if ($row['username'] != $_SESSION['username']): ?>
                            <a href="pages/user_hapus.php?id=<?= $row['id'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>