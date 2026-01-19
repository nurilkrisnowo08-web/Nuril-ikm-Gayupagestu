<?php
if (isset($_POST['proses'])) {
    include '../koneksi.php';

    $IDProduk = $_POST['IDProduk'];
    $Nama_Produk = $_POST['Nama_Produk'];
    $Satuan_Produk = $_POST['Satuan_Produk'];
    $Satuan_Harga = $_POST['Satuan_Harga'];

    mysqli_query($conn, "INSERT INTO produk VALUES('$IDProduk','$Nama_Produk','$Satuan_Produk','$Satuan_Harga')");
    header("location:produk-lihat.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Tambah Produk Baru</h1>

        <form action="" method="POST" class="space-y-6">
          <div>
            <label for="IDProduk" class="block text-sm font-semibold text-gray-700 mb-1">ID Produk</label>
            <input type="text" name="IDProduk" id="IDProduk" placeholder="Masukkan ID Produk" required
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Nama_Produk" class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
            <input type="text" name="Nama_Produk" id="Nama_Produk" placeholder="Masukkan Nama Produk" 
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Satuan_Produk" class="block text-sm font-semibold text-gray-700 mb-1">Satuan Produk</label>
            <input type="number" name="Satuan_Produk" id="Satuan_Produk" placeholder="Masukkan Jumlah Satuan" 
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Satuan_Harga" class="block text-sm font-semibold text-gray-700 mb-1">Satuan Harga</label>
            <input type="number" name="Satuan_Harga" id="Satuan_Harga" placeholder="Masukkan Harga per Satuan" 
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div class="flex items-center justify-between pt-4">
            <a href="produk-lihat.php" 
               class="inline-block px-4 py-2 text-sm font-semibold rounded-md bg-gray-200 text-gray-800 
                      hover:bg-gray-300 hover:shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5">
              ← Kembali ke daftar
            </a>
            <button type="submit" name="proses"
                    class="bg-green-800 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                           hover:bg-green-700 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
              Simpan Produk
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>

</body>
</html>