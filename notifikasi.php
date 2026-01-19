<?php
function showNotification() {
  if (!empty($_SESSION['notification'])) {
    $notif = $_SESSION['notification'];
    $type = $notif['type'] ?? 'info';
    $message = $notif['message'] ?? '';

    $bgColor = match($type) {
      'success' => 'bg-green-100 border-green-500 text-green-700',
      'error'   => 'bg-red-100 border-red-500 text-red-700',
      default   => 'bg-blue-100 border-blue-500 text-blue-700',
    };

    echo "  
      <div id='notification' class='relative p-4 mb-6 border rounded-lg {$bgColor}' role='alert'>
        <button type='button' onclick='closeNotification()' class='absolute top-2 right-2 text-xl font-bold leading-none focus:outline-none'>&times;</button>
        <strong class='capitalize'>" . ucfirst($type) . ":</strong> {$message}
      </div>
      <script>
        function closeNotification() {
          const notif = document.getElementById('notification');
          if (notif) {
            notif.style.display = 'none';
          }
        }
      </script>
    ";

    unset($_SESSION['notification']);
  }
}
?>
