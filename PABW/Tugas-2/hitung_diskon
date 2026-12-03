<?php
// Membuat fungsi untuk menghitung diskon
function hitungDiskon($totalBelanja) {
    $diskon = 0;
    if ($totalBelanja >= 100000) {
        $diskon = 0.1 * $totalBelanja; // Diskon 10% untuk total belanja >= Rp. 100.000[span_0](start_span)[span_0](end_span)
    } else if ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja; // Diskon 5% untuk total belanja >= Rp. 50.000[span_1](start_span)[span_1](end_span)
    }
    return $diskon;
}

// Memanggil fungsi dengan contoh total belanja Rp. 120.000[span_2](start_span)[span_2](end_span)
$totalBelanja = 120000; 
$diskon = hitungDiskon($totalBelanja);

echo "Total belanja: Rp. " . number_format($totalBelanja, 0, ',', '.') . "<br>";
echo "Diskon: Rp. " . number_format($diskon, 0, ',', '.') . "<br>";
echo "Total yang harus dibayar: Rp. " . number_format(($totalBelanja - $diskon), 0, ',', '.') . "<br>";
?>
