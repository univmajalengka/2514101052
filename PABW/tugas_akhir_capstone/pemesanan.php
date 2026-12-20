<?php
include "koneksi.php";
$q_paket = mysqli_query($conn, "SELECT nama_paket FROM paket_wisata ORDER BY id ASC");
$daftar_paket = [];
while ($p = mysqli_fetch_assoc($q_paket)) {
    $daftar_paket[] = $p['nama_paket'];
}
$paket_awal = isset($_GET['paket']) ? $_GET['paket'] : ($daftar_paket[0] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Pemesanan Paket Wisata Raja Ampat</title>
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
    input[type="number"],
    select {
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
    .checkbox-item:last-child {
      margin-bottom: 0;
    }
    .btn-group {
      margin-top: 18px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .btn-simpan {
      background: #0f4c5c;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
    .btn-hitung {
      background: #2563eb;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }
    .btn-reset {
      background: #dc2626;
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
    <h1>Form Pemesanan Paket Wisata Raja Ampat</h1>
  </div>

  <div class="nav">
    <a href="index.php">Beranda</a>
    <a href="pemesanan.php">Daftar Paket Wisata</a>
    <a href="data_pesanan.php">Modifikasi Pesanan</a>
  </div>

  <div class="container">
    <form id="formPemesanan" action="proses_simpan.php" method="POST" onsubmit="return validasiForm()">
      <label for="nama_pemesan">Nama Pemesan:</label>
      <input type="text" id="nama_pemesan" name="nama_pemesan">

      <label for="no_hp">Nomor HP/Telp:</label>
      <input type="text" id="no_hp" name="no_hp">

      <label for="tanggal_pesan">Tanggal Pesan:</label>
      <input type="date" id="tanggal_pesan" name="tanggal_pesan">

      <label for="jumlah_hari">Waktu Pelaksanaan Perjalanan (Hari):</label>
      <input type="number" id="jumlah_hari" name="jumlah_hari" min="1" value="1" oninput="hitungPaket()">

      <label for="paket_wisata">Pilihan Paket Wisata:</label>
      <select id="paket_wisata" name="paket_wisata">
        <?php foreach ($daftar_paket as $paket) : ?>
          <option value="<?= htmlspecialchars($paket); ?>" <?= ($paket === $paket_awal) ? 'selected' : ''; ?>>
            <?= htmlspecialchars($paket); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Pelayanan Paket Perjalanan:</label>
      <div class="checkbox-group">
        <label class="checkbox-item">
          <input type="checkbox" id="akomodasi" name="akomodasi" value="Y" onchange="hitungPaket()">
          Penginapan / Akomodasi (Rp 1.000.000)
        </label>
        <label class="checkbox-item">
          <input type="checkbox" id="transportasi" name="transportasi" value="Y" onchange="hitungPaket()">
          Transportasi (Rp 1.200.000)
        </label>
        <label class="checkbox-item">
          <input type="checkbox" id="makanan" name="makanan" value="Y" onchange="hitungPaket()">
          Servis / Makan (Rp 500.000)
        </label>
      </div>

      <label for="jumlah_peserta">Jumlah Peserta:</label>
      <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" value="1" oninput="hitungPaket()">

      <label for="harga_paket">Harga Paket Perjalanan:</label>
      <input type="number" id="harga_paket" name="harga_paket" value="0" readonly>

      <label for="total_tagihan">Jumlah Tagihan:</label>
      <input type="number" id="total_tagihan" name="total_tagihan" value="0" readonly>

      <div class="btn-group">
        <button type="submit" class="btn-simpan">Simpan</button>
        <button type="button" class="btn-hitung" onclick="hitungPaket()">Hitung</button>
        <button type="reset" class="btn-reset" onclick="setTimeout(hitungPaket, 10)">Reset</button>
      </div>
    </form>
  </div>

  <script>
    function hitungPaket() {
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

    function validasiForm() {
      const nama = document.getElementById("nama_pemesan").value.trim();
      const hp = document.getElementById("no_hp").value.trim();
      const tgl = document.getElementById("tanggal_pesan").value.trim();
      const hari = parseInt(document.getElementById("jumlah_hari").value, 10) || 0;
      const peserta = parseInt(document.getElementById("jumlah_peserta").value, 10) || 0;

      hitungPaket();
      const hargaPaket = parseInt(document.getElementById("harga_paket").value, 10) || 0;

      if (!nama || !hp || !tgl || hari < 1 || peserta < 1) {
        alert("Data form pemesanan harus terisi lengkap.");
        return false;
      }

      if (hargaPaket <= 0) {
        alert("Pilih minimal satu pelayanan paket perjalanan.");
        return false;
      }

      return true;
    }

    hitungPaket();
  </script>

</body>
</html>
