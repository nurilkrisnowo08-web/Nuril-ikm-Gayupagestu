<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['IDProduk'])) {
    $IDProduk=$_GET['IDProduk'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM produk WHERE IDProduk='$IDProduk'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:produk-lihat.php");
?>