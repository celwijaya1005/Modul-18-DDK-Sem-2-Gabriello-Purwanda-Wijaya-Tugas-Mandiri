<?php include __DIR__ . '/koneksi.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">📰 Manajemen Berita</h4>
    <a href="index.php?page=berita_tambah" class="btn btn-primary btn-sm">+ Tambah Berita</a>
</div>

<?php if (isset($_GET['hapus'])): ?>
    <div class="alert alert-success alert-dismissible fade show py-2">
        ✅ Berita berhasil dihapus!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success alert-dismissible fade show py-2">
        ✅ Data berhasil disimpan!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-bordered table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Author</th>
                    <th>Tanggal</th>
                    <th width="210">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM news ORDER BY id DESC");
                $no = 1;
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= $row['date'] ?></td>
                    <td>
                        <a href="index.php?page=berita_detail&id=<?= $row['id'] ?>" class="btn btn-info btn-sm text-white">Detail</a>
                        <a href="index.php?page=berita_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="pages/berita_hapus.php?id=<?= $row['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus berita ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>