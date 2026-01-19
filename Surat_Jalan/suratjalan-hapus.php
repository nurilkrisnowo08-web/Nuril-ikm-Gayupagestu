<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['NomorSJ'])) {
    $NomorSJ=$_GET['NomorSJ'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM surat_jalan WHERE NomorSJ='$NomorSJ'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:suratjalan-lihat.php");
?>