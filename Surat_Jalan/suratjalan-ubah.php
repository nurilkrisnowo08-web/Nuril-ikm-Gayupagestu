<?php
include '../koneksi.php';
$query = mysqli_query($conn, "SELECT * FROM surat_jalan WHERE NomorSJ = '$_GET[NomorSJ]'");
$data = mysqli_fetch_array($query);

if (isset($_POST['proses'])) {
  $NomorSJ = $_GET['NomorSJ'];
  $IDCustomer = $_POST['IDCustomer'];
  $IDPegawai = $_POST['IDPegawai'];
  $Tgl_Surat = $_POST['Tgl_Surat'];
  $Tgl_Pengirim = $_POST['Tgl_Pengirim'];
  $Jam_Pengirim = $_POST['Jam_Pengirim'];
  $Tgl_Menerima = $_POST['Tgl_Menerima'];
  $Jam_Menerima = $_POST['Jam_Menerima'];

  mysqli_query($conn, "UPDATE surat_jalan SET 
    IDCustomer='$IDCustomer', 
    IDPegawai='$IDPegawai', 
    Tgl_Surat='$Tgl_Surat',
    Tgl_Pengirim='$Tgl_Pengirim', 
    Jam_Pengirim='$Jam_Pengirim', 
    Tgl_Menerima='$Tgl_Menerima', 
    Jam_Menerima='$Jam_Menerima' 
    WHERE NomorSJ='$NomorSJ'");

  echo "<script>window.location.href = 'suratjalan-lihat.php?NomorSJ=$NomorSJ';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ubah Surat Jalan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Ubah Surat Jalan</h1>

        <form method="POST" class="space-y-6" id="formInvoice">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">NomorSJ</label>
      <input type="text" name="NomorSJ" value="<?= htmlspecialchars($data['NomorSJ']) ?>" disabled
             class="w-full border bg-gray-100 border-black rounded-md p-2 text-sm font-medium cursor-not-allowed"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Surat</label>
      <input type="date" name="Tgl_Surat" value="<?= $data['Tgl_Surat'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Customer</label>
      <select name="IDCustomer" class="w-full border border-black rounded-md p-2 text-sm font-medium">
        <option disabled>Pilih</option>
        <?php
        $customers = mysqli_query($conn, "SELECT * FROM customer");
        while ($c = mysqli_fetch_assoc($customers)) {
          $selected = ($data['IDCustomer'] == $c['IDCustomer']) ? 'selected' : '';
          echo "<option value='{$c['IDCustomer']}' $selected>{$c['Nama']}</option>";
        }
        ?>
      </select>
    </div>

    <div>
  <label class="block text-sm font-semibold text-gray-700 mb-1">Pegawai</label>
  <select name="IDPegawai" class="w-full border border-black rounded-md p-2 text-sm font-medium">
    <option disabled <?= empty($data['IDPegawai']) ? 'selected' : '' ?>>Pilih</option>
    <?php
    $pegawais = mysqli_query($conn, "SELECT * FROM pegawai WHERE Jabatan = 'Pengirim'");
    while ($p = mysqli_fetch_assoc($pegawais)) {
      $selected = ($data['IDPegawai'] == $p['IDPegawai']) ? 'selected' : '';
      echo "<option value='{$p['IDPegawai']}' $selected>{$p['Nama']}</option>";
    }
    ?>
  </select>
</div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Pengirim</label>
      <input type="date" name="Tgl_Pengirim" value="<?= $data['Tgl_Pengirim'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Menerima</label>
      <input type="date" name="Tgl_Menerima" value="<?= $data['Tgl_Menerima'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Pengirim</label>
      <input type="time" id="Jam_Pengirim" name="Jam_Pengirim" value="<?= $data['Jam_Pengirim'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Jam Menerima</label>
      <input type="time" id="Jam_Menerima" name="Jam_Menerima" value="<?= $data['Jam_Menerima'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>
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

<!-- Script reset -->
<script>
  document.getElementById('btnReset').addEventListener('click', function () {
    // Mengosongkan input tertentu
    document.getElementById('Tgl_Surat').value = '';
    document.getElementById('Tgl_Pengirim').value = '';
    document.getElementById('Tgl_Menerima').value = '';
    document.getElementById('Jam_Pengirim').value = '';
    document.getElementById('Jam_Menerima').value = '';
  });
</script>

</body>
</html>
