<?php
include '../koneksi.php';

if (isset($_GET['Nomor'])) {
    $Nomor = $_GET['Nomor'];
    $query = mysqli_query($conn, "SELECT invoice.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai FROM invoice 
JOIN customer ON invoice.IDCustomer = customer.IDCustomer 
JOIN pegawai ON invoice.IDPegawai = pegawai.IDPegawai WHERE Nomor = '$Nomor'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $tanggal = date('d/m/Y', strtotime($data['tanggal']));
        $PPN = $data['PPN'];  // Ambil dari kolom PPN di DB
$PPH = $data['PPH'];  // Ambil dari kolom PPH di DB
    } else {
        die("Invoice tidak ditemukan.");
    }
} else {
    die("Nomor invoice tidak disediakan.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Detail Invoice</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Efek hover tombol */
        .btn {
            transition: all 0.3s ease;
        }
        .btn:hover {
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
            transform: scale(1.05);
        }
        .btn-tambah {
            background-color: #16a34a; /* hijau */
            color: white;
        }
        .btn-tambah:hover {
            background-color: #15803d;
        }
        .btn-cetak {
            background-color: #f59e0b; /* kuning */
            color: white;
        }
        .btn-cetak:hover {
            background-color: #b45309;
        }
        .btn-ubah {
            background-color: #3b82f6; /* biru */
            color: white;
        }
        .btn-ubah:hover {
            background-color: #2563eb;
        }
        .btn-hapus {
            background-color: #ef4444; /* merah */
            color: white;
        }
        .btn-hapus:hover {
            background-color: #b91c1c;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex">
    <?php include '../sidebar.php'; ?>

    <div class="flex-1 min-h-screen">
        <?php include '../navbar.php'; ?>

        <main class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-2xl font-semibold text-gray-800">Detail Invoice: <?php echo htmlspecialchars($data['Nomor']); ?></h2>
                <a href="invoice-lihat.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Kembali</a>
            </div>

            <!-- Info Invoice -->
            <div class="bg-white shadow rounded-lg p-6 mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-500">Nomor</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['Nomor'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Alamat</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['Alamat'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Customer</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['NamaCustomer'] ?>" readonly>
                </div>
                
                <div>
                    <label class="text-sm text-gray-500">Pegawai</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['NamaPegawai'] ?>" readonly>
                </div>
                
                <div>
                    <label class="text-sm text-gray-500">PPN 10%</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['PPN'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">PPH 2%</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['PPH'] ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Tanggal</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $tanggal ?>" readonly>
                </div>
                <div>
                    <label class="text-sm text-gray-500">Perihal</label>
                    <input class="w-full mt-1 border border-gray-300 rounded px-3 py-2 bg-gray-100" value="<?= $data['Perihal'] ?>" readonly>
                </div>
            </div>

            <!-- Tombol Tambah dan Cetak -->
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-700">Detail Produk</h3>
                <div>
                    <a href="invoicedetail-tambah.php?Nomor=<?= urlencode($Nomor) ?>" class="btn btn-tambah px-4 py-2 rounded text-sm">Tambah</a>
                    <a href="invoicecetak.php?Nomor=<?= urlencode($Nomor) ?>" class="btn btn-cetak px-4 py-2 rounded text-sm ml-2">Cetak</a>
                </div>
            </div>

            <!-- Tabel Produk -->
            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm text-center">
                    <thead class="bg-gray-100 text-gray-600">
                        <tr>
                            <th class="px-4 py-2">No</th>
                            <th class="px-4 py-2">Quantity</th>
                            <th class="px-4 py-2">Nama Produk</th>
                            <th class="px-4 py-2">Harga Satuan</th>
                            <th class="px-4 py-2">Jumlah</th>
                            <th class="px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php
                        $queryDetail = mysqli_query($conn, "SELECT B.IDProduk, B.Nama_Produk, B.Satuan_Harga, DB.Quantity, N.Nomor, DB.Total
                            FROM invoice N
                            JOIN detail_invoice DB ON N.Nomor = DB.Nomor
                            JOIN produk B ON DB.IDProduk = B.IDProduk
                            WHERE N.Nomor = '$Nomor'");
                        $index = 1;
                        $jumlah_rp = 0;
                        while ($data_barang = mysqli_fetch_array($queryDetail)) {
                            $jumlah = $data_barang['Satuan_Harga'] * $data_barang['Quantity'];
                            $jumlah_rp += $jumlah;

                            // Update total invoice
                            $updateFakturQuery = "UPDATE invoice SET TotalRp = '$jumlah_rp' WHERE Nomor = '$Nomor'";
                            mysqli_query($conn, $updateFakturQuery);
                            $Subtotal = $jumlah_rp + $PPN + $PPH;
                        ?>
                        <tr>
                            <td class="px-4 py-2"><?= $index++ ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($data_barang['Quantity']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($data_barang['Nama_Produk']) ?></td>
                            <td class="px-4 py-2"><?= number_format($data_barang['Satuan_Harga'], 0, ',', '.') ?></td>
                            <td class="px-4 py-2"><?= number_format($jumlah, 0, ',', '.') ?></td>
                            <td class="px-4 py-2">
                                <a href="invoicedetail-ubah.php?Nomor=<?= urlencode($data_barang['Nomor']) ?>&IDProduk=<?= urlencode($data_barang['IDProduk']) ?>"
                                   class="btn btn-ubah px-3 py-1 rounded text-xs">Ubah</a>
                                <a href="invoicedetail-hapus.php?Nomor=<?= urlencode($data_barang['Nomor']) ?>&IDProduk=<?= urlencode($data_barang['IDProduk']) ?>"
                                   onclick="return confirm('Yakin hapus?')"
                                   class="btn btn-hapus px-3 py-1 rounded text-xs ml-2">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                        <tr class="bg-gray-50 font-semibold">
    <!-- Label "Jumlah Rp" mengisi 4 kolom pertama -->
    <td class="px-4 py-2" colspan="4">Jumlah Rp</td>
    <!-- Kosongkan kolom ke-5 (opsional) -->
    <td class="px-4 py-2 text-center"><?= number_format($jumlah_rp, 0, ',', '.') ?></td>
    <!-- Kolom ke-6 dikosongkan atau bisa dihapus -->
    <td></td>
</tr>
<tr class="bg-gray-50 font-semibold">
    <!-- Label "Subtotal" mengisi 4 kolom pertama -->
    <td class="px-4 py-2" colspan="4">Subtotal</td>
    <!-- Subtotal ditampilkan pada kolom 'Jumlah' -->
    <td class="px-4 py-2 text-center"><?= number_format($Subtotal, 0, ',', '.') ?></td>
    <!-- Kolom ke-6 dikosongkan atau bisa dihapus -->
    <td></td>
</tr>

                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>
