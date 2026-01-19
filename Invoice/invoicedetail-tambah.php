<?php
include '../koneksi.php';

if (!isset($_GET['Nomor'])) {
    die("Nomor invoice tidak ditemukan.");
}

$Nomor = $_GET['Nomor'];
$invoice = mysqli_fetch_array(mysqli_query($conn, "SELECT invoice.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai FROM invoice 
JOIN customer ON invoice.IDCustomer = customer.IDCustomer 
JOIN pegawai ON invoice.IDPegawai = pegawai.IDPegawai WHERE Nomor = '$Nomor'"));

if (isset($_POST['proses'])) {
    $IDProduk = $_POST['IDProduk'];
    $Quantity = $_POST['Quantity'];
    $Total = $_POST['Total'];

    $simpan = mysqli_query($conn, "INSERT INTO detail_invoice VALUES('$Nomor', '$IDProduk', '$Quantity', '$Total')");

    if ($simpan) {
        header("Location: invoicedetail-lihat.php?Nomor=$Nomor");
        exit;
    } else {
        echo "Gagal menambah data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Detail Invoice - <?= htmlspecialchars($Nomor) ?></title>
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
                    <h1 class="text-3xl font-semibold text-gray-900">Detail Invoice: <span class="text-blue-600"><?= htmlspecialchars($Nomor) ?></span></h1>
                    <p class="text-sm text-gray-500 mt-1">Menambahkan produk ke invoice yang sedang aktif</p>
                </header>

                <!-- Informasi Invoice (Tampilan Form yang Rapi dan Readonly) -->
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

                <!-- Form Tambah Produk -->
                <form method="POST" class="space-y-6">
                    <input type="hidden" name="Nomor" value="<?= htmlspecialchars($Nomor) ?>" />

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
                        <label for="Quantity" class="block mb-2 text-sm font-medium text-gray-700">Quantity</label>
                        <input
                            type="number"
                            id="Quantity"
                            name="Quantity"
                            min="1"
                            required
                            placeholder="Masukkan jumlah produk"
                            class="w-full h-12 border-2 border-gray-400 rounded-md shadow-sm px-3 text-gray-900 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-600 transition"
                        />
                    </div>

                    <div>
                        <label for="TotalFormatted" class="block mb-2 text-sm font-medium text-gray-700">Jumlah</label>
                        <input type="text" id="TotalFormatted" readonly
                            class="w-full h-12 border border-gray-300 rounded-md shadow-sm px-3 bg-gray-100 text-gray-900 focus:outline-none" />
                        <input type="hidden" name="Total" id="Total" />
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
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        // Ambil elemen-elemen yang diperlukan
        const selectProduk = document.getElementById("IDProduk");
        const inputQuantity = document.getElementById("Quantity");
        const inputTotal = document.getElementById("Total");
        const inputTotalFormatted = document.getElementById("TotalFormatted");

        // Fungsi format rupiah tanpa koma dan desimal
        function formatRupiah(angka) {
            if (!angka) return '';
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }

        // Fungsi untuk menghitung total dan format rupiah
        function hitungTotal() {
            const optionTerpilih = selectProduk.options[selectProduk.selectedIndex];
            const hargaSatuan = parseFloat(optionTerpilih.getAttribute("data-harga")) || 0;
            const quantity = parseInt(inputQuantity.value) || 0;
            const total = hargaSatuan * quantity;
            inputTotal.value = total;
            inputTotalFormatted.value = formatRupiah(total);
        }

        // Event listener untuk hitung total saat input berubah
        selectProduk.addEventListener("change", hitungTotal);
        inputQuantity.addEventListener("input", hitungTotal);
    </script>

</body>
</html>
