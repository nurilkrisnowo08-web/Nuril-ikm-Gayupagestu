<?php
include '../koneksi.php';

if (!isset($_GET['NomorSJ']) || !isset($_GET['IDProduk'])) {
    die("NomorSJ atau produk tidak ditemukan.");
}

$NomorSJ = $_GET['NomorSJ'];
$IDProduk = $_GET['IDProduk'];

// Ambil data invoice & join customer, pegawai
$invoice = mysqli_fetch_array(mysqli_query($conn, "SELECT SJ.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai 
    FROM surat_jalan SJ
    JOIN customer ON SJ.IDCustomer = customer.IDCustomer 
    JOIN pegawai ON SJ.IDPegawai = pegawai.IDPegawai 
    WHERE NomorSJ = '$NomorSJ'"));

// Ambil data detail invoice yang akan diedit
$detail = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM detail_produk WHERE NomorSJ = '$NomorSJ' AND IDProduk = '$IDProduk'"));

if (!$detail) {
    die("Detail invoice tidak ditemukan.");
}

if (isset($_POST['proses'])) {
   $IDProduk = mysqli_real_escape_string($conn, $_POST['IDProduk']);
    $Jumlah = (int) $_POST['Jumlah'];
    $Keterangan = mysqli_real_escape_string($conn, $_POST['Keterangan']);

    // Update data detail_invoice
    $update = mysqli_query($conn, "UPDATE detail_produk SET Jumlah = '$Jumlah', Keterangan = '$Keterangan' WHERE NomorSJ = '$NomorSJ' AND IDProduk = '$IDProduk'");

    if ($update) {
        header("Location: produkdetail-lihat.php?NomorSJ=$NomorSJ");
        exit;
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Edit Detail Produk - <?= htmlspecialchars($NomorSJ) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <?php include '../sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Navbar -->
        <?php include '../navbar.php'; ?>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">
            <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8">
                <!-- Header -->
                <header class="mb-8 border-b border-gray-200 pb-4">
                    <h1 class="text-3xl font-semibold text-gray-900">Edit Detail Produk: <span class="text-blue-600"><?= htmlspecialchars($NomorSJ) ?></span></h1>
                    <p class="text-sm text-gray-500 mt-1">Mengubah produk pada Surat Jalan yang sedang aktif</p>
                </header>

                <!-- Informasi Invoice (Readonly) -->
                <section class="mb-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Surat Jalan</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Kolom Kiri -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Surat</label>
                                <input type="date" readonly value="<?= htmlspecialchars($invoice['Tgl_Surat']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Customer</label>
                                <input type="text" readonly value="<?= htmlspecialchars($invoice['NamaCustomer']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Pegawai</label>
                                <input type="text" readonly value="<?= htmlspecialchars($invoice['NamaPegawai']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Pengirim</label>
                                <input type="date" readonly value="<?= htmlspecialchars($invoice['Tgl_Pengirim']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jam Pengirim</label>
                                    <input type="time" readonly value="<?= htmlspecialchars($invoice['Jam_Pengirim']) ?>"
                                        class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Jam Menerima</label>
                                    <input type="time" readonly value="<?= htmlspecialchars($invoice['Jam_Menerima']) ?>"
                                        class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Menerima</label>
                                <input type="date" readonly value="<?= htmlspecialchars($invoice['Tgl_Menerima']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Form Edit Produk -->
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="NomorSJ" value="<?= htmlspecialchars($NomorSJ) ?>" />
                    <input type="hidden" id="IDProduk" name="IDProduk" value="<?= htmlspecialchars($IDProduk) ?>" />

                    <div>
                        <label for="ProdukName" class="block mb-2 text-sm font-medium text-gray-700">Produk</label>
                        <input type="text" id="ProdukName" readonly
                            class="w-full h-12 border border-gray-300 rounded-md shadow-sm px-3 bg-gray-100 text-gray-900"
                            value="<?php
                                $produkName = mysqli_fetch_array(mysqli_query($conn, "SELECT Nama_Produk FROM produk WHERE IDProduk = '$IDProduk'"));
                                echo htmlspecialchars($produkName['Nama_Produk']);
                            ?>" />
                    </div>

                   <div>
                        <label for="Jumlah" class="block mb-2 text-sm font-medium text-gray-700">Jumlah</label>
                        <input
                            type="number"
                            id="Jumlah"
                            name="Jumlah"
                            min="1"
                            required
                            placeholder="Masukkan jumlah produk"
                            class="w-full h-12 border-2 border-gray-400 rounded-md shadow-sm px-3 text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600 transition"
                            value="<?= htmlspecialchars($detail['Jumlah']) ?>"
                        />
                    </div>

                    <div>
                        <label for="Keterangan" class="block mb-2 text-sm font-medium text-gray-700">Keterangan</label>
                        <input
                            type="text"
                            id="Keterangan"
                            name="Keterangan"
                            required
                            placeholder="Masukkan Keterangan produk"
                            class="w-full h-12 border-2 border-gray-400 rounded-md shadow-sm px-3 text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600 transition"
                            value="<?= htmlspecialchars($detail['Keterangan']) ?>"
                        />
                    </div>

                    <div class="flex justify-end space-x-4 pt-4">
                        <a href="produkdetail-lihat.php?NomorSJ=<?= urlencode($NomorSJ) ?>"
                           class="inline-block px-6 py-2 bg-red-600 text-white rounded-md 
                                  hover:bg-red-700 hover:shadow-lg hover:scale-105 
                                  transition duration-300 ease-in-out transform">
                            Batal
                        </a>
                        <button
                            type="submit"
                            name="proses"
                            class="inline-block px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-md 
                                   hover:from-indigo-600 hover:to-blue-600 hover:shadow-lg hover:scale-105 
                                   transition duration-300 ease-in-out transform">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    

</body>
</html>
