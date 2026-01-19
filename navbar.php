<?php
include 'koneksi.php';
include 'config.php'; // Pastikan file ini di-include untuk pakai BASE_URL

$activities = [];

$customers = mysqli_query($conn, "SELECT Nama AS nama, IDCustomer AS id, 'customer' AS tipe FROM customer ORDER BY IDCustomer DESC LIMIT 3");
$products  = mysqli_query($conn, "SELECT Nama_Produk AS nama, IDProduk AS id, 'produk' AS tipe FROM produk ORDER BY IDProduk DESC LIMIT 3");
$employees = mysqli_query($conn, "SELECT Nama AS nama, IDPegawai AS id, 'pegawai' AS tipe FROM pegawai ORDER BY IDPegawai DESC LIMIT 3");

while ($row = mysqli_fetch_assoc($customers)) {
  $activities[] = $row;
}
while ($row = mysqli_fetch_assoc($products)) {
  $activities[] = $row;
}
while ($row = mysqli_fetch_assoc($employees)) {
  $activities[] = $row;
}

// Urutkan berdasarkan ID descending
usort($activities, function($a, $b) {
  return $b['id'] - $a['id'];
});

$activities = array_slice($activities, 0, 5);
?>

<header class="flex items-center justify-between h-16 px-4 bg-white border-b border-gray-200 shadow-md w-full transition-all z-10">
  <!-- Logo -->
  <img src="<?= BASE_URL ?>img/gayu1.png" alt="Logo" class="w-10 h-10 mr-3" />

  <!-- Tombol toggle sidebar (untuk layar kecil) -->
  <button id="btnSidebarToggle" class="md:hidden text-indigo-600 hover:bg-indigo-100 hover:text-indigo-800 p-2 rounded transition duration-200">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M4 6h16M4 12h16M4 18h16" />
    </svg>
  </button>

  <!-- Judul halaman -->
  <h2 class="text-lg font-semibold text-gray-800">PT GAYU WICAKSONO</h2>

  <!-- Menu kanan -->
  <div class="flex items-center space-x-2 md:space-x-3 relative">
    <!-- Tombol Pencarian -->
   <div class="flex items-center space-x-2 md:space-x-3 relative">
  
  <form action="<?= BASE_URL ?>pencarian.php" method="GET" class="relative flex items-center">
    <input type="text" name="q" placeholder="Cari data..." 
           class="hidden md:block border border-gray-300 rounded-full py-1 px-4 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all w-40 focus:w-64">
    <button type="submit" title="Search" class="text-indigo-600 hover:bg-indigo-100 hover:text-indigo-800 p-2 rounded-full transition duration-200 ml-1">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
      </svg>
    </button>
  </form>

  ...

    <!-- Tombol Refresh -->
    <button id="btnRefresh" title="Refresh Page"
      class="text-indigo-600 hover:bg-indigo-100 hover:text-indigo-800 p-2 rounded-full transition duration-200">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 4v5h.582M20 20v-5h-.581M4.582 9A7.5 7.5 0 0112 5.5c4.142 0 7.5 3.358 7.5 7.5s-3.358 7.5-7.5 7.5a7.5 7.5 0 01-7.5-7.5" />
      </svg>
    </button>

    <!-- Notifikasi -->
    <div class="relative">
      <button id="notifToggle" title="Notifications"
        class="text-indigo-600 hover:bg-indigo-100 hover:text-indigo-800 p-2 rounded-full transition duration-200 relative">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159
                c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1" />
        </svg>
        <?php if(count($activities) > 0): ?>
          <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full animate-ping"></span>
        <?php endif; ?>
      </button>

      <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
        <div class="p-4 border-b font-semibold text-gray-700">Notifikasi</div>
        <ul class="max-h-60 overflow-y-auto divide-y divide-gray-100 text-sm text-gray-600">
          <?php if(count($activities) > 0): ?>
            <?php foreach($activities as $act): ?>
              <?php
                $label = "";
                switch($act['tipe']) {
                  case 'customer': $label = "Customer baru ditambahkan"; break;
                  case 'produk': $label = "Produk baru ditambahkan"; break;
                  case 'pegawai': $label = "Pegawai baru bergabung"; break;
                }
              ?>
              <li class="p-3 hover:bg-gray-100 cursor-pointer" title="<?=htmlspecialchars($label . ": " . $act['nama'])?>">
                <?=htmlspecialchars($label . ": " . $act['nama'])?>
                <span class="text-xs text-gray-400 ml-2">(ID: <?=htmlspecialchars($act['id'])?>)</span>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="p-3 text-center text-gray-500">Belum ada notifikasi.</li>
          <?php endif; ?>
        </ul>
        <div class="p-2 text-center text-indigo-600 hover:underline cursor-pointer">Lihat semua</div>
      </div>
    </div>

    <!-- Foto profil -->
    <img src="<?= BASE_URL ?>img/user.jpg" alt="Profile"
         class="w-8 h-8 rounded-full border border-indigo-300 hover:shadow-md transition duration-200 cursor-pointer" />
  </div>
</header>

<script>
  const notifToggle = document.getElementById('notifToggle');
  const notifDropdown = document.getElementById('notifDropdown');

  notifToggle.addEventListener('click', (e) => {
    e.stopPropagation();
    notifDropdown.classList.toggle('hidden');
  });

  document.addEventListener('click', (e) => {
    if (!notifDropdown.contains(e.target) && !notifToggle.contains(e.target)) {
      notifDropdown.classList.add('hidden');
    }
  });

  const btnRefresh = document.getElementById('btnRefresh');
  btnRefresh?.addEventListener('click', () => {
    location.reload();
  });
</script>
