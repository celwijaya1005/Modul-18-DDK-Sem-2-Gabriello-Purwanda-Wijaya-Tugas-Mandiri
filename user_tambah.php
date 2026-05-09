<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">➕ Tambah User</h4>
    <a href="index.php?page=user" class="btn btn-secondary btn-sm">← Kembali</a>
</div>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">❌ Username sudah digunakan!</div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="pages/user_proses_tambah.php" method="POST">
            <div class="mb-3">
                <label class="form-label fw-bold">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Level</label>
                <select name="level" class="form-select">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">💾 Simpan</button>
            <a href="index.php?page=user" class="btn btn-outline-secondary ms-2">Batal</a>
        </form>
    </div>
</div>