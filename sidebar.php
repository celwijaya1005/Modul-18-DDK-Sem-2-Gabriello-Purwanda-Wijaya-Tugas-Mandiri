<div class="sidebar">
    <h2>🛡️ Admin Panel</h2>
    <div class="user-info text-white">
        👤 <strong><?= $_SESSION['username'] ?></strong><br>
        <span class="badge bg-danger mt-1"><?= strtoupper($_SESSION['level']) ?></span>
    </div>

    <a href="index.php?page=dashboard"
       class="<?= ($page == 'dashboard') ? 'active' : '' ?>">
        📊 Dashboard
    </a>

    <a href="index.php?page=berita"
       class="<?= str_starts_with($page, 'berita') ? 'active' : '' ?>">
        📰 Manajemen Berita
    </a>

    <a href="index.php?page=user"
       class="<?= str_starts_with($page, 'user') ? 'active' : '' ?>">
        👤 Manajemen User
    </a>

    <hr>
    <a href="../logout.php" style="color:#e57373;">🚪 Logout</a>
</div>