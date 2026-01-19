<?php
session_start();
include 'koneksi.php';

$query = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pencarian: <?= htmlspecialchars($query) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        <?php include 'sidebar.php'; ?>
        <div class="flex flex-col flex-1 min-w-0">
            <?php include 'navbar.php'; ?>
            
            <main class="flex-1 p-6 overflow-auto">
                <div class="max-w-7xl mx-auto">
                    <h1 class="text-2xl font-bold mb-6">Hasil Pencarian untuk: <span class="text-indigo-600">"<?= htmlspecialchars($query) ?>"</span></h1>

                    <?php if ($query == ''): ?>
                        <p class="text-gray-500 italic">Silakan masukkan kata kunci pencarian pada navbar.</p>
                    <?php else: ?>
                        
                        <section class="mb-8">
                            <h2 class="text-lg font-semibold border-b-2 border-purple-500 inline-block mb-4">Invoice</h2>
                            <?php
                            $q_inv = mysqli_query($conn, "SELECT I.*, C.Nama FROM invoice I 
                                     JOIN customer C ON I.IDCustomer = C.IDCustomer 
                                     WHERE I.Nomor LIKE '%$query%' OR I.Perihal LIKE '%$query%' OR C.Nama LIKE '%$query%'");
                            
                            if (mysqli_num_rows($q_inv) > 0): ?>
                                <div class="grid grid-cols-1 gap-3">
                                    <?php while($row = mysqli_fetch_assoc($q_inv)): ?>
                                        <a href="invoice/invoicedetail-tambah.php?Nomor=<?= urlencode($row['Nomor']) ?>" 
                                           class="p-4 bg-white shadow-md rounded-xl hover:bg-purple-50 transition border-l-8 border-purple-500 flex justify-between items-center group">
                                            <div>
                                                <p class="text-xs font-bold text-purple-500 uppercase">Masuk ke Detail Invoice</p>
                                                <p class="text-lg font-extrabold text-gray-800"><?= $row['Nomor'] ?> - <?= $row['Nama'] ?></p>
                                                <p class="text-xs text-gray-500 italic"><?= $row['Perihal'] ?></p>
                                            </div>
                                            <span class="text-xs font-bold bg-purple-100 text-purple-600 px-4 py-2 rounded-full group-hover:bg-purple-600 group-hover:text-white transition">BUKA DETAIL</span>
                                        </a>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: echo "<p class='text-sm text-gray-400 italic'>Invoice tidak ditemukan.</p>"; endif; ?>
                        </section>

                        <section class="mb-8">
                            <h2 class="text-lg font-semibold border-b-2 border-orange-500 inline-block mb-4">Surat Jalan</h2>
                            <?php
                            $q_sj = mysqli_query($conn, "SELECT SJ.*, C.Nama FROM surat_jalan SJ 
                                    JOIN customer C ON SJ.IDCustomer = C.IDCustomer 
                                    WHERE SJ.NomorSJ LIKE '%$query%' OR C.Nama LIKE '%$query%'");
                            
                            if (mysqli_num_rows($q_sj) > 0): ?>
                                <div class="grid grid-cols-1 gap-3">
                                    <?php while($row = mysqli_fetch_assoc($q_sj)): ?>
                                        <a href="surat_jalan/produkdetail-lihat.php?NomorSJ=<?= urlencode($row['NomorSJ']) ?>" 
                                           class="p-4 bg-white shadow-md rounded-xl hover:bg-orange-50 transition border-l-8 border-orange-500 flex justify-between items-center group">
                                            <div>
                                                <p class="text-xs font-bold text-orange-500 uppercase">Masuk ke Detail Produk SJ</p>
                                                <p class="text-lg font-extrabold text-gray-800"><?= $row['NomorSJ'] ?> - <?= $row['Nama'] ?></p>
                                            </div>
                                            <span class="text-xs font-bold bg-orange-100 text-orange-600 px-4 py-2 rounded-full group-hover:bg-orange-600 group-hover:text-white transition">LIHAT BARANG</span>
                                        </a>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: echo "<p class='text-sm text-gray-400 italic'>Surat Jalan tidak ditemukan.</p>"; endif; ?>
                        </section>

                        <section class="mb-8">
                            <h2 class="text-lg font-semibold border-b-2 border-green-500 inline-block mb-4">Produk</h2>
                            <?php
                            $q_prod = mysqli_query($conn, "SELECT * FROM produk WHERE Nama_Produk LIKE '%$query%'");
                            if (mysqli_num_rows($q_prod) > 0): ?>
                                <div class="grid grid-cols-1 gap-3">
                                    <?php while($row = mysqli_fetch_assoc($q_prod)): ?>
                                        <a href="produk/produk-ubah.php?IDProduk=<?= urlencode($row['IDProduk']) ?>" 
                                           class="p-4 bg-white shadow-md rounded-xl hover:bg-green-50 transition border-l-8 border-green-500 flex justify-between items-center group">
                                            <div>
                                                <p class="text-xs font-bold text-green-500 uppercase">Edit Data Produk</p>
                                                <p class="text-lg font-extrabold text-gray-800"><?= $row['Nama_Produk'] ?></p>
                                                <p class="text-sm text-gray-600">Harga: Rp <?= number_format($row['Satuan_Harga'], 0, ',', '.') ?></p>
                                            </div>
                                            <span class="text-xs font-bold bg-green-100 text-green-600 px-4 py-2 rounded-full group-hover:bg-green-600 group-hover:text-white transition">UBAH PRODUK</span>
                                        </a>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: echo "<p class='text-sm text-gray-400 italic'>Produk tidak ditemukan.</p>"; endif; ?>
                        </section>

                        <section class="mb-8">
                            <h2 class="text-lg font-semibold border-b-2 border-yellow-500 inline-block mb-4">Pegawai</h2>
                            <?php
                            $q_peg = mysqli_query($conn, "SELECT * FROM pegawai WHERE Nama LIKE '%$query%' OR Jabatan LIKE '%$query%'");
                            if (mysqli_num_rows($q_peg) > 0): ?>
                                <div class="grid grid-cols-1 gap-3">
                                    <?php while($row = mysqli_fetch_assoc($q_peg)): ?>
                                        <a href="pegawai/pegawai-ubah.php?IDPegawai=<?= urlencode($row['IDPegawai']) ?>" 
                                           class="p-4 bg-white shadow-md rounded-xl hover:bg-yellow-50 transition border-l-8 border-yellow-500 flex justify-between items-center group">
                                            <div>
                                                <p class="text-xs font-bold text-yellow-600 uppercase">Edit Data Pegawai</p>
                                                <p class="text-lg font-extrabold text-gray-800"><?= $row['Nama'] ?></p>
                                                <p class="text-sm text-gray-600">Jabatan: <?= $row['Jabatan'] ?></p>
                                            </div>
                                            <span class="text-xs font-bold bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full group-hover:bg-yellow-600 group-hover:text-white transition">UBAH PEGAWAI</span>
                                        </a>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: echo "<p class='text-sm text-gray-400 italic'>Pegawai tidak ditemukan.</p>"; endif; ?>
                        </section>

                        <section class="mb-8">
                            <h2 class="text-lg font-semibold border-b-2 border-blue-500 inline-block mb-4">Customer</h2>
                            <?php
                            $q_cust = mysqli_query($conn, "SELECT * FROM customer WHERE Nama LIKE '%$query%' OR Alamat LIKE '%$query%'");
                            if (mysqli_num_rows($q_cust) > 0): ?>
                                <div class="grid grid-cols-1 gap-3">
                                    <?php while($row = mysqli_fetch_assoc($q_cust)): ?>
                                        <a href="customer/customer-ubah.php?IDCustomer=<?= urlencode($row['IDCustomer']) ?>" 
                                           class="p-4 bg-white shadow-md rounded-xl hover:bg-blue-50 transition border-l-8 border-blue-500 flex justify-between items-center group">
                                            <div>
                                                <p class="text-xs font-bold text-blue-500 uppercase">Edit Profil Customer</p>
                                                <p class="text-lg font-extrabold text-gray-800"><?= $row['Nama'] ?></p>
                                                <p class="text-sm text-gray-600">Alamat: <?= $row['Alamat'] ?></p>
                                            </div>
                                            <span class="text-xs font-bold bg-blue-100 text-blue-600 px-4 py-2 rounded-full group-hover:bg-blue-600 group-hover:text-white transition">UBAH PROFIL</span>
                                        </a>
                                    <?php endwhile; ?>
                                </div>
                            <?php else: echo "<p class='text-sm text-gray-400 italic'>Customer tidak ditemukan.</p>"; endif; ?>
                        </section>

                    <?php endif; ?>
                </div>
            </main>
        </div>
    </div>
</body>
</html> 