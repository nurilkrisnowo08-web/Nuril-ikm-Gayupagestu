<?php
include '../koneksi.php';

$query = "SELECT * FROM customer ORDER BY IDCustomer DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Customer</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

  <style>
    /* Agar Tabel Melebar Maksimal */
    .dataTables_wrapper {
      width: 100%;
    }
    
    /* Kustomisasi Kotak Search agar lebih rapi */
    .dataTables_filter input {
      border: 1px solid #d1d5db !important;
      border-radius: 0.5rem !important;
      padding: 0.4rem 0.8rem !important;
      outline: none !important;
      margin-bottom: 1rem;
    }

    .dataTables_length select {
      border: 1px solid #d1d5db !important;
      border-radius: 0.4rem !important;
      padding: 0.2rem 0.5rem !important;
    }

    #sidebar, #mainContent { transition: margin-left 0.3s ease; }
    
    /* Tombol-tombol Aksi */
    .btn-glow-blue:hover { box-shadow: 0 0 8px 2px #3b82f6; transform: scale(1.05); }
    .btn-glow-yellow:hover { box-shadow: 0 0 8px 2px #fbbf24; transform: scale(1.05); }
    .btn-glow-red:hover { box-shadow: 0 0 8px 2px #ef4444; transform: scale(1.05); }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <div class="flex h-screen overflow-hidden">
    <?php include '../sidebar.php'; ?>

    <div class="flex flex-col flex-1 min-w-0" id="mainContent">
      <?php include '../navbar.php'; ?>

      <main class="flex-1 p-6 overflow-auto bg-gray-50">
        <div class="max-w-full mx-auto">

          <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Daftar Customer</h1>
            <a href="customer-tambah.php" 
               class="bg-blue-600 text-white px-5 py-2 rounded-md shadow-md btn-glow-blue font-semibold">
                + Tambah Customer
            </a>
          </div>

          <div class="bg-white rounded-2xl shadow-lg ring-1 ring-gray-200 p-6 w-full">
            <table id="customerTable" class="stripe hover w-full text-left" style="width:100%">
              <thead class="bg-gradient-to-r from-blue-600 to-blue-400 text-white">
                <tr>
                  <th class="p-3">ID Customer</th>
                  <th class="p-3">Nama</th>
                  <th class="p-3">Alamat</th>
                  <th class="p-3 text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                  <tr class="border-b hover:bg-blue-50 transition duration-200">
                    <td class="p-3 font-medium text-blue-600"><?= htmlspecialchars($row['IDCustomer']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($row['Nama']) ?></td>
                    <td class="p-3"><?= htmlspecialchars($row['Alamat']) ?></td>
                    <td class="p-3 flex justify-center space-x-3">
                      <a href="customer-ubah.php?IDCustomer=<?= htmlspecialchars($row['IDCustomer']) ?>"
                         class="inline-flex items-center gap-1 bg-yellow-400 text-yellow-900 px-3 py-1 rounded-md btn-glow-yellow font-semibold text-sm">
                        Ubah
                      </a>
                      <a href="customer-hapus.php?IDCustomer=<?= htmlspecialchars($row['IDCustomer']) ?>" 
                         onclick="return confirm('Yakin ingin hapus data ini?')"
                         class="inline-flex items-center gap-1 bg-red-600 text-white px-3 py-1 rounded-md btn-glow-red font-semibold text-sm">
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
      $('#customerTable').DataTable({
        responsive: true, // Agar tabel menyesuaikan layar
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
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
  </script>
</body>
</html>