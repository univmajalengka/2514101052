<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_pemesan   = mysqli_real_escape_string($conn, trim($_POST['nama_pemesan']));
    $no_hp          = mysqli_real_escape_string($conn, trim($_POST['no_hp']));
    $tanggal_pesan  = mysqli_real_escape_string($conn, $_POST['tanggal_pesan']);
    $paket_wisata   = mysqli_real_escape_string($conn, $_POST['paket_wisata'] ?? '');
    $jumlah_hari    = max(1, (int) ($_POST['jumlah_hari'] ?? 1));
    $jumlah_peserta = max(1, (int) ($_POST['jumlah_peserta'] ?? 1));

    $akomodasi    = isset($_POST['akomodasi']) ? 'Y' : 'N';
    $transportasi = isset($_POST['transportasi']) ? 'Y' : 'N';
    $makanan      = isset($_POST['makanan']) ? 'Y' : 'N';

    $harga_paket = ($akomodasi === 'Y' ? 1000000 : 0)
                 + ($transportasi === 'Y' ? 1200000 : 0)
                 + ($makanan === 'Y' ? 500000 : 0);

    $total_tagihan = $jumlah_hari * $jumlah_peserta * $harga_paket;

    $sql = "INSERT INTO pesanan (
                nama_pemesan, no_hp, tanggal_pesan, jumlah_hari,
                akomodasi, transportasi, makanan,
                jumlah_peserta, harga_paket, total_tagihan
            ) VALUES (
                '$nama_pemesan', '$no_hp', '$tanggal_pesan', $jumlah_hari,
                '$akomodasi', '$transportasi', '$makanan',
                $jumlah_peserta, $harga_paket, $total_tagihan
            )";

    if (mysqli_query($conn, $sql)) {
        header("Location: data_pesanan.php");
        exit;
    } else {
        echo "Gagal menyimpan pesanan: " . mysqli_error($conn);
    }
}
?>
