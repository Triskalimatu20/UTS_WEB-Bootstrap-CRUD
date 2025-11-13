<?php
require __DIR__ . '/koneksi.php';

$err = '';
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    exit('ID tidak valid.');
}

// Ambil data lama
try {
    $res = qparams('SELECT id, nama, harga FROM public.tanaman WHERE id=$1', [$id]);
    $row = pg_fetch_assoc($res);
    if (!$row) {
        http_response_code(404);
        exit('Data tidak ditemukan.');
    }
} catch (Throwable $e) {
    exit('Error: ' . htmlspecialchars($e->getMessage()));
}

$nama  = $row['nama'];
$harga = $row['harga'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? '');
    $harga = trim($_POST['harga'] ?? '');

    if ($nama === '') {
      $err = 'Nama wajib diisi.';
    } elseif ($harga !== '' && (!is_numeric($harga) || $harga < 0)) {
      $err = 'Harga harus berupa angka positif atau dikosongi.';
    } else {
        try {
            if ($harga === '') {
                qparams('UPDATE public.tanaman SET nama=$1, harga=NULL WHERE id=$2', [$nama, $id]);
            } else {
                qparams('UPDATE public.tanaman SET nama=$1, harga=$2 WHERE id=$3', [$nama, $harga, $id]);
            }
            header('Location: index.php');
            exit;
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ubah Tanaman</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#e9f4e9; font-family:'Noto Serif Hebrew', serif;">

  <div class="container mt-5">
    <div class="card shadow-lg border-0">
      <div class="card-header text-white text-center" style="background-color:#143214;">
        <h3 class="mb-0">Ubah Data Tanaman</h3>
      </div>
      <div class="card-body p-4">

        <?php if ($err): ?>
          <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($err) ?>
          </div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label fw-semibold">Nama Tanaman</label>
            <input 
              type="text" 
              name="nama" 
              class="form-control" 
              value="<?= htmlspecialchars($nama) ?>" 
              required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Harga (Rp)</label>
            <input 
              type="number" 
              name="harga" 
              class="form-control" 
              value="<?= htmlspecialchars($harga) ?>" 
              step="0.01" 
              min="0">
          </div>

          <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="index.php" class="btn btn-secondary px-4">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
