<?php
include 'koneksi.php';

// Ambil produk_id dari URL, default ke 1 jika tidak ada
$produk_id = isset($_GET['id']) ? (int)$_GET['id'] : 1; 

// PERUBAHAN SQL UTAMA: Menggunakan LEFT JOIN untuk mengambil foto_produk
// Kita JOIN ke Transaksi_Supplier (ts) berdasarkan produk_id.
// Ini memungkinkan kita mengambil nama file foto random (ts.foto_produk) jika tersedia.
$sql = "SELECT p.*, ts.foto_produk
        FROM Produk p
        LEFT JOIN Transaksi_Supplier ts ON p.produk_id = ts.produk_id
        WHERE p.produk_id = ?";

// Query data produk berdasarkan produk_id
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $produk_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Produk tidak ditemukan.");
}

// Data produk kini sudah termasuk kolom ts.foto_produk (yang mungkin NULL)
$produk = $result->fetch_assoc(); 

// PENTING: Tentukan jalur gambar di sini
if (!empty($produk['foto_produk'])) {
    // Jika foto_produk ADA (berisi path lengkap dari Transaksi_Supplier)
    $image_path = $produk['foto_produk']; 
} else {
    // Jika foto_produk KOSONG/NULL (produk statis)
    $image_path = "images/produk" . $produk_id . ".png";
}

$message = '';
// ... (Logika POST method dan transaksi tetap dipertahankan)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_pembeli = trim($_POST['nama_pembeli']);
    $alamat_pembeli = trim($_POST['alamat_pembeli']);
    $no_telepon = trim($_POST['no_telepon']);
    $email = trim($_POST['email']);
    $jumlah = intval($_POST['jumlah']);
    $metode_pembayaran = $_POST['metode_pembayaran'];

    // Validasi input
    if ($nama_pembeli && $alamat_pembeli && $no_telepon && $email && $jumlah > 0 && $jumlah <= $produk['stok'] && $metode_pembayaran) {
        // Simpan data pembeli
        $stmt1 = $conn->prepare("INSERT INTO Pembeli (nama_pembeli, alamat_pembeli, no_telepon, email) VALUES (?, ?, ?, ?)");
        $stmt1->bind_param("ssss", $nama_pembeli, $alamat_pembeli, $no_telepon, $email);
        $stmt1->execute();
        $pembeli_id = $stmt1->insert_id;
        $stmt1->close();

        // Hitung total harga
        $total_harga = $produk['harga'] * $jumlah;
        $tanggal = date('Y-m-d');

        // Simpan transaksi pembelian dengan status 'proses'
        $stmt2 = $conn->prepare("INSERT INTO Transaksi_Pembelian (pembeli_id, produk_id, jumlah, total_harga, tanggal, metode_pembayaran, status_pembelian) VALUES (?, ?, ?, ?, ?, ?, 'proses')");
        $stmt2->bind_param("iiidss", $pembeli_id, $produk_id, $jumlah, $total_harga, $tanggal, $metode_pembayaran);
        $stmt2->execute();
        $stmt2->close();

        $message = "Terima kasih, pembelian Anda telah diproses.";
    } else {
        $message = "Mohon isi semua data dengan benar dan jumlah tidak melebihi stok.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($produk['nama_produk']) ?> | Sestaria.co</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #f9d423, #ff4e50);
    min-height: 100vh;
  }
</style>
</head>
<body class="min-h-screen flex flex-col">

<nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
  <h1 class="text-2xl font-bold text-red-600">SESTARIA.CO</h1>
  <ul class="flex space-x-6 text-gray-700">
    <li><a href="index.php" class="hover:text-red-600 transition">Home</a></li>
    <li><a href="admin.php" class="hover:text-red-600 transition">Admin</a></li>
    <li><a href="produk.php" class="hover:text-red-600 transition">Product</a></li>
    <li><a href="supplier.php" class="hover:text-red-600 transition">Supplier</a></li>
    <li><a href="history.php" class="hover:text-red-600 transition">History</a></li>
  </ul>
</nav>

<main class="flex-grow container mx-auto px-6 py-12 max-w-4xl bg-white rounded-xl shadow p-8 mt-8">
  <h1 class="text-3xl font-bold mb-6 text-red-600"><?= htmlspecialchars($produk['nama_produk']) ?></h1>
  
  <div class="w-full h-80 flex justify-center items-center bg-gray-100 rounded-lg mb-6 overflow-hidden">
    <img 
      src="<?= $image_path ?>" 
      alt="<?= htmlspecialchars($produk['nama_produk']) ?>" 
      class="w-full h-full object-contain" 
    />
  </div>
  
  <p class="mb-4">Harga: <span class="font-semibold text-red-600">Rp <?= number_format($produk['harga'], 0, ',', '.') ?></span></p>
  <p class="mb-4">Stok tersedia: <span class="font-semibold"><?= $produk['stok'] ?></span></p>
  <p class="mb-6"><?= nl2br(htmlspecialchars($produk['deskripsi'])) ?></p>

  <?php if ($message): ?>
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" action="product.php?id=<?= $produk_id ?>" class="space-y-6">
    <div>
      <label for="nama_pembeli" class="block mb-1 font-medium">Nama Pembeli *</label>
      <input type="text" id="nama_pembeli" name="nama_pembeli" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="alamat_pembeli" class="block mb-1 font-medium">Alamat *</label>
      <textarea id="alamat_pembeli" name="alamat_pembeli" required class="w-full border rounded px-3 py-2"></textarea>
    </div>
    <div>
      <label for="no_telepon" class="block mb-1 font-medium">No. Telepon *</label>
      <input type="text" id="no_telepon" name="no_telepon" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="email" class="block mb-1 font-medium">Email *</label>
      <input type="email" id="email" name="email" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="jumlah" class="block mb-1 font-medium">Jumlah Pembelian *</label>
      <input type="number" id="jumlah" name="jumlah" min="1" max="<?= $produk['stok'] ?>" value="1" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="metode_pembayaran" class="block mb-1 font-medium">Metode Pembayaran *</label>
      <select id="metode_pembayaran" name="metode_pembayaran" required class="w-full border rounded px-3 py-2">
        <option value="">Pilih Metode Pembayaran</option>
        <option value="Transfer Bank">Transfer Bank</option>
        <option value="E-wallet">E-wallet</option>
        <option value="COD">COD (Bayar di Tempat)</option>
      </select>
    </div>
    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded hover:bg-red-700 transition">Beli Sekarang</button>
  </form>
</main>

</body>
</html>