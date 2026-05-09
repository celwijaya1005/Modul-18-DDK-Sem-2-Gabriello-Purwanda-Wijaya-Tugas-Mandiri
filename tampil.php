<?php
include "cek.php";
include "koneksi.php";

$sql    = "SELECT * FROM news ORDER BY id DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">📰 Portal Berita</span>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="text-white">
            Halo, <strong><?= $_SESSION['username']; ?></strong>
            <span class="badge bg-<?= $_SESSION['level'] == 'admin' ? 'danger' : 'secondary' ?> ms-1">
                <?= strtoupper($_SESSION['level']); ?>
            </span>
        </span>
        <?php if ($_SESSION['level'] == 'admin'): ?>
            <a href="admin/index.php?page=dashboard" class="btn btn-warning btn-sm">⚙️ Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">📰 Daftar Berita</h5>

            <?php if (isset($_GET['hapus'])): ?>
                <div class="alert alert-success py-2">✅ Berita berhasil dihapus!</div>
            <?php endif; ?>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Konten</th>
                        <th>Author</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['title']); ?></td>
                        <td><?= substr(strip_tags($row['content']), 0, 80); ?>...</td>
                        <td><?= htmlspecialchars($row['author']); ?></td>
                        <td>
                            <?php if (!empty($row['image'])): ?>
                                <img src="upload/<?= $row['image']; ?>" width="80" height="60" style="object-fit:cover;border-radius:4px;">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $row['date']; ?></td>
                        <td>
                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm text-white">Detail</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>