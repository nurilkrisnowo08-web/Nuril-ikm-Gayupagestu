<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['IDPegawai'])) {
    $IDPegawai=$_GET['IDPegawai'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM pegawai WHERE IDPegawai='$IDPegawai'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:pegawai-lihat.php");
?>