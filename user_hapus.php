<?php
include __DIR__ . '/cek_admin.php';
include __DIR__ . '/koneksi.php';

$id = intval($_GET['id']);

// Jangan hapus diri sendiri
$cek = $conn->prepare("SELECT username FROM tb_user WHERE id=?");
$cek->bind_param("i", $id);
$cek->execute();
$row = $cek->get_result()->fetch_assoc();

if ($row['username'] == $_SESSION['username']) {
    die("Tidak bisa menghapus akun sendiri!");
}

$del = $conn->prepare("DELETE FROM tb_user WHERE id=?");
$del->bind_param("i", $id);

if ($del->execute()) {
    header("Location: ../index.php?page=user&hapus=1");
} else {
    echo "Error: " . $conn->error;
}
?>