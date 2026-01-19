<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM pegawai WHERE IDPegawai = '$_GET[IDPegawai]'");
$data = mysqli_fetch_array($query);

?>
<?php
if (isset($_POST['proses'])) {
  include '../koneksi.php';
  $IDPegawai = $_POST['IDPegawai'];
    $Nama = $_POST['Nama'];
    $Jabatan = $_POST['Jabatan'];

  mysqli_query($conn, "UPDATE pegawai SET Nama='$Nama',Jabatan='$Jabatan' WHERE IDPegawai='$IDPegawai'");
  header("location:pegawai-lihat.php");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ubah Pegawai</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 font-sans">

  <div class="flex h-screen overflow-hidden">
    <?php include '../sidebar.php'; ?>

    <div class="flex flex-col flex-1" id="mainContent">
      <?php include '../navbar.php'; ?>

      <main class="flex-1 p-6 overflow-auto bg-gray-50">
        <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
          <h1 class="text-3xl font-bold mb-8 text-indigo-600">Ubah Data Pegawai</h1>

          <form action="" method="post" class="space-y-6">
            <div>
              <label for="IDPegawai" class="block text-sm font-semibold text-gray-700 mb-1">ID Pegawai</label>
              <input type="text" name="IDPegawai" id="IDPegawai" value="<?= htmlspecialchars($data['IDPegawai']) ?>" readonly
                class="block w-full border border-gray-300 rounded-md bg-gray-100 p-2 text-sm font-medium cursor-not-allowed" />
            </div>

            <div>
              <label for="Nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Pegawai</label>
              <input type="text" name="Nama" id="Nama" value="<?= htmlspecialchars($data['Nama']) ?>" placeholder="Masukkan Nama Pegawai" 
                class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium" />
            </div>

           <div>
  <label for="Jabatan" class="block text-sm font-semibold text-gray-700 mb-1">Jabatan</label>
  <select name="Jabatan" id="Jabatan" 
          class="block w-full border border-black rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 text-sm font-medium">
    <option value="" disabled hidden <?= $data['Jabatan'] == '' ? 'selected' : '' ?>>Pilih Jabatan</option>
    <option value="Pengirim" <?= $data['Jabatan'] == 'Pengirim' ? 'selected' : '' ?>>Pengirim</option>
    <option value="Staff" <?= $data['Jabatan'] == 'Staff' ? 'selected' : '' ?>>Staff</option>
    <option value="Kasir" <?= $data['Jabatan'] == 'Kasir' ? 'selected' : '' ?>>Kasir</option>
    <!-- Tambahkan jabatan lain sesuai kebutuhan -->
  </select>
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
    document.getElementById('Nama').value = '';
    document.getElementById('Jabatan').value = '';
  });
</script>
</body>
</html>