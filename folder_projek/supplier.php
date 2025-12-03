<?php
include 'koneksi.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_suplier = trim($_POST['nama_suplier']);
    $alamat = trim($_POST['alamat']);
    $email = trim($_POST['email']);
    $no_telepon = trim($_POST['no_telepon']);
    $nama_produk = trim($_POST['nama_produk']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga_pembelian = floatval($_POST['harga_pembelian']);
    $jumlah = intval($_POST['jumlah']);
    $tanggal = date('Y-m-d');

    // Menangani upload foto produk
    $foto_produk = $_FILES['foto_produk'];
    $foto_error = $foto_produk['error'];
    $foto_temp = $foto_produk['tmp_name'];
    $foto_name = $foto_produk['name'];
    $foto_size = $foto_produk['size'];

    // Validasi foto
    if ($foto_error === 0) {
        $ext = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed_extensions) && $foto_size <= 5000000) {  // Maksimal 5MB
            $new_foto_name = uniqid('', true) . '.' . $ext;
            $upload_dir = 'uploads/';
            $upload_path = $upload_dir . $new_foto_name;
            
            if (move_uploaded_file($foto_temp, $upload_path)) {
                $foto_url = $upload_path; // Foto berhasil diupload
            } else {
                $message = "Terjadi kesalahan saat mengupload foto.";
            }
        } else {
            $message = "Tipe file foto tidak valid atau ukuran file terlalu besar.";
        }
    } else {
        $message = "Terjadi kesalahan pada file foto.";
    }

    // Validasi form dan insert data ke database
    if ($nama_suplier && $alamat && $email && $no_telepon && $nama_produk && $deskripsi && $harga_pembelian > 0 && $jumlah > 0 && isset($foto_url)) {
        // Cek apakah supplier sudah ada, jika tidak, insert supplier baru
        $stmt_check = $conn->prepare("SELECT suplier_id FROM Supplier WHERE nama_suplier = ? LIMIT 1");
        $stmt_check->bind_param("s", $nama_suplier);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();

        if ($result_check->num_rows > 0) {
            $supplier = $result_check->fetch_assoc();
            $suplier_id = $supplier['suplier_id'];
        } else {
            $stmt_insert_supplier = $conn->prepare("INSERT INTO Supplier (nama_suplier, alamat, email, no_telepon) VALUES (?, ?, ?, ?)");
            $stmt_insert_supplier->bind_param("ssss", $nama_suplier, $alamat, $email, $no_telepon);
            $stmt_insert_supplier->execute();
            $suplier_id = $stmt_insert_supplier->insert_id;
            $stmt_insert_supplier->close();
        }
        $stmt_check->close();

        // Insert ke Transaksi_Supplier dengan foto produk
        $stmt_insert_transaksi = $conn->prepare("INSERT INTO Transaksi_Supplier (suplier_id, produk_id, jumlah, harga_pembelian, tanggal, nama_produk, deskripsi, foto_produk, status_pengajuan) VALUES (?, NULL, ?, ?, ?, ?, ?, ?, 'proses')");
        $stmt_insert_transaksi->bind_param("iidssss", $suplier_id, $jumlah, $harga_pembelian, $tanggal, $nama_produk, $deskripsi, $foto_url);
        $stmt_insert_transaksi->execute();
        $stmt_insert_transaksi->close();

        $message = "Pengajuan produk berhasil dikirim, tunggu konfirmasi dari admin.";
    } else {
        $message = "Mohon isi semua data dengan lengkap dan benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Supplier | Sestaria.co</title>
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
  <h1 class="text-3xl font-bold mb-6 text-red-600">Form Pengajuan Produk Supplier</h1>

  <?php if ($message): ?>
    <div class="mb-6 p-4 bg-green-100 text-green-700 rounded"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST" action="supplier.php" enctype="multipart/form-data" class="space-y-6">
    <div>
      <label for="nama_suplier" class="block mb-1 font-medium">Nama Supplier *</label>
      <input type="text" id="nama_suplier" name="nama_suplier" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="alamat" class="block mb-1 font-medium">Alamat *</label>
      <textarea id="alamat" name="alamat" required class="w-full border rounded px-3 py-2"></textarea>
    </div>
    <div>
      <label for="email" class="block mb-1 font-medium">Email *</label>
      <input type="email" id="email" name="email" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="no_telepon" class="block mb-1 font-medium">No. Telepon *</label>
      <input type="text" id="no_telepon" name="no_telepon" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="nama_produk" class="block mb-1 font-medium">Nama Produk *</label>
      <input type="text" id="nama_produk" name="nama_produk" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="deskripsi" class="block mb-1 font-medium">Deskripsi Produk *</label>
      <textarea id="deskripsi" name="deskripsi" required class="w-full border rounded px-3 py-2"></textarea>
    </div>
    <div>
      <label for="harga_pembelian" class="block mb-1 font-medium">Harga Pembelian *</label>
      <input type="number" step="0.01" id="harga_pembelian" name="harga_pembelian" required class="w-full border rounded px-3 py-2" />
    </div>
    <div>
      <label for="jumlah" class="block mb-1 font-medium">Jumlah *</label>
      <input type="number" id="jumlah" name="jumlah" required class="w-full border rounded px-3 py-2" />
    </div>
    <!-- Menambahkan input untuk foto produk -->
    <div>
      <label for="foto_produk" class="block mb-1 font-medium">Foto Produk *</label>
      <input type="file" id="foto_produk" name="foto_produk" accept="image/*" required class="w-full border rounded px-3 py-2" />
    </div>
    <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded hover:bg-red-700 transition">Kirim Pengajuan</button>
  </form>
</main>

</body>
</html>
