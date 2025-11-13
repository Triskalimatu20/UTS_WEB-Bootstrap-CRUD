<?php
session_start();
// jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body class="bg-light d-flex align-items-center" style="min-height: 100vh;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card shadow-sm">
            <div class="card-body p-4">
              <h3 class="text-center mb-4 text-success fw-bold">Masuk</h3>

              <?php if (!empty($_GET['error'])): ?>
                <div class="alert alert-danger text-center">
                  <?= htmlspecialchars($_GET['error']) ?>
                </div>
              <?php endif; ?>

              <form action="authenticate.php" method="post" autocomplete="off">
                <div class="mb-3">
                  <label for="username" class="form-label">Username</label>
                  <input type="text" class="form-control" id="username" name="username" required autofocus>
                </div>

                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <div class="d-grid">
                  <button type="submit" class="btn btn-success">Login</button>
                </div>

                <div class="text-center mt-3">
                  <a href="register.php" class="btn btn-outline-success w-100">Register</a>
                </div>
              </form>
            </div>
          </div>
          <p class="text-center text-muted mt-3 small">&copy; <?= date('Y') ?> Plants Avenue</p>
        </div>
      </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
