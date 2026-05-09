<?php
include __DIR__ . '/koneksi.php';

$id   = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM tb_user WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("User tidak ditemukan!");
$row = $result->fetch_assoc();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">🔍 Detail User</h4>
    <div>
        <a href="index.php?page=user_edit&id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="index.php?page=user" class="btn btn-secondary btn-sm ms-1">← Kembali</a>
    </div>
</div>

<div class="card shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <table class="table table-borderless mb-0">
            <tr>
                <th width="120">ID</th>
                <td><?= $row['id'] ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?= htmlspecialchars($row['username']) ?></td>
            </tr>
            <tr>
                <th>Level</th>
                <td>
                    <span class="badge bg-<?= $row['level'] == 'admin' ? 'danger' : 'secondary' ?> fs-6">
                        <?= strtoupper($row['level']) ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>