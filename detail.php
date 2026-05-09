<?php
include "cek.php";
include "koneksi.php";

$id     = intval($_GET['id']);
$sql    = "SELECT * FROM news WHERE id = ?";
$stmt   = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Berita tidak ditemukan!");
}
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand fw-bold">📰 Portal Berita</span>
    <div class="ms-auto d-flex align-items-center gap-3">
        <span class="text-white">Halo, <strong><?= $_SESSION['username']; ?></strong></span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-4" style="max-width:800px;">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <a href="tampil.php" class="btn btn-secondary btn-sm mb-3">← Kembali</a>

            <?php if (!empty($row['image'])): ?>
                <img src="upload/<?= $row['image']; ?>"
                     class="img-fluid rounded mb-3"
                     style="max-height:400px;width:100%;object-fit:cover;"
                     alt="Gambar Berita">
            <?php endif; ?>

            <h4 class="fw-bold"><?= htmlspecialchars($row['title']); ?></h4>
            <p class="text-muted small">
                ✍️ <?= htmlspecialchars($row['author']); ?> &nbsp;|&nbsp; 🕒 <?= $row['date']; ?>
            </p>
            <hr>
            <p style="line-height:1.8;"><?= nl2br(htmlspecialchars($row['content'])); ?></p>
        </div>
    </div>
</div>
</body>
</html>