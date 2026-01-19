<?php
include '../koneksi.php';

if (!isset($_GET['Nomor']) || !isset($_GET['IDProduk'])) {
    die("Nomor invoice atau produk tidak ditemukan.");
}

$Nomor = $_GET['Nomor'];
$IDProduk = $_GET['IDProduk'];

// Ambil data invoice & join customer, pegawai
$invoice = mysqli_fetch_array(mysqli_query($conn, "SELECT invoice.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai FROM invoice 
JOIN customer ON invoice.IDCustomer = customer.IDCustomer 
JOIN pegawai ON invoice.IDPegawai = pegawai.IDPegawai WHERE Nomor = '$Nomor'"));

// Ambil data detail invoice yang akan diedit
$detail = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM detail_invoice WHERE Nomor = '$Nomor' AND IDProduk = '$IDProduk'"));

if (!$detail) {
    die("Detail invoice tidak ditemukan.");
}

if (isset($_POST['proses'])) {
    $Quantity = $_POST['Quantity'];
    $Total = $_POST['Total'];

    // Update data detail_invoice
    $update = mysqli_query($conn, "UPDATE detail_invoice SET Quantity = '$Quantity', Total = '$Total' WHERE Nomor = '$Nomor' AND IDProduk = '$IDProduk'");

    if ($update) {
        header("Location: invoicedetail-lihat.php?Nomor=$Nomor");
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
    <title>Edit Detail Invoice - <?= htmlspecialchars($Nomor) ?></title>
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
                    <h1 class="text-3xl font-semibold text-gray-900">Edit Detail Invoice: <span class="text-blue-600"><?= htmlspecialchars($Nomor) ?></span></h1>
                    <p class="text-sm text-gray-500 mt-1">Mengubah produk pada invoice yang sedang aktif</p>
                </header>

                <!-- Informasi Invoice (Readonly) -->
                <section class="mb-10">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Invoice</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Kolom Kiri -->
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="date" readonly value="<?= htmlspecialchars($invoice['tanggal']) ?>"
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
                                <label class="block text-sm font-medium text-gray-700">Alamat</label>
                                <textarea readonly rows="1"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 py-2 shadow-sm text-gray-900 focus:outline-none"><?= htmlspecialchars($invoice['Alamat']) ?></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">PPN (%)</label>
                                    <input type="text" readonly value="<?= htmlspecialchars($invoice['PPN']) ?>"
                                        class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">PPH (%)</label>
                                    <input type="text" readonly value="<?= htmlspecialchars($invoice['PPH']) ?>"
                                        class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Perihal</label>
                                <input type="text" readonly value="<?= htmlspecialchars($invoice['Perihal']) ?>"
                                    class="mt-1 w-full h-12 bg-gray-100 border border-gray-300 rounded-md px-3 shadow-sm text-gray-900 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Form Edit Produk -->
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="Nomor" value="<?= htmlspecialchars($Nomor) ?>" />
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
                        <label for="Quantity" class="block mb-2 text-sm font-medium text-gray-700">Quantity</label>
                        <input
                            type="number"
                            id="Quantity"
                            name="Quantity"
                            min="1"
                            required
                            placeholder="Masukkan jumlah produk"
                            class="w-full h-12 border-2 border-gray-400 rounded-md shadow-sm px-3 text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600 transition"
                            value="<?= htmlspecialchars($detail['Quantity']) ?>"
                        />
                    </div>

                    <div>
                        <label for="TotalFormatted" class="block mb-2 text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="text" id="TotalFormatted" readonly
                            class="w-full h-12 border border-gray-300 rounded-md shadow-sm px-3 bg-gray-100 text-gray-900 focus:outline-none" 
                            value="" />
                        <input type="hidden" name="Total" id="Total" value="<?= htmlspecialchars($detail['Total']) ?>" />
                    </div>

                    <div class="flex justify-end space-x-4 pt-4">
                        <a href="invoicedetail-lihat.php?Nomor=<?= urlencode($Nomor) ?>"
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

    <script>
        // Ambil elemen yang diperlukan
        const inputQuantity = document.getElementById("Quantity");
        const inputTotal = document.getElementById("Total");
        const inputTotalFormatted = document.getElementById("TotalFormatted");

        // Ambil harga satuan produk (dari database via PHP)
        const hargaSatuan = <?= json_encode((float) ($detail['Total'] / $detail['Quantity'])) ?> || 0;

        // Fungsi format rupiah tanpa koma dan desimal
        function formatRupiah(angka) {
            if (!angka) return '';
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Fungsi hitung total
        function hitungTotal() {
            const quantity = parseInt(inputQuantity.value) || 0;
            const total = hargaSatuan * quantity;
            inputTotal.value = total;
            inputTotalFormatted.value = formatRupiah(total);
        }

        // Event listener untuk update total saat quantity berubah
        inputQuantity.addEventListener("input", hitungTotal);

        // Inisialisasi tampilan total saat halaman load
        window.onload = hitungTotal;
    </script>

</body>
</html>
