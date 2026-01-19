<?php
session_start();
include 'notifikasi.php';
?>

<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Modern</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    #sidebar, #mainContent {
      transition: margin-left 0.3s ease;
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-800">

  <div class="flex h-screen overflow-hidden">

    <?php include 'sidebar.php'; ?>

    <div class="flex flex-col flex-1 min-w-0" id="mainContent">
      <?php include 'navbar.php'; ?>

      <!-- Konten Utama -->
      <main class="flex-1 p-6 overflow-auto bg-gray-50">
        <div class="max-w-7xl mx-auto w-full">

          <!-- Notifikasi -->
          <?php showNotification(); ?>

          <h1 class="text-3xl font-bold mb-6">Selamat Datang!</h1>

          <!-- Card Grid -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <?php include 'cards.php'; ?>
          </div>

          <!-- Grafik Penjualan Bulanan -->
<div class="bg-white p-6 rounded-xl shadow mb-10">
  <h2 class="text-xl font-semibold mb-4">Statistik Penjualan Bulanan</h2>
  <canvas id="grafikPenjualan" class="w-full h-64"></canvas>
</div>

          <!-- Aktivitas Terbaru -->
          <div class="bg-white p-6 rounded-xl shadow mb-10">
            <h2 class="text-xl font-semibold mb-4">Aktivitas Terbaru</h2>
            <ul class="divide-y divide-gray-200">
<?php
include 'koneksi.php';

$activities = [];

// Ambil data terbaru berdasarkan id (asumsi id auto_increment)
$customers = mysqli_query($conn, "SELECT Nama AS nama, IDCustomer AS id FROM customer ORDER BY IDCustomer DESC LIMIT 3");
$products  = mysqli_query($conn, "SELECT Nama_Produk AS nama, IDProduk AS id FROM produk ORDER BY IDProduk DESC LIMIT 3");
$employees = mysqli_query($conn, "SELECT Nama AS nama, IDPegawai AS id FROM pegawai ORDER BY IDPegawai DESC LIMIT 3");

while ($row = mysqli_fetch_assoc($customers)) {
  $activities[] = [
    'deskripsi' => "Customer baru ditambahkan: " . $row['nama'],
    'id' => $row['id'],
    'tipe' => 'customer'
  ];
}

while ($row = mysqli_fetch_assoc($products)) {
  $activities[] = [
    'deskripsi' => "Produk baru ditambahkan: " . $row['nama'],
    'id' => $row['id'],
    'tipe' => 'produk'
  ];
}

while ($row = mysqli_fetch_assoc($employees)) {
  $activities[] = [
    'deskripsi' => "Pegawai baru bergabung: " . $row['nama'],
    'id' => $row['id'],
    'tipe' => 'pegawai'
  ];
}

// Urutkan berdasarkan id descending
usort($activities, function($a, $b) {
  return $b['id'] - $a['id'];
});

// Ambil 5 aktivitas terbaru
$activities = array_slice($activities, 0, 5);

// Tampilkan aktivitas
if (count($activities) > 0) {
  foreach ($activities as $act) {
    $color = match($act['tipe']) {
      'customer' => 'text-indigo-600',
      'produk'   => 'text-green-600',
      'pegawai'  => 'text-yellow-600',
      default    => 'text-gray-600',
    };
    
    echo "<li class='py-3 flex justify-between items-center'>";
    echo "<span>" . htmlspecialchars($act['deskripsi']) . "</span>";
    echo "<span class='text-sm text-gray-500 {$color}'>ID: " . $act['id'] . "</span>";
    echo "</li>";
  }
} else {
  echo "<li class='py-3 text-gray-500'>Belum ada aktivitas terbaru.</li>";
}
?>
            </ul>
          </div>

          <!-- Kontak Bantuan -->
          <div class="bg-blue-50 border border-blue-200 text-blue-800 p-4 rounded-lg">
            <strong>Butuh Bantuan?</strong> Hubungi admin di <a href="mailto:PTGayuWicaksono@perusahaan.com" class="underline">PTGayuWicaksono@gmail.com</a>
          </div>

        </div>
      </main>
    </div>

  </div>

  <script>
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
  <script src="js/main.js"></script>
  <!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
fetch('grafik-data.php')
  .then(response => response.json())
  .then(result => {
    const ctx = document.getElementById('grafikPenjualan').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: result.labels,
        datasets: [{
          label: 'Total Penjualan (Rp)',
          data: result.data,
          fill: true,
          backgroundColor: 'rgba(99, 102, 241, 0.2)', // indigo-500 soft
          borderColor: 'rgba(99, 102, 241, 1)',
          borderWidth: 2,
          tension: 0.3,
          pointBackgroundColor: 'rgba(99, 102, 241, 1)',
          pointRadius: 5
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value) {
                return 'Rp ' + value.toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  });
</script>

</body>
</html>
