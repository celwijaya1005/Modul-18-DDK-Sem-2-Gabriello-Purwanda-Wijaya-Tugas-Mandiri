<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h4 class="mb-0">📰 Portal Berita - Login</h4>
                </div>
                <div class="card-body p-4">

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger">
                            ❌ Username atau password salah!
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['logout'])): ?>
                        <div class="alert alert-success">
                            ✅ Anda sudah logout.
                        </div>
                    <?php endif; ?>

                    <form method="post" action="proses_login.php">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-dark">Login</button>
                        </div>
                    </form>

                    <hr>
                    <p class="text-center mb-0">
                        Belum punya akun? <a href="register.php">Daftar di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>