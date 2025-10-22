<?php
$saldoAwal = 1000000;
$bunga = 0.0025; // 0,25%
$bulan = 11;

// Perhitungan: Saldo Awal + (Saldo Awal * Bunga per bulan * Jumlah bulan)
$saldoAkhir = $saldoAwal + ($saldoAwal * $bunga * $bulan);

echo "Saldo akhir setelah ".$bulan." bulan adalah : Rp. ".$saldoAkhir."";
?>