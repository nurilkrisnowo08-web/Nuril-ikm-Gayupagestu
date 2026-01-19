<?php
include 'koneksi.php';

// Ambil data dari database
$customerQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customer");
$productQuery  = mysqli_query($conn, "SELECT COUNT(*) AS total FROM produk");
$employeeQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pegawai");
$invoiceQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM invoice ");

$totalCustomer = mysqli_fetch_assoc($customerQuery)['total'];
$totalProduct  = mysqli_fetch_assoc($productQuery)['total'];
$totalEmployee = mysqli_fetch_assoc($employeeQuery)['total'];
$totalInvoice = mysqli_fetch_assoc($invoiceQuery)['total'];

// Daftar kartu dengan ikon SVG khusus
$cards = [
  [
    'title' => 'Total Customer',
    'value' => $totalCustomer,
    'color' => 'blue',
    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A6 6 0 0112 15a6 6 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />'
  ],
  [
    'title' => 'Total Produk',
    'value' => $totalProduct,
    'color' => 'green',
    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 12V4H4v8m16 0v8H4v-8m16 0H4" />' // box icon
  ],
  [
    'title' => 'Total Pegawai',
    'value' => $totalEmployee,
    'color' => 'red',
    'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A6 6 0 0112 15a6 6 0 016.879 2.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />'
  ],
  [
  'title' => 'Total Invoice',
  'value' => $totalInvoice,
  'color' => 'indigo',
  'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a1 1 0 011 1v14a1 1 0 01-1 1H7a1 1 0 01-1-1V5a1 1 0 011-1z" />'
],

];

foreach ($cards as $card) {
  echo "
    <div class='bg-white p-6 rounded-xl shadow hover:shadow-lg transition duration-300 transform hover:-translate-y-1'>
      <div class='flex items-center justify-center w-14 h-14 mb-4 rounded-full bg-{$card['color']}-100 text-{$card['color']}-600'>
        <svg class='w-7 h-7' fill='none' stroke='currentColor' stroke-width='2' viewBox='0 0 24 24'>
          {$card['icon']}
        </svg>
      </div>
      <h3 class='text-xl font-semibold text-gray-800 mb-1'>{$card['title']}</h3>
      <p class='text-gray-500 text-sm mb-2'>Data terbaru</p>
      <p class='text-3xl font-bold text-{$card['color']}-700'>{$card['value']}</p>
    </div>
  ";
}
?>
