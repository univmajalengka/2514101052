<?php
include "koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pesanan - Wisata Raja Ampat</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f2f4f7;
      color: #222;
    }
    .header {
      background: #0f4c5c;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .nav {
      background: #09323d;
      padding: 12px 20px;
    }
    .nav a {
      color: #fff;
      text-decoration: none;
      margin-right: 18px;
      font-weight: bold;
    }
    .container {
      max-width: 1150px;
      margin: 24px auto;
      padding: 0 16px;
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }
    th, td {
      border: 1px solid #d5dbe1;
      padding: 10px;
      text-align: left;
      font-size: 14px;
    }
    th {
      background: #0f4c5c;
      color: #fff;
    }
    .btn-edit {
      display: inline-block;
      background: #2563eb;
      color: #fff;
      padding: 6px 12px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 13px;
      margin-right: 6px;
    }
    .btn-hapus {
      display: inline-block;
      background: #dc2626;
      color: #fff;
      padding: 6px 12px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 13px;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Daftar Pesanan Paket Wisata Raja Ampat</h1>
  </div>

  <div class="nav">
    <a href="index.php">Beranda</a>
    <a href="pemesanan.php">Daftar Paket Wisata</a>
    <a href="data_pesanan.php">Modifikasi Pesanan</a>
  </div>

  <div class="container">
    <h2>Daftar Pesanan</h2>
    <table>
      <thead>
        <tr>
          <th>Nama</th>
          <th>Phone</th>
          <th>Jumlah Peserta</th>
          <th>Jumlah Hari</th>
          <th>Akomodasi</th>
          <th>Transportasi</th>
          <th>Service/Makanan</th>
          <th>Harga Paket</th>
          <th>Total Tagihan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) : ?>
          <tr>
            <td><?= htmlspecialchars($row['nama_pemesan']); ?></td>
            <td><?= htmlspecialchars($row['no_hp']); ?></td>
            <td><?= (int) $row['jumlah_peserta']; ?></td>
            <td><?= (int) $row['jumlah_hari']; ?></td>
            <td><?= htmlspecialchars($row['akomodasi']); ?></td>
            <td><?= htmlspecialchars($row['transportasi']); ?></td>
            <td><?= htmlspecialchars($row['makanan']); ?></td>
            <td><?= number_format($row['harga_paket'], 0, ',', '.'); ?></td>
            <td><?= number_format($row['total_tagihan'], 0, ',', '.'); ?></td>
            <td>
              <a class="btn-edit" href="edit_pesanan.php?id=<?= (int) $row['id']; ?>">Edit</a>
              <a class="btn-hapus" href="hapus_pesanan.php?id=<?= (int) $row['id']; ?>" onclick="return confirm('Anda yakin akan hapus?');">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
