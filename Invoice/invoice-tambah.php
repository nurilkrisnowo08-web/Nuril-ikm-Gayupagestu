<?php
if (isset($_POST['proses'])) {
    include '../koneksi.php';

  $Nomor = $_POST['Nomor'];
  $IDCustomer = $_POST['IDCustomer'];
  $IDPegawai = $_POST['IDPegawai'];
  $tanggal = $_POST['tanggal'];
  $PPN = $_POST['PPN'];
  $PPH = $_POST['PPH'];
  $Perihal = $_POST['Perihal'];

    mysqli_query($conn, "INSERT INTO invoice VALUES ('$Nomor', '$IDCustomer','$IDPegawai','$tanggal', '$PPN', '$PPH', NULL, '$Perihal',NULL)");
    echo "<script>window.location.href = 'invoicedetail-tambah.php?Nomor=" . $Nomor . "';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Invoice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Tambah Invoice Baru</h1>

        <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">

  <div>
    <label for="Nomor" class="block text-sm font-semibold text-gray-700 mb-1">Nomor</label>
    <input type="text" name="Nomor" id="Nomor" required
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"
           placeholder="Masukkan Nomor"/>
  </div>

  <div>
    <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
    <input type="date" name="tanggal" id="tanggal"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div>
    <label for="IDCustomer" class="block text-sm font-semibold text-gray-700 mb-1">Customer</label>
    <select name="IDCustomer" id="IDCustomer"
            class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium">
      <option selected disabled>---Pilih---</option>
      <?php
      include '../koneksi.php';
      $query = mysqli_query($conn, "SELECT * FROM customer");
      while ($data = mysqli_fetch_array($query)) {
      ?>
        <option value="<?= $data['IDCustomer'] ?>"><?= $data['Nama'] ?></option>
      <?php } ?>
    </select>
  </div>

  <div>
  <label for="IDPegawai" class="block text-sm font-semibold text-gray-700 mb-1">Pegawai</label>
  <select name="IDPegawai" id="IDPegawai"
          class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium">
    <option selected disabled>---Pilih---</option>
    <?php
    // Ril menghapus filter "WHERE Jabatan = 'Pengirim'" agar semua pegawai muncul
    $query = mysqli_query($conn, "SELECT * FROM pegawai ORDER BY Nama ASC");
    while ($data = mysqli_fetch_array($query)) {
    ?>
      <option value="<?= $data['IDPegawai'] ?>"><?= $data['Nama'] ?> (<?= $data['Jabatan'] ?>)</option>
    <?php } ?>
  </select>
</div>


  <div>
    <label for="PPN" class="block text-sm font-semibold text-gray-700 mb-1">PPN 10%</label>
    <input type="number" name="PPN" id="PPN" placeholder="RP.***"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div>
    <label for="PPH" class="block text-sm font-semibold text-gray-700 mb-1">PPH 2%</label>
    <input type="number" name="PPH" id="PPH" placeholder="RP.***"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div class="md:col-span-2">
    <label for="Perihal" class="block text-sm font-semibold text-gray-700 mb-1">Perihal</label>
    <input type="text" name="Perihal" id="Perihal" placeholder="Perihal"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div class="md:col-span-2 flex items-center justify-between pt-4">
    <a href="invoice-lihat.php"
       class="inline-block px-4 py-2 text-sm font-semibold rounded-md bg-gray-200 text-gray-800 
              hover:bg-gray-300 hover:shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5">
      ← Kembali ke daftar
    </a>
    <button type="submit" name="proses"
            class="bg-green-800 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                   hover:bg-green-700 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
      Simpan invoice
    </button>
  </div>
</form>
      </div>
    </main>
  </div>
</div>

</body>
</html>
