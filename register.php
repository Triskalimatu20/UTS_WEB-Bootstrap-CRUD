<?php
// register.php
session_start();

// jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// buat CSRF token sederhana jika belum ada
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ambil pesan error/sukses dari query string (opsional)
$error = isset($_GET['error']) ? $_GET['error'] : '';
$success = isset($_GET['success']) ? $_GET['success'] : '';
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <title>Daftar Akun</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light d-flex align-items-center" style="min-height:100vh;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <h3 class="text-center text-success fw-bold mb-4">Buat Akun Baru</h3>

              <?php if ($error): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
              <?php endif; ?>

              <?php if ($success): ?>
                <div class="alert alert-success text-center"><?= htmlspecialchars($success) ?></div>
              <?php endif; ?>

              <form action="register_process.php" method="post" autocomplete="off" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input id="username" name="username" type="text" class="form-control" required minlength="3" maxlength="100">
                </div>

                <div class="mb-3">
                  <label for="full_name" class="form-label">Nama Lengkap</label>
                  <input id="full_name" name="full_name" type="text" class="form-control" maxlength="200">
                </div>

                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input id="password" name="password" type="password" class="form-control" required minlength="6">
                </div>

                <div class="mb-3">
                  <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                  <input id="password_confirm" name="password_confirm" type="password" class="form-control" required minlength="6">
                </div>

                <small class="text-muted d-block mb-3">Minimal 6 karakter untuk password.</small>

                <div class="d-grid">
                  <button type="submit" class="btn btn-success">Daftar</button>
                </div>

                <div class="text-center mt-3">
                  <a href="login.php" class="text-success text-decoration-none">Kembali ke Login</a>
                </div>
              </form>
            </div>
          </div>
          <p class="text-center text-muted small mt-3 mb-0">&copy; <?= date('Y') ?> Plants Avenue</p>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
