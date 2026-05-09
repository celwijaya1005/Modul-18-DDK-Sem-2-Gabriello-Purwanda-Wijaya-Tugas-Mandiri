<?php
include __DIR__ . '/koneksi.php';

$id   = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("Berita tidak ditemukan!");
$row = $result->fetch_assoc();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">✏️ Edit Berita</h4>
    <a href="index.php?page=berita" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success">✅ Berita berhasil diupdate!</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="pages/berita_proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="gambar_lama" value="<?= $row['image'] ?>">

            <div class="mb-3">
                <label class="form-label fw-bold">Judul</label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($row['title']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Konten</label>
                <textarea name="content" class="form-control" rows="5" required><?= htmlspecialchars($row['content']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Author</label>
                <input type="text" name="author" class="form-control"
                       value="<?= htmlspecialchars($row['author']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Gambar</label>
                <?php if (!empty($row['image'])): ?>
                    <div class="mb-2">
                        <img src="../upload/<?= $row['image'] ?>" width="120" height="80"
                             style="object-fit:cover;border-radius:4px;">
                        <div class="text-muted small mt-1">Gambar saat ini</div>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif">
                <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
            </div>
            <button type="submit" class="btn btn-warning">💾 Simpan Perubahan</button>
            <a href="index.php?page=berita" class="btn btn-outline-secondary ms-2">Batal</a>
        </form>
    </div>
</div>