<?php include __DIR__ . '/koneksi.php'; ?>
<h4 class="mb-4">📊 Dashboard</h4>

<div class="row g-3 mb-4">
    <?php
    $total_berita = $conn->query("SELECT COUNT(*) as total FROM news")->fetch_assoc()['total'];
    $total_admin  = $conn->query("SELECT COUNT(*) as total FROM tb_user WHERE level='admin'")->fetch_assoc()['total'];
    $total_user   = $conn->query("SELECT COUNT(*) as total FROM tb_user WHERE level='user'")->fetch_assoc()['total'];
    ?>
    <div class="col-md-4">
        <div class="card text-white bg-primary shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="fs-4 fw-bold"><?= $total_berita ?></div><div>Total Berita</div></div>
                <div style="font-size:40px;">📰</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?page=berita" class="text-white small">Kelola Berita →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-danger shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="fs-4 fw-bold"><?= $total_admin ?></div><div>Total Admin</div></div>
                <div style="font-size:40px;">🛡️</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?page=user" class="text-white small">Kelola User →</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-success shadow">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div><div class="fs-4 fw-bold"><?= $total_user ?></div><div>Total User</div></div>
                <div style="font-size:40px;">👤</div>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="index.php?page=user" class="text-white small">Kelola User →</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">📰 5 Berita Terbaru</div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Judul</th><th>Author</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                <?php
                $recent = $conn->query("SELECT * FROM news ORDER BY id DESC LIMIT 5");
                while ($row = $recent->fetch_assoc()):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['author']) ?></td>
                    <td><?= $row['date'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>