<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$current_page = basename($uri);
$base_url = "/PTGAYUWicaksono/"; // Pastikan ini sesuai dengan folder root kamu
?>

<aside id="sidebar"
  class="fixed md:static z-30 flex flex-col justify-between h-screen w-64 bg-white border-r border-gray-200 shadow-lg transform md:translate-x-0 -translate-x-full transition-transform duration-300">
  
  <div class="overflow-y-auto">
    <div class="flex flex-col items-center justify-center h-32 border-b border-gray-200 p-4 space-y-2">
      <img src="<?= $base_url ?>img/gayu.png" alt="Logo"
           style="width: 64px; height: 64px;" 
           class="w-16 h-16 object-contain rounded-full shadow-md transition duration-300 hover:scale-105" />
      <h1 class="text-lg font-extrabold text-indigo-600 text-center leading-tight">PT Gayu Wicaksono</h1>
    </div>

    <nav class="p-4">
      <ul class="space-y-2">

        <li>
          <a href="<?= $base_url ?>home.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'home.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'home.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
            </svg>
            <span class="font-medium">Home</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>customer/customer-lihat.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'customer-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'customer-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span class="font-medium">Customer</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>pegawai/pegawai-lihat.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'pegawai-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'pegawai-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
            </svg>
            <span class="font-medium">Pegawai</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>produk/produk-lihat.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'produk-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'produk-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span class="font-medium">Produk</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>invoice/invoice-lihat.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'invoice-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'invoice-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="font-medium">Invoice</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>surat_jalan/suratjalan-lihat.php"
             class="flex items-center px-4 py-3 border-b
             <?= $current_page === 'suratjalan-lihat.php' ? 'border-indigo-600 bg-indigo-100 text-indigo-700' : 'border-gray-200 text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-600 rounded-md' ?> group transition-all duration-200 ease-in-out">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 <?= $current_page === 'suratjalan-lihat.php' ? 'text-indigo-700' : 'text-gray-500 group-hover:text-indigo-700' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 011 1v2a1 1 0 01-1 1h-1m-4-14H4m0 0v10m0-10l3-3m-3 3l3 3m7 5h2a2 2 0 002-2v-5a2 2 0 00-2-2h-2.5" />
            </svg>
            <span class="font-medium">Surat Jalan</span>
          </a>
        </li>

        <li>
          <a href="<?= $base_url ?>index.php"
             onclick="return confirmLogout(event)"
             class="flex items-center px-4 py-3 mt-10 text-gray-700 hover:bg-red-50 hover:text-red-600 hover:border-red-400 group transition-all duration-200 ease-in-out rounded-md">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="w-5 h-5 mr-3 text-gray-500 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H7a2 2 0 01-2-2V7a2 2 0 012-2h4a2 2 0 012 2v1" />
            </svg>
            <span class="font-medium">Logout</span>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>

<script>
  function confirmLogout(event) {
    const confirmation = confirm("Apakah kamu yakin ingin logout?");
    if (!confirmation) {
      event.preventDefault();
      return false;
    }
    return true;
  }
</script>