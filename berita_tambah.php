<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">➕ Tambah Berita</h4>
    <a href="index.php?page=berita" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="pages/berita_proses_tambah.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Judul</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Konten</label>
                <textarea name="content" class="form-control" rows="5" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Author</label>
                <input type="text" name="author" class="form-control" value="<?= $_SESSION['username'] ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Gambar</label>
                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.gif" required>
                <div class="form-text">Format: JPG, JPEG, PNG, GIF</div>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
            <a href="index.php?page=berita" class="btn btn-outline-secondary ms-2">Batal</a>
        </form>
    </div>
</div>