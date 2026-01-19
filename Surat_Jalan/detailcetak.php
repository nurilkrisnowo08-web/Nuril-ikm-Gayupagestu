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
$query = mysqli_query($conn, "SELECT * FROM surat_jalan n, customer p WHERE n.IDCustomer=p.IDCustomer AND NomorSJ = '$_GET[NomorSJ]'");
$data = mysqli_fetch_array($query);
$tanggal = date('d/m/Y', strtotime($data['Tgl_Surat']));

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
    <strong>Alamat :</strong> <?php echo $data['Alamat']; ?>
</div>

<strong>NomorSJ. <?php echo $data['NomorSJ']; ?></strong>

<div class="medicine-list">
    <table>
        <thead>
            <tr>
                <th>Jumlah</th>
                <th>Nama Produk</th>
                <th>Keterangan</th>
                
            </tr>
        </thead>
        <tbody>
            <?php
$NomorSJ = $_GET['NomorSJ'];
$query_detail = mysqli_query($conn, "SELECT B.Nama_Produk, DB.Jumlah, DB.Keterangan
    FROM detail_produk DB
    JOIN produk B ON DB.IDProduk = B.IDProduk
    WHERE DB.NomorSJ = '$NomorSJ'");

while ($row = mysqli_fetch_assoc($query_detail)) {
?>
<tr>
    <td style="text-align: center;"><?php echo htmlspecialchars($row['Jumlah']); ?></td>
    <td style="text-align: center;"><?php echo htmlspecialchars($row['Nama_Produk']); ?></td>
    <td style="text-align: center;"><?php echo htmlspecialchars($row['Keterangan']); ?></td>
</tr>
<?php } ?>


            
        </tbody>
    </table>
</div>

<!-- TANGGAL PENGIRIM DAN MENERIMA -->
<!-- TANGGAL PENGIRIM DAN MENERIMA -->
<?php
// Ambil tanggal pengirim dan menerima dari database (dalam format dd/mm/yyyy)
$tgl_pengirim = !empty($data['Tgl_Pengirim']) ? date('d/m/Y', strtotime($data['Tgl_Pengirim'])) : '-';
$tgl_menerima = !empty($data['Tgl_Menerima']) ? date('d/m/Y', strtotime($data['Tgl_Menerima'])) : '-';
$query = mysqli_query($conn, "SELECT SJ.*, customer.Nama as NamaCustomer, pegawai.Nama as NamaPegawai FROM surat_jalan SJ
JOIN customer ON SJ.IDCustomer = customer.IDCustomer
JOIN pegawai ON SJ.IDPegawai = pegawai.IDPegawai
WHERE NomorSJ = '$_GET[NomorSJ]'");
$data = mysqli_fetch_array($query);

?>

<div style="margin-top: 30px; font-size: 12px;">
    <table style="width: 100%; border-collapse: collapse; border: 1px solid #ccc; text-align: center;">
        <thead>
            <tr>
                <th style="padding: 10px; border: 1px solid #ccc; width: 50%;">Pengirim</th>
                <th style="padding: 10px; border: 1px solid #ccc; width: 50%;">Menerima</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="padding: 12px; border: 1px solid #ccc;"><?php echo $tgl_pengirim; ?></td>
                <td style="padding: 12px; border: 1px solid #ccc;"><?php echo $tgl_menerima; ?></td>
            </tr>
            <tr>
                <!-- Kolom Pengirim -->
                <td style="padding: 60px 10px 10px 10px; border: 1px solid #ccc; position: relative;">
                    <div style="position: relative;">
                        <img src="../img/stempel.png" alt="Stempel" style="width: 100px; opacity: 0.4; position: absolute; top: 0; left: 50%; transform: translateX(-50%); z-index: 1;">
                        <img src="https://th.bing.com/th/id/OIP.DbxuzrB_hZ_TKGbJyuyCtQAAAA?rs=1&pid=ImgDetMain" alt="Tanda Tangan" style="width: 80px; margin-top: 20px;"><br>
                        <strong style="display: block; margin-top: 5px;">( <?php echo $data['NamaPegawai']; ?> )</strong>
                    </div>
                </td>

                <!-- Kolom Penerima -->
                <td style="padding: 60px 10px 10px 10px; border: 1px solid #ccc;">
                    <div>
                        <img src="https://th.bing.com/th/id/OIP.ubxM4q8SmUMnPAwK8EaEOgHaD3?rs=1&pid=ImgDetMain" alt="Tanda Tangan" style="width: 80px; margin-top: 20px;"><br>
                        <strong style="display: block; margin-top: 5px;">( <?php echo $data['NamaCustomer']; ?> )</strong>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>




<!-- TANDA TANGAN -->
<!-- TANDA TANGAN -->
<div style="display: flex; justify-content: flex-start; margin-top: 30px; position: relative;">
    <div style="position: relative; width: 150px; text-align: center;">
        <div style="position: relative; z-index: 2; margin-top: 20px;">
            <strong>Hormat Kami,</strong><br>
            <img src="../img/stempel.png" alt="Stempel" style="width: 105px; opacity: 0.4; position: absolute; top: 0; left: 15px; z-index: 1;">
            <img src="../img/oip.jpg" alt="Tanda Tangan" style="width: 90px;"><br>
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
