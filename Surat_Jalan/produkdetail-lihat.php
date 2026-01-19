<?php
include '../koneksi.php';

if (isset($_GET['NomorSJ'])) {
    $NomorSJ = mysqli_real_escape_string($conn, $_GET['NomorSJ']);
    
    // Ril menggunakan LEFT JOIN agar data tetap muncul meskipun salah satu relasi kosong
    $query = mysqli_query($conn, "SELECT SJ.*, customer.Nama as NamaCustomer, customer.Alamat, pegawai.Nama as NamaPegawai 
        FROM surat_jalan SJ
        LEFT JOIN customer ON SJ.IDCustomer = customer.IDCustomer 
        LEFT JOIN pegawai ON SJ.IDPegawai = pegawai.IDPegawai 
        WHERE NomorSJ = '$NomorSJ'");
        
    $data = mysqli_fetch_array($query);

    if ($data) {
        // Fungsi untuk mengecek tanggal agar tidak error 30/11/-0001
        function formatTanggal($tgl) {
            return (!empty($tgl) && $tgl != '0000-00-00') ? date('d/m/Y', strtotime($tgl)) : '-';
        }

        $Tgl_Surat = formatTanggal($data['Tgl_Surat']);
        $Tgl_Pengirim = formatTanggal($data['Tgl_Pengirim']);
        $Tgl_Menerima = formatTanggal($data['Tgl_Menerima']);
    } else {
        die("Surat Jalan tidak ditemukan.");
    }
} else {
    die("NomorSJ tidak disediakan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Surat Jalan - <?= htmlspecialchars($NomorSJ) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .btn { transition: all 0.3s ease; }
        .btn:hover { box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1); transform: translateY(-2px); }
        .btn-tambah { background-color: #16a34a; color: white; }
        .btn-cetak { background-color: #f59e0b; color: white; }
        .btn-ubah { background-color: #3b82f6; color: white; }
        .btn-hapus { background-color: #ef4444; color: white; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
<div class="flex">
    <?php include '../sidebar.php'; ?>

    <div class="flex-1 min-h-screen">
        <?php include '../navbar.php'; ?>

        <main class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Detail Produk: <span class="text-blue-600"><?= htmlspecialchars($data['NomorSJ']); ?></span></h2>
                <a href="suratjalan-lihat.php" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">Kembali</a>
            </div>

            <div class="bg-white shadow-sm border border-gray-200 rounded-xl p-6 mb-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Nomor SJ</label>
                    <p class="text-gray-900 font-medium"><?= htmlspecialchars($data['NomorSJ']) ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Customer</label>
                    <p class="text-gray-900 font-medium"><?= htmlspecialchars($data['NamaCustomer']) ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Pegawai</label>
                    <p class="text-gray-900 font-medium"><?= htmlspecialchars($data['NamaPegawai']) ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Tanggal Surat</label>
                    <p class="text-gray-900 font-medium"><?= $Tgl_Surat ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Tgl Pengirim</label>
                    <p class="text-gray-900 font-medium"><?= $Tgl_Pengirim ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Jam Pengirim</label>
                    <p class="text-gray-900 font-medium"><?= htmlspecialchars($data['Jam_Pengirim'] ?: '-') ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Tgl Menerima</label>
                    <p class="text-gray-900 font-medium"><?= $Tgl_Menerima ?></p>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">Jam Menerima</label>
                    <p class="text-gray-900 font-medium"><?= htmlspecialchars($data['Jam_Menerima'] ?: '-') ?></p>
                </div>
            </div>

            <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
                <div class="flex justify-between items-center p-5 border-b border-gray-100 bg-gray-50">
                    <h3 class="text-lg font-bold text-gray-700">Daftar Produk Terlampir</h3>
                    <div class="flex space-x-2">
                        <a href="produkdetail-tambah.php?NomorSJ=<?= urlencode($NomorSJ) ?>" class="btn btn-tambah px-4 py-2 rounded text-sm font-semibold">Tambah Produk</a>
                        <a href="detailcetak.php?NomorSJ=<?= urlencode($NomorSJ) ?>" class="btn btn-cetak px-4 py-2 rounded text-sm font-semibold">Cetak SJ</a>
                    </div>
                </div>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">No</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nama Produk</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Jumlah</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Keterangan</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        <?php
                        $index = 1;
                        $query_produk = mysqli_query($conn, "SELECT B.IDProduk, B.Nama_Produk, DB.Jumlah, DB.NomorSJ, DB.Keterangan
                            FROM detail_produk DB
                            JOIN produk B ON DB.IDProduk = B.IDProduk
                            WHERE DB.NomorSJ = '$NomorSJ'");

                        if (mysqli_num_rows($query_produk) > 0) {
                            while ($row = mysqli_fetch_array($query_produk)) {
                        ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center text-sm text-gray-600"><?= $index++; ?></td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900"><?= htmlspecialchars($row['Nama_Produk']); ?></td>
                                <td class="px-6 py-4 text-center text-sm font-bold text-blue-600"><?= number_format($row['Jumlah'], 0, ',', '.'); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?= htmlspecialchars($row['Keterangan'] ?: '-'); ?></td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <a href="produkdetail-ubah.php?NomorSJ=<?= urlencode($row['NomorSJ']) ?>&IDProduk=<?= urlencode($row['IDProduk']) ?>"
                                           class="btn btn-ubah px-3 py-1 rounded text-xs">Ubah</a>
                                        <a href="produkdetail-hapus.php?NomorSJ=<?= urlencode($row['NomorSJ']) ?>&IDProduk=<?= urlencode($row['IDProduk']) ?>"
                                           onclick="return confirm('Hapus produk ini dari daftar?')"
                                           class="btn btn-hapus px-3 py-1 rounded text-xs">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' class='px-6 py-10 text-center text-gray-400 italic'>Belum ada produk yang ditambahkan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>
</body>
</html>