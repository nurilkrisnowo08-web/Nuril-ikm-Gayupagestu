<?php
// include database connection file
include '../koneksi.php';
 
// Get id from URL to delete that user
if (isset($_GET['Nomor'])) {
    $Nomor=$_GET['Nomor'];
}
 
// Delete user row from table based on given id
$result = mysqli_query($conn, "DELETE FROM invoice WHERE Nomor='$Nomor'");
 
// After delete redirect to Home, so that latest user list will be displayed.
header("Location:invoice-lihat.php");
?>