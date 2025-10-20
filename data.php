<?php
// Koneksi ke database PostgreSQL 
$host = "localhost";
$dbname = "beautyglow";
$user = "postgres";
$password = "092705";

// Membuat koneksi ke PostgreSQL
$conn = pg_connect("host=$host dbname=$dbname user=$user password=$password");

// cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

// Query untuk mengambil data dari tabel TB_produk
$query = 'SELECT * FROM "TB_produk" ORDER BY id';
$result = pg_query($conn, $query);

// cek hasil Query
if (!$result) {
    die("Query gagal: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Produk Beauty Glow</title>
    <style>
        h2 {
        text-align: center;
        color: #cc0066;
        margin-top: 30px;
        }
        table {
        border-collapse: collapse;
        width: 80%;
        margin: 20px auto;
        background-color: #fff5fa;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ffcce0;
        font-size: 1em;
        }
        th {
        background-color: #ffb6d9;
        color: white;
        }
        tr:nth-child(even) {
        background-color: #ffe6f2;
        }
        tr:hover {
        background-color: #ffccdd;
        transition: all 0.2s ease-in-out;
        }
    </style>
</head>
<body>

<h2>Daftar Produk dari Database</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Nama Produk</th>
    <th>Harga</th>
    <th>Stok</th>
    <th>Kategori</th>
  </tr>

  <?php
  // menampilkan data hasil query
  while ($row = pg_fetch_assoc($result)) {
      echo "<tr>";
      echo "<td>" . $row['id'] . "</td>";
      echo "<td>" . $row['nama_produk'] . "</td>";
      echo "<td>Rp " . number_format($row['harga'], 2, ',', '.') . "</td>";
      echo "<td>" . $row['stok'] . "</td>";
      echo "<td>" . $row['kategori'] . "</td>";
      echo "</tr>";
  }

  // menutup koneksi
  pg_close($conn);
  ?>
</table>

</body>
</html>