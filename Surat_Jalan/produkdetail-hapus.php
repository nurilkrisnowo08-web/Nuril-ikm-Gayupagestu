<?php
// include database connection file
include '../koneksi.php';

// Get id from URL to delete that user
if (isset($_GET['NomorSJ']) && isset($_GET['IDProduk'])) {
    $NomorSJ = mysqli_real_escape_string($conn, $_GET['NomorSJ']);
    $IDProduk = mysqli_real_escape_string($conn, $_GET['IDProduk']);
    
    // Delete user row from table based on given id with LIMIT 1
    $result = mysqli_query($conn, "DELETE FROM detail_produk WHERE NomorSJ = '$NomorSJ' AND IDProduk = '$IDProduk' LIMIT 1");
header("Location: produkdetail-lihat.php?NomorSJ=$NomorSJ");
}
?>
