<?php
include "koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    mysqli_query($conn, "DELETE FROM pesanan WHERE id = $id");
}

header("Location: data_pesanan.php");
exit;
