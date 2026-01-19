<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';

  $NomorSJ = $_POST['NomorSJ'];
  $IDCustomer = $_POST['IDCustomer'];
  $IDPegawai = $_POST['IDPegawai'];
  $Tgl_Surat = $_POST['Tgl_Surat'];
  $Tgl_Pengirim = $_POST['Tgl_Pengirim'];
  $Jam_Pengirim = $_POST['Jam_Pengirim'];
  $Tgl_Menerima = $_POST['Tgl_Menerima'];
  $Jam_Menerima = $_POST['Jam_Menerima'];

  $query = "INSERT INTO surat_jalan 
            (NomorSJ, IDCustomer, IDPegawai, Tgl_Surat, Tgl_Pengirim, Jam_Pengirim, Tgl_Menerima, Jam_Menerima) 
            VALUES 
            ('$NomorSJ', '$IDCustomer', '$IDPegawai', '$Tgl_Surat', '$Tgl_Pengirim', '$Jam_Pengirim', '$Tgl_Menerima', '$Jam_Menerima')";

  mysqli_query($conn, $query);

  echo "<script>window.location.href = 'produkdetail-tambah.php?NomorSJ=" . $NomorSJ . "';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Tambah Surat Jalan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Tambah Surat Jalan Baru</h1>

  <form action="" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">

  <div>
    <label for="NomorSJ" class="block text-sm font-semibold text-gray-700 mb-1">NomorSJ</label>
    <input type="text" name="NomorSJ" id="NomorSJ" required
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"
           placeholder="Masukkan Nomor"/>
  </div>

  <div>
    <label for="Tgl_Surat" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Surat</label>
    <input type="date" name="Tgl_Surat" id="Tgl_Surat"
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
    <label for="Tgl_Pengirim" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Pengirim</label>
    <input type="date" name="Tgl_Pengirim" id="Tgl_Pengirim"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div>
    <label for="Tgl_Menerima" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Menerima</label>
    <input type="date" name="Tgl_Menerima" id="Tgl_Menerima"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div>
    <label for="Jam_Pengirim" class="block text-sm font-semibold text-gray-700 mb-1">Jam Pengirim</label>
    <input type="time" name="Jam_Pengirim" id="Jam_Pengirim"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>
  
  <div>
    <label for="Jam_Menerima" class="block text-sm font-semibold text-gray-700 mb-1">Jam Menerima</label>
    <input type="time" name="Jam_Menerima" id="Jam_Menerima"
           class="block w-full border border-black rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 p-2 text-sm font-medium"/>
  </div>

  <div class="md:col-span-2 flex items-center justify-between pt-4">
    <a href="suratjalan-lihat.php"
       class="inline-block px-4 py-2 text-sm font-semibold rounded-md bg-gray-200 text-gray-800 
              hover:bg-gray-300 hover:shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5">
      ← Kembali ke daftar
    </a>
    <button type="submit" name="proses"
            class="bg-green-800 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                   hover:bg-green-700 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
      Simpan Surat Jalan
    </button>
  </div>
</form>
      </div>
    </main>
  </div>
</div>

</body>
</html>
