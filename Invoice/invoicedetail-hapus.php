<?php
// include database connection file
include '../koneksi.php';

// Get id from URL to delete that user
if (isset($_GET['Nomor']) && isset($_GET['IDProduk'])) {
    $Nomor = mysqli_real_escape_string($conn, $_GET['Nomor']);
    $IDProduk = mysqli_real_escape_string($conn, $_GET['IDProduk']);
    
    // Delete user row from table based on given id with LIMIT 1
    $result = mysqli_query($conn, "DELETE FROM detail_invoice WHERE Nomor = '$Nomor' AND IDProduk = '$IDProduk' LIMIT 1");

    if ($result) {
        // Calculate new total price after deletion
        $query = "SELECT SUM(Total) AS total FROM detail_invoice WHERE Nomor = '$Nomor'";
        $totalResult = mysqli_query($conn, $query);
        
        if ($totalResult) {
            $row = mysqli_fetch_assoc($totalResult);
            $jumlah_rpBaru = $row['total'] ?? 0;

            // Update total price in nota table
            $updateResult = mysqli_query($conn, "UPDATE invoice SET TotalRp = '$jumlah_rpBaru' WHERE Nomor = '$Nomor'");

            if ($updateResult) {
                // After delete redirect to Home, so that latest user list will be displayed.
                header("Location: invoicedetail-lihat.php?Nomor=$Nomor");
                exit();
            } else {
                echo "Error updating total price: " . mysqli_error($conn);
            }
        } else {
            echo "Error calculating new total: " . mysqli_error($conn);
        }
    } else {
        echo "Error deleting item: " . mysqli_error($conn);
    }
} else {
    echo "Invalid parameters.";
}
?>
