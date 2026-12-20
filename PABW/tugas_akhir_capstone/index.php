<?php
include "koneksi.php";
$query_paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Selamat Datang di Wisata Raja Ampat</title>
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
      padding: 26px 20px;
      text-align: center;
    }
    .header h1 {
      margin: 0 0 6px;
      font-size: 28px;
    }
    .header p {
      margin: 0;
      font-size: 15px;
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
    .nav a:hover {
      text-decoration: underline;
    }
    .container {
      max-width: 1050px;
      margin: 24px auto;
      padding: 0 16px;
    }
    .paket-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 18px;
    }
    @media (max-width: 800px) {
      .paket-grid {
        grid-template-columns: 1fr;
      }
    }
    .card {
      background: #fff;
      border: 1px solid #d5dbe1;
      border-radius: 6px;
      padding: 14px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .card img {
      width: 100%;
      height: 170px;
      object-fit: cover;
      border-radius: 4px;
      display: block;
      margin-bottom: 12px;
    }
    .card h3 {
      margin: 0 0 8px;
      font-size: 18px;
    }
    .card p {
      margin: 0 0 10px;
      font-size: 14px;
      line-height: 1.5;
    }
    .yt-link {
      display: inline-block;
      margin-bottom: 12px;
      color: #b91c1c;
      font-size: 13px;
      font-weight: bold;
      text-decoration: none;
    }
    .yt-link:hover {
      text-decoration: underline;
    }
    .btn {
      display: inline-block;
      background: #0f4c5c;
      color: #fff;
      padding: 8px 14px;
      border-radius: 4px;
      text-decoration: none;
      font-size: 14px;
      font-weight: bold;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Selamat Datang di Wisata Raja Ampat</h1>
    <p>Paket Wisata Alam &amp; Bahari Raja Ampat</p>
  </div>

  <div class="nav">
    <a href="index.php">Beranda</a>
    <a href="pemesanan.php">Daftar Paket Wisata</a>
    <a href="data_pesanan.php">Modifikasi Pesanan</a>
  </div>

  <div class="container">
    <h2>Daftar Paket Wisata Raja Ampat</h2>

    <div class="paket-grid">
      <?php while ($row = mysqli_fetch_assoc($query_paket)) : ?>
        <div class="card">
          <div>
            <img src="<?= htmlspecialchars($row['gambar']); ?>" alt="<?= htmlspecialchars($row['nama_paket']); ?>">
            <h3><?= htmlspecialchars($row['nama_paket']); ?></h3>
            <p><?= htmlspecialchars($row['deskripsi']); ?></p>
            <a class="yt-link" href="<?= htmlspecialchars($row['youtube_url']); ?>" target="_blank" rel="noopener noreferrer">
              Link Video YouTube Promosi
            </a>
          </div>
          <div>
            <a class="btn" href="pemesanan.php?paket=<?= urlencode($row['nama_paket']); ?>">Pesan Paket</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>

</body>
</html>
