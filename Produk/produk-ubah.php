<?php
include '../koneksi.php';

if (!isset($_GET['IDProduk'])) {
    header("location:produk-lihat.php");
    exit();
}

$query = mysqli_query($conn, "SELECT * FROM produk WHERE IDProduk = '$_GET[IDProduk]'");
if (mysqli_num_rows($query) == 0) {
    header("location:produk-lihat.php");
    exit();
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['proses'])) {
    $IDProduk = $_POST['IDProduk'];
    $Nama_Produk = $_POST['Nama_Produk'];
    $Satuan_Produk = $_POST['Satuan_Produk'];
    $Satuan_Harga = $_POST['Satuan_Harga'];

    mysqli_query($conn, "UPDATE produk SET 
        Nama_Produk='$Nama_Produk',
        Satuan_Produk='$Satuan_Produk',
        Satuan_Harga='$Satuan_Harga' 
        WHERE IDProduk='$IDProduk'");
        
    header("location:produk-lihat.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ubah Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Ubah Data Produk</h1>

        <form action="" method="POST" class="space-y-6">
          <div>
            <label for="IDProduk" class="block text-sm font-semibold text-gray-700 mb-1">ID Produk</label>
            <input type="text" id="IDProduk" name="IDProduk" readonly
                   value="<?= htmlspecialchars($data['IDProduk']) ?>"
                   class="block w-full border border-black bg-gray-100 rounded-md shadow-sm p-2 text-sm font-medium cursor-not-allowed"/>
          </div>

          <div>
            <label for="Nama_Produk" class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
            <input type="text" id="Nama_Produk" name="Nama_Produk" 
                   value="<?= htmlspecialchars($data['Nama_Produk']) ?>"
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Satuan_Produk" class="block text-sm font-semibold text-gray-700 mb-1">Satuan Produk</label>
            <input type="number" id="Satuan_Produk" name="Satuan_Produk" 
                   value="<?= htmlspecialchars($data['Satuan_Produk']) ?>"
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Satuan_Harga" class="block text-sm font-semibold text-gray-700 mb-1">Satuan Harga</label>
            <input type="number" id="Satuan_Harga" name="Satuan_Harga" 
                   value="<?= htmlspecialchars($data['Satuan_Harga']) ?>"
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div class="flex items-center justify-between pt-4">
            <button type="button" id="btnReset"
                    class="inline-block px-5 py-2 text-sm font-semibold rounded-md 
                           bg-blue-500 text-white hover:bg-blue-600 shadow-md hover:shadow-lg 
                           transition duration-200 ease-in-out transform hover:-translate-y-0.5">
              Reset
            </button>

            <button type="submit" name="proses"
                    class="bg-yellow-500 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                           hover:bg-yellow-600 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
              Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>
<script>
  document.getElementById('btnReset').addEventListener('click', function () {
    document.getElementById('Nama_Produk').value = '';
    document.getElementById('Satuan_Produk').value = '';
    document.getElementById('Satuan_Harga').value = '';
  });
</script>
</body>
</html>
