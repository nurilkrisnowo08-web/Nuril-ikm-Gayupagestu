<?php
// koneksi.php (pastikan sudah dibuat dan benar)
include '../koneksi.php';

// ambil data produk dari database
$query = "SELECT * FROM produk ORDER BY IDProduk DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- DataTables CSS dan JS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

  <style>
    #sidebar, #mainContent {
      transition: margin-left 0.3s ease;
    }
    main::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }
    main::-webkit-scrollbar-thumb {
      background-color: #3b82f6;
      border-radius: 10px;
    }
    main::-webkit-scrollbar-track {
      background: #e5e7eb;
    }

    .btn-glow-blue:hover {
      box-shadow: 0 0 8px 2px #3b82f6;
      transform: scale(1.05);
    }
    .btn-glow-yellow:hover {
      box-shadow: 0 0 8px 2px #fbbf24;
      transform: scale(1.05);
    }
    .btn-glow-red:hover {
      box-shadow: 0 0 8px 2px #ef4444;
      transform: scale(1.05);
    }

    .btn-glow-blue,
    .btn-glow-yellow,
    .btn-glow-red {
      transition: box-shadow 0.3s ease, transform 0.3s ease, background-color 0.3s ease;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <div class="flex h-screen overflow-hidden">

    <?php include '../sidebar.php'; ?>

    <div class="flex flex-col flex-1" id="mainContent">
      <?php include '../navbar.php'; ?>

      <main class="flex-1 p-6 overflow-auto bg-gray-50">
        <div class="max-w-7xl mx-auto">

          <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Produk</h1>
            <a href="produk-tambah.php" 
               class="bg-blue-600 text-white px-5 py-2 rounded-md shadow-md
                      btn-glow-blue active:scale-95 active:bg-blue-800 font-semibold">
               + Tambah Produk
            </a>
          </div>

          <div class="overflow-auto bg-white rounded-2xl shadow-lg ring-1 ring-gray-300 p-6 max-w-full md:max-w-6xl mx-auto">

            <table id="produkTable" class="stripe hover w-full text-left" style="width:100%">
              <thead class="bg-gradient-to-r from-blue-600 to-blue-400 text-white">
                <tr>
                  <th class="p-3">ID Produk</th>
                  <th class="p-3">Nama Produk</th>
                  <th class="p-3">Satuan Produk</th>
                  <th class="p-3">Satuan Harga</th>
                  <th class="p-3">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                  <tr class="border-b hover:bg-blue-50 transition duration-200">
                    <td class="p-3"><?= htmlspecialchars($row['IDProduk']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($row['Nama_Produk']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($row['Satuan_Produk']) ?></td>
                    <td class="p-3">Rp <?= number_format($row['Satuan_Harga'], 0, ',', '.') ?></td>
                    <td class="p-3 space-x-3">
                      <a href="produk-ubah.php?IDProduk=<?= htmlspecialchars($row['IDProduk']) ?>"
                         class="inline-flex items-center gap-1 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-md shadow-sm
                                btn-glow-yellow active:scale-95 active:bg-yellow-600 font-semibold">
                        <!-- Icon Pensil (edit) -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-7l7 7"/>
                        </svg>
                        Ubah
                      </a>
                      <a href="produk-hapus.php?IDProduk=<?= htmlspecialchars($row['IDProduk']) ?>" 
                         onclick="return confirm('Yakin ingin hapus produk ini?')"
                         class="inline-flex items-center gap-1 bg-red-600 text-white px-3 py-1 rounded-md shadow-sm
                                btn-glow-red active:scale-95 active:bg-red-800 font-semibold">
                        <!-- Icon Sampah (delete) -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                        </svg>
                        Hapus
                      </a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>

          </div>

        </div>
      </main>
    </div>

  </div>

  <script>
    $(document).ready(function () {
      $('#produkTable').DataTable({
        pageLength: 10,
        lengthMenu: [5,10,25,50],
        language: {
          search: "Cari:",
          lengthMenu: "Tampilkan _MENU_ data",
          info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
          paginate: {
            first: "Pertama",
            last: "Terakhir",
            next: "Berikutnya",
            previous: "Sebelumnya"
          }
        }
      });
    });

    // Sidebar toggle script (jika perlu)
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const btnToggle = document.getElementById('btnSidebarToggle');

    function toggleSidebar() {
      sidebar.classList.toggle('-translate-x-full');
    }

    btnToggle?.addEventListener('click', toggleSidebar);

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 768) {
        sidebar.classList.remove('-translate-x-full');
      } else {
        sidebar.classList.add('-translate-x-full');
      }
    });
  </script>

</body>
</html>
