<?php
session_start();

// Cek jika admin belum login, arahkan ke halaman login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Selamat Datang | Sestaria.co</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f9d423, #ff4e50);
      min-height: 100vh;
    }
  </style>
</head>
<body class="flex flex-col justify-center items-center text-center px-4">

  <header>
    <h1 class="text-6xl font-extrabold text-white drop-shadow-lg mb-6">Sestaria.co</h1>
    <p class="text-white text-lg max-w-xl mx-auto mb-12">
      Temukan produk terbaik kami dengan mudah dan cepat. Mulai belanja sekarang!
    </p>
  </header>

  <nav class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-md w-full">
    <a href="admin.php" class="bg-white bg-opacity-90 rounded-lg py-4 font-semibold text-red-600 hover:bg-red-600 hover:text-white transition shadow-lg">
      admin
    </a>
    <a href="produk.php" class="bg-white bg-opacity-90 rounded-lg py-4 font-semibold text-red-600 hover:bg-red-600 hover:text-white transition shadow-lg">
      produk
    </a>
    <a href="supplier.php" class="bg-white bg-opacity-90 rounded-lg py-4 font-semibold text-red-600 hover:bg-red-600 hover:text-white transition shadow-lg">
      Supplier
    </a>
    <a href="history.php" class="bg-white bg-opacity-90 rounded-lg py-4 font-semibold text-red-600 hover:bg-red-600 hover:text-white transition shadow-lg">
      History
    </a>
  </nav>

  <footer class="mt-16 text-white opacity-80 text-sm">
    &copy; 2025 Sestaria.co. All rights reserved.
  </footer>

</body>
</html>
