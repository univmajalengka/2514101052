<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$q_data = mysqli_query($conn, "SELECT * FROM pesanan WHERE id = $id LIMIT 1");
$data = mysqli_fetch_assoc($q_data);

if (!$data) {
    echo "Data pesanan tidak ditemukan.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_pemesan   = mysqli_real_escape_string($conn, trim($_POST['nama_pemesan']));
    $no_hp          = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $tanggal_pesan  = mysqli_real_escape_string($conn, $_POST['tanggal_pesan']);
    $jumlah_hari    = max(1, (int) ($_POST['jumlah_hari'] ?? 1));
    $jumlah_peserta = max(1, (int) ($_POST['jumlah_peserta'] ?? 1));

    $akomodasi    = isset($_POST['akomodasi']) ? 'Y' : 'N';
    $transportasi = isset($_POST['transportasi']) ? 'Y' : 'N';
    $makanan      = isset($_POST['makanan']) ? 'Y' : 'N';

    $harga_paket = ($akomodasi === 'Y' ? 1000000 : 0)
                 + ($transportasi === 'Y' ? 1200000 : 0)
                 + ($makanan === 'Y' ? 500000 : 0);

    $total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

    $update = mysqli_query($conn, "UPDATE pesanan SET
        nama_pemesan = '$nama_pemesan',
        no_hp = '$no_hp',
        tanggal_pesan = '$tanggal_pesan',
        jumlah_hari = $jumlah_hari,
        akomodasi = '$akomodasi',
        transportasi = '$transportasi',
        makanan = '$makanan',
        jumlah_peserta = $jumlah_peserta,
        harga_paket = $harga_paket,
        total_tagihan = $total_tagihan
        WHERE id = $id");

    if ($update) {
        header("Location: data_pesanan.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Pesanan Paket Wisata Raja Ampat</title>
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
      max-width: 680px;
      margin: 24px auto;
      background: #fff;
      padding: 22px;
      border-radius: 6px;
      border: 1px solid #d5dbe1;
    }
    label {
      display: block;
      font-weight: bold;
      margin-top: 12px;
      margin-bottom: 5px;
    }
    input[type="text"],
    input[type="date"],
    input[type="number"] {
      width: 100%;
      padding: 9px;
      border: 1px solid #bbb;
      border-radius: 4px;
      box-sizing: border-box;
    }
    .checkbox-group {
      margin-top: 8px;
      padding: 10px;
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 4px;
    }
    .checkbox-item {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      font-weight: normal;
    }
    .btn-simpan {
      margin-top: 18px;
      background: #0f4c5c;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Edit Pemesanan Paket Wisata Raja Ampat</h1>
  </div>

  <div class="nav">
    <a href="index.php">Beranda</a>
    <a href="pemesanan.php">Daftar Paket Wisata</a>
    <a href="data_pesanan.php">Modifikasi Pesanan</a>
  </div>

  <div class="container">
    <form method="POST" onsubmit="return validasiEdit()">
      <label for="nama_pemesan">Nama Pemesan:</label>
      <input type="text" id="nama_pemesan" name="nama_pemesan" value="<?= htmlspecialchars($data['nama_pemesan']); ?>">

      <label for="no_hp">Nomor HP/Telp:</label>
      <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data['no_hp']); ?>">

      <label for="tanggal_pesan">Tanggal Pesan:</label>
      <input type="date" id="tanggal_pesan" name="tanggal_pesan" value="<?= htmlspecialchars($data['tanggal_pesan']); ?>">

      <label for="jumlah_hari">Waktu Pelaksanaan Perjalanan (Hari):</label>
      <input type="number" id="jumlah_hari" name="jumlah_hari" min="1" value="<?= (int) $data['jumlah_hari']; ?>" oninput="hitungEdit()">

      <label>Pelayanan Paket Perjalanan:</label>
      <div class="checkbox-group">
        <label class="checkbox-item">
          <input type="checkbox" id="akomodasi" name="akomodasi" value="Y" <?= ($data['akomodasi'] === 'Y') ? 'checked' : ''; ?> onchange="hitungEdit()">
          Penginapan / Akomodasi (Rp 1.000.000)
        </label>
        <label class="checkbox-item">
          <input type="checkbox" id="transportasi" name="transportasi" value="Y" <?= ($data['transportasi'] === 'Y') ? 'checked' : ''; ?> onchange="hitungEdit()">
          Transportasi (Rp 1.200.000)
        </label>
        <label class="checkbox-item">
          <input type="checkbox" id="makanan" name="makanan" value="Y" <?= ($data['makanan'] === 'Y') ? 'checked' : ''; ?> onchange="hitungEdit()">
          Servis / Makan (Rp 500.000)
        </label>
      </div>

      <label for="jumlah_peserta">Jumlah Peserta:</label>
      <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" value="<?= (int) $data['jumlah_peserta']; ?>" oninput="hitungEdit()">

      <label for="harga_paket">Harga Paket Perjalanan:</label>
      <input type="number" id="harga_paket" name="harga_paket" value="<?= (int) $data['harga_paket']; ?>" readonly>

      <label for="total_tagihan">Jumlah Tagihan:</label>
      <input type="number" id="total_tagihan" name="total_tagihan" value="<?= (int) $data['total_tagihan']; ?>" readonly>

      <button type="submit" class="btn-simpan">Simpan Perubahan</button>
    </form>
  </div>

  <script>
    function hitungEdit() {
      const hargaInap = document.getElementById("akomodasi").checked ? 1000000 : 0;
      const hargaTrans = document.getElementById("transportasi").checked ? 1200000 : 0;
      const hargaMakan = document.getElementById("makanan").checked ? 500000 : 0;

      const hargaPaket = hargaInap + hargaTrans + hargaMakan;
      const hari = parseInt(document.getElementById("jumlah_hari").value, 10) || 0;
      const peserta = parseInt(document.getElementById("jumlah_peserta").value, 10) || 0;
      const totalTagihan = hari * peserta * hargaPaket;

      document.getElementById("harga_paket").value = hargaPaket;
      document.getElementById("total_tagihan").value = totalTagihan;
    }

    function validasiEdit() {
      const nama = document.getElementById("nama_pemesan").value.trim();
      const hp = document.getElementById("no_hp").value.trim();
      const tgl = document.getElementById("tanggal_pesan").value.trim();
      hitungEdit();
      const hargaPaket = parseInt(document.getElementById("harga_paket").value, 10) || 0;

      if (!nama || !hp || !tgl || hargaPaket <= 0) {
        alert("Data form pemesanan harus terisi lengkap.");
        return false;
      }
      return true;
    }

    hitungEdit();
  </script>

</body>
</html>
