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
    <h4 class="mb-0">🔍 Detail Berita</h4>
    <div>
        <a href="index.php?page=berita_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="index.php?page=berita" class="btn btn-secondary btn-sm ms-1">← Kembali</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <?php if (!empty($row['image'])): ?>
            <img src="../upload/<?= $row['image'] ?>"
                 class="img-fluid rounded mb-3"
                 style="max-height:400px;width:100%;object-fit:cover;">
        <?php endif; ?>

        <h4 class="fw-bold"><?= htmlspecialchars($row['title']) ?></h4>
        <p class="text-muted small">
            ✍️ <?= htmlspecialchars($row['author']) ?> &nbsp;|&nbsp; 🕒 <?= $row['date'] ?>
        </p>
        <hr>
        <p style="line-height:1.8;"><?= nl2br(htmlspecialchars($row['content'])) ?></p>
    </div>
</div>