<?php
// --- KONFIGURASI KONEKSI POSTGRESQL ---
$host = 'localhost';
$port = '5432';
$dbname = 'db_plantsavenue';  // ganti sesuai nama database kamu
$user = 'postgres';
$pass = 'Triskapostgre20#';

// Membuat koneksi
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");
if (!$conn) {
    die('Koneksi gagal: ' . pg_last_error());
}

// Set encoding UTF-8
pg_set_client_encoding($conn, 'UTF8');

// Ambil data dari tabel coba_plants
$sql = 'SELECT 
            "ID" AS "id",
            "Name" AS "nama_tanaman",
            "Price" AS "harga"
        FROM "collection"
        ORDER BY "ID" ASC';

$result = pg_query($conn, $sql);
if (!$result) {
    die('Query gagal: ' . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tanaman Hias</title>

    <style>
        body {
            font-family: "Noto Serif Hebrew";
            background-color: #e9f4e9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h1 {
            text-align: center;
            padding: 20px;
            color: #143214;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background-color: #fff;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #456645;
            color: #fff;
        }
    </style>

</head>
<body>
    <h1>Daftar Tanaman Hias</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>ID</th>
            <th>Nama Tanaman</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php 
        $i = 1; 
        while ($row = pg_fetch_assoc($result)): 
        ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= str_pad($row["id"], 3, "0", STR_PAD_LEFT); ?></td>
            <td><?= htmlspecialchars($row["nama_tanaman"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>IDR <?= number_format($row["harga"]); ?></td>
            <td>
                <a href="#">Edit</a>
                <a href="#">Hapus</a>
            </td>
        </tr>
        <?php 
        $i++; 
        endwhile; 
        ?>
    </table>
</body>
</html>

<?php
pg_free_result($result);
pg_close($conn);
?>
