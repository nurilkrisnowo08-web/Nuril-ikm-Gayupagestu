<!DOCTYPE html>
<style>
    h1, h2 {
        text-align: center;
    }
    .transaction-details {
        margin-bottom: 20px;
    }
    .medicine-list table {
        width: 100%;
        border-collapse: collapse;
    }
    .medicine-list th, .medicine-list td {
        padding: 8px;
        border: 1px solid #ccc;
        text-align: center;
    }
    .total-amount {
        text-align: right;
        margin-top: 20px;
    }
    .ttd1 {
        display: flex;
        align-items: center;
    }
    p {
        margin: 0;
    }
    strong {
        font-weight: bold;
    }
    .kanan {
        margin-left: auto;
    }
    .kanann {
        margin-left: 150px;
    }
    .kanan2 {
        margin-left: 80px;
    }
</style>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT GAYU WICAKSONO</title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body style="font-family: Arial, sans-serif; background-color:rgb(241, 241, 241);">
<div style="max-width: 800px; margin: 0 auto; padding: 20px; background-color: #fff; border: 1px solid #ccc; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM invoice n, customer p WHERE n.IDCustomer=p.IDCustomer AND Nomor = '$_GET[Nomor]'");
$data = mysqli_fetch_array($query);
$tanggal = date('d/m/Y', strtotime($data['tanggal']));
$PPN = $data['PPN'];  // Ambil dari kolom PPN di DB
$PPH = $data['PPH'];  // Ambil dari kolom PPH di DB
?>

<!-- HEADER -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
    <div style="flex: 1;">
        <img src="../img/GAYU.png" alt="Logo" style="width: 80px;">
    </div>
    <div style="flex: 2; text-align: center; font-size: 12px;">
        <strong>CONTRACTOR & GENERAL TRADE<br>
        REPARASI SERVICE AC MOBIL, DLL<br>
        JL. Kramat Kwitang I No. 11, Kel.Kwitang Jakarta Pusat<br>
        TELP. (021) 3910768</strong>
    </div>
    <div style="flex: 1; text-align: right; font-size: 12px;"></div>
</div>

<hr style="height:1px;background-color:#000;margin:10px 0;">

<div style="flex: 1; text-align: right; font-size: 12px;">
    Jakarta, <?php echo $tanggal; ?>
</div>

<div style="font-size: 12px; margin-bottom: 15px;">
    Kepada Yth,<br>
    <?php echo $data['Nama']; ?><br>
    <strong>Perihal :</strong> <?php echo $data['Perihal']; ?>
</div>

<strong>Invoice No. <?php echo $data['Nomor']; ?></strong>

<div class="medicine-list">
    <table>
        <thead>
            <tr>
                <th>Quantity</th>
                <th>Nama Produk</th>
                <th>Satuan Harga</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $Nomor = $_GET['Nomor'];
            $query = mysqli_query($conn, "SELECT B.Nama_Produk, B.Satuan_Harga, DB.Quantity, DB.Total, N.Nomor
                FROM invoice N
                JOIN detail_invoice DB ON N.Nomor = DB.Nomor
                JOIN produk B ON DB.IDProduk = B.IDProduk
                WHERE N.Nomor = '$Nomor'");
            $jumlah_rp = 0;
            $rowCount = 0;

            while ($data = mysqli_fetch_array($query)) {
                $jumlah = $data['Satuan_Harga'] * $data['Quantity'];
                $jumlah_rp += $jumlah;
                $rowCount++;
            ?>
                <tr>
                    <td><?php echo $data['Quantity']; ?></td>
                    <td style="text-align: Center start;"><?php echo $data['Nama_Produk']; ?></td>
                    <td><?php echo number_format($data['Satuan_Harga'], 0, ',', '.'); ?></td>
                    <td><?php echo number_format($data['Total'], 0, ',', '.'); ?></td>
                </tr>
            <?php }

            
            $Subtotal = $jumlah_rp + $PPN + $PPH;
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Jumlah Rp.</strong></td>
                <td><?php echo number_format($jumlah_rp, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>PPN 10%</strong></td>
                <td><?php echo number_format($PPN, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>PPH 2%</strong></td>
                <td><?php echo number_format($PPH, 0, ',', '.'); ?></td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Subtotal</strong></td>
                <td><?php echo number_format($Subtotal, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- TANDA TANGAN -->
<!-- TANDA TANGAN -->
<div style="display: flex; justify-content: flex-start; margin-top: 30px; position: relative;">
    <div style="position: relative; width: 150px; text-align: center;">
        <div style="position: relative; z-index: 2; margin-top: 20px;">
            <strong>Hormat Kami,</strong><br>
            <img src="../img/stempel.png" alt="Stempel" style="width: 105px; opacity: 0.4; position: absolute; top: 0; left: 15px; z-index: 1;">
            <img src="https://th.bing.com/th/id/OIP.Lxrk4mZHg-cMKQEuccKFyQHaGg?rs=1&pid=ImgDetMain&cb=idpwebp1&o=7&rm=3" alt="Tanda Tangan" style="width: 90px;"><br>
            <strong>Wesley Edward Panjaitan</strong>
        </div>
    </div>
</div>


<script>
    window.onload = function() {
        window.print();
    }
</script>
<script src="../js/jquery.min.js"></script>
<script src="../js/popper.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script src="../js/main.js"></script> 
</body>
</html>
