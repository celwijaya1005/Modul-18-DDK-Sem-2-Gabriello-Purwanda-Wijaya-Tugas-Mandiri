<?php
session_start();
// Cek session - hanya admin yang bisa masuk
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$page    = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$allowed = [
    'dashboard',
    'berita', 'berita_tambah', 'berita_edit', 'berita_detail',
    'user',   'user_tambah',   'user_edit',   'user_detail'
];

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>
<?php include 'templates/header.php'; ?>
<?php include 'templates/sidebar.php'; ?>
<div class="main">
    <div class="content">
        <?php include "pages/$page.php"; ?>
    </div>
    <?php include 'templates/footer.php'; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>