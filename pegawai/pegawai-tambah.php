<?php
if (isset($_POST['proses'])){
    include '../koneksi.php';
  
    $IDPegawai = $_POST['IDPegawai'];
    $Nama = $_POST['Nama'];
    $Jabatan = $_POST['Jabatan'];
    
    mysqli_query($conn, "INSERT INTO pegawai VALUES('$IDPegawai','$Nama','$Jabatan')");
    header("location:pegawai-lihat.php");

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pegawai - Tambah</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Tambah Pegawai Baru</h1>

        <form action="" method="POST" class="space-y-6">
          <div>
            <label for="IDPegawai" class="block text-sm font-semibold text-gray-700 mb-1">ID Pegawai</label>
            <input type="text" name="IDPegawai" id="IDPegawai" placeholder="Masukkan ID Pegawai" required
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium" />
          </div>

          <div>
            <label for="Nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Pegawai</label>
            <input type="text" name="Nama" id="Nama" placeholder="Masukkan Nama Pegawai" 
                   class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium" />
          </div>

          <div>
  <label for="Jabatan" class="block text-sm font-semibold text-gray-700 mb-1">Jabatan</label>
  <select name="Jabatan" id="Jabatan" 
          class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium">
    <option value="" disabled selected hidden>Pilih Jabatan</option>
    <option value="Pengirim">Pengirim</option>
    <option value="Kasir">Kasir</option>
    <option value="Staff">Staff</option>
    
    <!-- Tambahkan opsi lain sesuai kebutuhan -->
  </select>
</div>


          <div class="flex items-center justify-between pt-4">
            <a href="pegawai-lihat.php"
               class="inline-block px-4 py-2 text-sm font-semibold rounded-md bg-gray-200 text-gray-800 
                      hover:bg-gray-300 hover:shadow-md transition duration-200 ease-in-out transform hover:-translate-y-0.5">
              ← Kembali ke daftar
            </a>
            <button type="submit" name="proses"
                    class="bg-green-800 text-white px-6 py-2 rounded-md shadow-md text-sm font-semibold
                           hover:bg-green-700 hover:shadow-lg transition duration-200 ease-in-out transform hover:-translate-y-1 hover:scale-105">
              Simpan Pegawai
            </button>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>

</body>
</html>
