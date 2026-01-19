<?php
include 'koneksi.php';

$data = [];
$bulan = [];
$penjualan = [];

// Misal: hitung total penjualan dari tabel invoice per bulan
$result = mysqli_query($conn, "
  SELECT DATE_FORMAT(tanggal, '%M %Y') AS bulan, SUM(TotalRp) AS total 
  FROM invoice 
  GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
  ORDER BY tanggal ASC
");

while ($row = mysqli_fetch_assoc($result)) {
  $bulan[] = $row['bulan'];
  $penjualan[] = $row['total'];
}

echo json_encode([
  'labels' => $bulan,
  'data' => $penjualan
]);
?>
