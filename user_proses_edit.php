<?php
include __DIR__ . '/cek_admin.php';
include __DIR__ . '/koneksi.php';

$id       = intval($_POST['id']);
$username = $_POST['username'];
$level    = $_POST['level'];

if (!empty($_POST['password'])) {
    $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE tb_user SET username=?, password=?, level=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $hash, $level, $id);
} else {
    $stmt = $conn->prepare("UPDATE tb_user SET username=?, level=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $level, $id);
}

if ($stmt->execute()) {
    header("Location: ../index.php?page=user_edit&id=$id&sukses=1");
} else {
    echo "Error: " . $conn->error;
}
?>