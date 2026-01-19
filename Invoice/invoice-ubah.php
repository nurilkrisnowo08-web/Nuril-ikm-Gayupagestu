<?php
include '../koneksi.php';

if (!isset($_GET['Nomor'])) {
  header("location:invoice-lihat.php");
  exit();
}

$Nomor = $_GET['Nomor'];
$query = mysqli_query($conn, "SELECT * FROM invoice WHERE Nomor = '$Nomor'");
if (mysqli_num_rows($query) == 0) {
  header("location:invoice-lihat.php");
  exit();
}

$data = mysqli_fetch_assoc($query);

if (isset($_POST['proses'])) {
  $IDCustomer = $_POST['IDCustomer'];
  $IDPegawai = $_POST['IDPegawai'];
  $tanggal = $_POST['tanggal'];
  $PPN = $_POST['PPN'];
  $PPH = $_POST['PPH'];
  $Perihal = $_POST['Perihal'];

  mysqli_query($conn, "UPDATE invoice SET IDCustomer='$IDCustomer', IDPegawai='$IDPegawai', tanggal='$tanggal', PPN='$PPN', PPH='$PPH', Perihal='$Perihal' WHERE Nomor='$Nomor'");
  echo "<script>window.location.href = 'invoice-lihat.php?Nomor=" . $Nomor . "';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ubah Invoice</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

<div class="flex h-screen overflow-hidden">
  <?php include '../sidebar.php'; ?>

  <div class="flex flex-col flex-1" id="mainContent">
    <?php include '../navbar.php'; ?>

    <main class="flex-1 p-6 overflow-auto bg-gray-50">
      <div class="max-w-4xl mx-auto bg-white p-8 rounded-2xl shadow-lg ring-1 ring-gray-200">
        <h1 class="text-3xl font-bold mb-8 text-indigo-600">Ubah Invoice</h1>

        <form method="POST" class="space-y-6" id="formInvoice">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor Invoice</label>
      <input type="text" name="Nomor" value="<?= htmlspecialchars($data['Nomor']) ?>" disabled
             class="w-full border bg-gray-100 border-black rounded-md p-2 text-sm font-medium cursor-not-allowed"/>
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
      <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
      <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">PPN 10%</label>
      <input type="number" id="PPN" name="PPN" value="<?= $data['PPN'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div>
      <label class="block text-sm font-semibold text-gray-700 mb-1">PPH 2%</label>
      <input type="number" id="PPH" name="PPH" value="<?= $data['PPH'] ?>"
             class="w-full border border-black rounded-md p-2 text-sm font-medium"/>
    </div>

    <div class="md:col-span-2">
      <label class="block text-sm font-semibold text-gray-700 mb-1">Perihal</label>
      <input type="text" id="Perihal" name="Perihal" value="<?= $data['Perihal'] ?>"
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
    document.getElementById('PPN').value = '';
    document.getElementById('PPH').value = '';
    document.getElementById('Perihal').value = '';
  });
</script>

</body>
</html>
