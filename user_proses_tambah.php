<?php
include __DIR__ . '/cek_admin.php';
include __DIR__ . '/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$level    = $_POST['level'];

$cek = $conn->prepare("SELECT * FROM tb_user WHERE username=?");
$cek->bind_param("s", $username);
$cek->execute();
if ($cek->get_result()->num_rows > 0) {
    header("Location: ../index.php?page=user_tambah&error=1");
    exit();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO tb_user (username, password, level) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $hash, $level);

if ($stmt->execute()) {
    header("Location: ../index.php?page=user&sukses=1");
} else {
    echo "Gagal: " . $conn->error;
}
?>