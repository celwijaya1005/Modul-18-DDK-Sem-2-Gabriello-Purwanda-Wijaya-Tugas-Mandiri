<?php
include __DIR__ . '/cek_admin.php';
include __DIR__ . '/koneksi.php';

$id          = intval($_POST['id']);
$title       = $_POST['title'];
$content     = $_POST['content'];
$author      = $_POST['author'];
$gambar_lama = $_POST['gambar_lama'];

if (!empty($_FILES['image']['name'])) {
    $image      = $_FILES['image']['name'];
    $image_baru = time() . '_' . basename($image);
    $tmp        = $_FILES['image']['tmp_name'];
    $target     = __DIR__ . '/../../upload/' . $image_baru;

    $ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($ext, $allowed)) die("Format gambar tidak valid!");

    if (move_uploaded_file($tmp, $target)) {
        $old = __DIR__ . '/../../upload/' . $gambar_lama;
        if (!empty($gambar_lama) && file_exists($old)) unlink($old);
        $gambar_final = $image_baru;
    } else {
        die("Gagal upload gambar baru!");
    }
} else {
    $gambar_final = $gambar_lama;
}

$stmt = $conn->prepare("UPDATE news SET title=?, content=?, author=?, image=? WHERE id=?");
$stmt->bind_param("ssssi", $title, $content, $author, $gambar_final, $id);

if ($stmt->execute()) {
    header("Location: ../index.php?page=berita_edit&id=$id&sukses=1");
} else {
    echo "Error: " . $conn->error;
}
?>