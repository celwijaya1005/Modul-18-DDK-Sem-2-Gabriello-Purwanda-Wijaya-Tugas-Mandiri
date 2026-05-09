<?php
include __DIR__ . '/cek_admin.php';
include __DIR__ . '/koneksi.php';

$id   = intval($_GET['id']);
$stmt = $conn->prepare("SELECT image FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) die("Berita tidak ditemukan!");
$row   = $result->fetch_assoc();
$image = $row['image'];

$del = $conn->prepare("DELETE FROM news WHERE id = ?");
$del->bind_param("i", $id);

if ($del->execute()) {
    $file = __DIR__ . '/../../upload/' . $image;
    if (!empty($image) && file_exists($file)) unlink($file);
    header("Location: ../index.php?page=berita&hapus=1");
} else {
    echo "Error: " . $conn->error;
}
?>