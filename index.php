<?php
require __DIR__ . '/koneksi.php';

$res = q('SELECT id, nama, harga, to_char(created_at, \'YYYY-MM-DD HH24:MI\') AS created_at
          FROM public.tanaman
          ORDER BY id DESC');
$rows = pg_fetch_all($res) ?: [];

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?error=' . urlencode('Silakan login terlebih dahulu.'));
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <title>Data Tanaman (PHP + PostgreSQL)</title>
</head>

<body class="bg-light text-dark" style="font-family: 'Noto Serif Hebrew', serif;">
  <!-- Navbar start -->
  <nav
      class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm"
      style="background-color: #143214"
    >
      <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">PlantsAvenue.</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div
          class="collapse navbar-collapse justify-content-center"
          id="navbarNav"
        >
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link" href="home.html">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.html">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="collection.html">Collection</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php">Data</a>
            </li>
          </ul>
        <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>
  <!-- Navbar end -->

  <main class="container mt-5 pt-5">
    <div class="d-flex justify-content-between align-items-center mb-4 mt-5">
      <h1 class="fw-bold fs-3 text-success">Data Tanaman</h1>
      <a  class="btn btn-primary" href="create.php">+ Tambah Tanaman</a>
    </div>

    <div class="table-responsive shadow-sm rounded">
      <table class="table table-striped table-hover align-middle mb-5">
        <thead class="table-success">
          <tr>
            <th>No</th>
            <th>ID</th>
            <th>Nama Tanaman</th>
            <th>Harga (Rp)</th>
            <th>Dibuat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="6" class="text-center py-4">Belum ada data.</td></tr>
          <?php else: 
            $no = 1;
            foreach ($rows as $r): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($r['id']) ?></td>
                <td><?= htmlspecialchars($r['nama']) ?></td>
                <td><?= ($r['harga'] !== null && $r['harga'] !== '') ? number_format($r['harga'], 0, ',', '.') : '' ?></td>
                <td><?= htmlspecialchars($r['created_at']) ?></td>
                <td>
                  <div class="d-flex gap-2">
                    <a class="btn btn-warning btn-sm" href="edit.php?id=<?= urlencode($r['id']) ?>">Ubah</a>
                    <a href="#" class="btn btn-danger btn-sm" 
                      onclick="if(confirm('Hapus data ini?')) { 
                        document.getElementById('deleteForm<?= $r['id'] ?>').submit(); 
                      }">Hapus</a>
                    <form id="deleteForm<?= $r['id'] ?>" action="delete.php" method="post" class="d-none">
                      <input type="hidden" name="id" value="<?= htmlspecialchars($r['id']) ?>">
                    </form>
                  </div>
                </td>
              </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
