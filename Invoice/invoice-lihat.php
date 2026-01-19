<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Invoice</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- DataTables CSS dan JS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css" />
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

  <style>
    thead tr {
      background: linear-gradient(to right, #2563eb, #3b82f6);
      color: white;
    }
    tbody tr:hover {
      background-color: #dbeafe;
      transition: background-color 0.2s ease;
    }
    table.dataTable td, table.dataTable th {
      padding: 0.75rem 1rem;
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

    /* Container tombol vertikal */
    .btn-vertical {
      display: flex;
      flex-direction: column;
      gap: 0.5rem; /* Jarak antar tombol */
    }
    
    /* Tombol flex */
    .btn-flex {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 600;
      padding: 0.5rem 1rem;
      border-radius: 0.375rem;
      box-shadow: 0 1px 2px rgb(0 0 0 / 0.05);
      font-size: 0.875rem;
      user-select: none;
      justify-content: center; /* Tengah ikon dan teks */
      cursor: pointer;
      text-decoration: none;
    }
    .btn-flex svg {
      width: 1rem;
      height: 1rem;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800 flex">
<div class="flex flex-col flex-grow min-h-screen">
  <?php include '../sidebar.php'; ?>
</div>
  <div class="flex flex-col flex-grow min-h-screen">
    <?php include '../navbar.php'; ?>

    <main class="flex-grow p-6 max-w-full overflow-auto">
      <?php
      $query = mysqli_query($conn, "SELECT invoice.*, C.Nama as namacustomer, P.Nama as namapegawai
                                    FROM invoice
                                    JOIN customer C ON invoice.IDCustomer = C.IDCustomer
                                    JOIN pegawai P ON invoice.IDPegawai = P.IDPegawai");
      ?>

      <div class="flex justify-between items-center mb-6 max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900">Daftar Invoice</h1>
        <a href="invoice-tambah.php"
           class="bg-blue-600 text-white px-5 py-2 rounded-md shadow-md btn-glow-blue active:scale-95 active:bg-blue-800 font-semibold">
          + Tambah Invoice
        </a>
      </div>

      <div class="overflow-auto bg-white rounded-2xl shadow-lg ring-1 ring-gray-300 p-6 max-w-full max-w-7xl mx-auto">

        <table id="invoiceTable" class="stripe hover w-full text-left" style="width:100%">
          <thead>
            <tr>
              <th class="p-3">Nomor</th>
              <th class="p-3">Customer</th>
              <th class="p-3">Pegawai</th>
              <th class="p-3">Tanggal</th>
              <th class="p-3">PPN 10%</th>
              <th class="p-3">PPH 2%</th>
              <th class="p-3">Total RP</th>
              <th class="p-3">Subtotal</th>
              <th class="p-3">Perihal</th>
              <th class="p-3">Aksi</th>
              <th class="p-3">Keterangan</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($data = mysqli_fetch_assoc($query)):
              $query_jumlah_detail = mysqli_query($conn, "SELECT SUM(Total) AS total FROM detail_invoice WHERE Nomor = '" . $data['Nomor'] . "'");
              $jumlah_detail = (float) mysqli_fetch_assoc($query_jumlah_detail)['total'];
              $ppn = (float) $data['PPN'];
              $pph = (float) $data['PPH'];
              $subtotal = $jumlah_detail + $ppn + $pph;
              $tanggal = date('d/m/Y', strtotime($data['tanggal']));
            ?>
              <tr class="border-b hover:bg-blue-50 transition duration-200">
                <td class="p-3"><?= htmlspecialchars($data['Nomor']) ?></td>
                <td class="p-3"><?= htmlspecialchars($data['namacustomer']) ?></td>
                <td class="p-3"><?= htmlspecialchars($data['namapegawai']) ?></td>
                <td class="p-3"><?= htmlspecialchars($tanggal) ?></td>
                <td class="p-3">Rp <?= number_format($ppn, 0, ',', '.') ?></td>
                <td class="p-3">Rp <?= number_format($pph, 0, ',', '.') ?></td>
                <td class="p-3">Rp <?= number_format($jumlah_detail, 0, ',', '.') ?></td>
                <td class="p-3 font-semibold">Rp <?= number_format($subtotal, 0, ',', '.') ?></td>
                <td class="p-3"><?= htmlspecialchars($data['Perihal']) ?></td>

                <td class="p-3 whitespace-nowrap">
                  <div class="btn-vertical">
                    <a href="invoice-ubah.php?Nomor=<?= htmlspecialchars($data['Nomor']) ?>"
                       class="btn-flex bg-yellow-400 text-yellow-900 btn-glow-yellow active:scale-95 active:bg-yellow-600">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-7l7 7"/>
                      </svg>
                      Ubah
                    </a>
                    <a href="invoice-hapus.php?Nomor=<?= htmlspecialchars($data['Nomor']) ?>"
                       onclick="return confirm('Yakin ingin hapus data ini?')"
                       class="btn-flex bg-red-600 text-white btn-glow-red active:scale-95 active:bg-red-800">
                      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                      </svg>
                      Hapus
                    </a>
                  </div>
                </td>

                <td class="p-3 whitespace-nowrap">
                  <div class="btn-vertical">
                    <a href="invoicedetail-lihat.php?Nomor=<?= htmlspecialchars($data['Nomor']) ?>"
                       class="btn-flex bg-gray-400 text-white btn-glow-blue active:scale-95 active:bg-gray-600">
                      Detail
                    </a>
                    <a href="invoicecetak.php?Nomor=<?= htmlspecialchars($data['Nomor']) ?>"
                       class="btn-flex bg-blue-600 text-white btn-glow-blue active:scale-95 active:bg-blue-800">
                      Cetak
                    </a>
                  </div>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

      </div>
    </main>
  </div>

  <script>
    $(document).ready(function () {
      $('#invoiceTable').DataTable({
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
