<?php
if (isset($_POST['proses'])) {
    include '../koneksi.php';

    $IDCustomer = $_POST['IDCustomer'];
    $Nama = $_POST['Nama'];
    $Alamat = $_POST['Alamat'];

    mysqli_query($conn, "INSERT INTO customer VALUES('$IDCustomer','$Nama','$Alamat')");
    header("location:customer-lihat.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Customer</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Tambah Customer Baru</h1>

        <form action="" method="POST" class="space-y-6">
          <div>
            <label for="IDCustomer" class="block text-sm font-semibold text-gray-700 mb-1">ID Customer</label>
            <input type="text" name="IDCustomer" id="IDCustomer" placeholder="Masukkan ID Customer" required
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Customer</label>
            <input type="text" name="Nama" id="Nama" placeholder="Masukkan Nama Customer" 
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium"/>
          </div>

          <div>
            <label for="Alamat" class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
            <textarea name="Alamat" id="Alamat" rows="3" placeholder="Masukkan Alamat Customer" 
                      class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium resize-none"></textarea>
          </div>

          <div class="flex items-center justify-between pt-4">
            <a href="customer-lihat.php" 
               class="inline-block px-4 py-2 text-sm font-semibold rounded-md bg-gray-200 text-gray-800 
                      hover:bg-gray-300 hover:shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5">
              ← Kembali ke daftar
            </a>
            <button type="submit" name="proses"
                    class="bg-green-800 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                           hover:bg-green-700 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
              Simpan Customer
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>

</body>
</html>
