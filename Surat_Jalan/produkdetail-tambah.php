<?php
include '../koneksi.php';

// Validasi dan sanitasi input GET
if (!isset($_GET['NomorSJ'])) {
    die("NomorSJ invoice tidak ditemukan.");
}

$NomorSJ = mysqli_real_escape_string($conn, $_GET['NomorSJ']);

// Ambil detail surat jalan
$invoiceQuery = mysqli_query($conn, "SELECT SJ.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai 
    FROM surat_jalan SJ
    JOIN customer ON SJ.IDCustomer = customer.IDCustomer 
    JOIN pegawai ON SJ.IDPegawai = pegawai.IDPegawai 
    WHERE NomorSJ = '$NomorSJ'");

if (!$invoiceQuery || mysqli_num_rows($invoiceQuery) === 0) {
    die("Data Surat Jalan tidak ditemukan.");
}

$invoice = mysqli_fetch_array($invoiceQuery);

// Proses form
if (isset($_POST['proses'])) {
    $IDProduk = mysqli_real_escape_string($conn, $_POST['IDProduk']);
    $Jumlah = (int) $_POST['Jumlah'];
    $Keterangan = mysqli_real_escape_string($conn, $_POST['Keterangan']);

    if ($Jumlah <= 0) {
        echo "Jumlah harus lebih dari 0.";
    } else {
        $simpan = mysqli_query($conn, "INSERT INTO detail_produk (NomorSJ, IDProduk, Jumlah, Keterangan) 
                                       VALUES('$NomorSJ', '$IDProduk', '$Jumlah', '$Keterangan')");

        if ($simpan) {
            header("Location: produkdetail-lihat.php?NomorSJ=$NomorSJ");
            exit;
        } else {
            echo "Gagal menambah data. Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Detail Produk - <?= htmlspecialchars($NomorSJ) ?></title>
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
                    <h1 class="text-3xl font-semibold text-gray-900">Detail Produk: <span class="text-blue-600"><?= htmlspecialchars($NomorSJ) ?></span></h1>
                    <p class="text-sm text-gray-500 mt-1">Menambahkan produk ke Surat Jalan yang sedang aktif</p>
                </header>

                <!-- Informasi Surat Jalan -->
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

                <!-- Form Tambah Produk -->
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="NomorSJ" value="<?= htmlspecialchars($NomorSJ) ?>" />

                    <div>
                        <label for="IDProduk" class="block mb-2 text-sm font-medium text-gray-700">Pilih Produk</label>
                        <select id="IDProduk" name="IDProduk" required
                            class="w-full h-12 border-2 border-gray-400 rounded-md shadow-sm px-3 text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600 transition">
                            <option value="" disabled selected>-- Pilih Produk --</option>
                            <?php
                            $produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY Nama_Produk ASC");
                            while ($row = mysqli_fetch_array($produk)) {
                                echo "<option value='{$row['IDProduk']}' data-harga='{$row['Satuan_Harga']}'>" .
                                    htmlspecialchars($row['Nama_Produk']) . " - Rp " . number_format($row['Satuan_Harga'], 0, ',', '.') .
                                    "</option>";
                            }
                            ?>
                        </select>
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>
