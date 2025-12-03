<?php
include 'koneksi.php';

// Hapus history jika ada permintaan
if (isset($_GET['hapus_history'])) { // ada atau tidak
    $id = intval($_GET['hapus_history']);
    $stmt = $conn->prepare("DELETE FROM History WHERE id_history = ?"); // query
    $stmt->bind_param("i", $id); // mengikat query
    $stmt->execute(); // menjalankan query
    $stmt->close(); // menutup koneksi
    header("Location: history.php"); // redirect ke halaman history.php
    exit;
}

// Ambil history pembelian lengkap dengan status 
$sql_pembelian = "
    SELECT h.id_history, h.tipe, h.id_referensi, h.tanggal_history,
           p.nama_pembeli, pr.nama_produk AS produk_pembelian,
           tp.status_pembelian
    FROM History h
    LEFT JOIN Transaksi_Pembelian tp ON (h.tipe = 'pembelian' AND h.id_referensi = tp.transaksi_id)
    LEFT JOIN Pembeli p ON tp.pembeli_id = p.pembeli_id
    LEFT JOIN Produk pr ON tp.produk_id = pr.produk_id
    WHERE h.tipe = 'pembelian'
    ORDER BY h.tanggal_history DESC 
"; 
$result_pembelian = $conn->query($sql_pembelian);

// Ambil history pengajuan supplier lengkap dengan status
$sql_pengajuan = "
    SELECT h.id_history, h.tipe, h.id_referensi, h.tanggal_history,
           s.nama_suplier, ts.nama_produk AS produk_pengajuan,
           ts.status_pengajuan
    FROM History h
    LEFT JOIN Transaksi_Supplier ts ON (h.tipe = 'pengajuan' AND h.id_referensi = ts.transaksi_id)
    LEFT JOIN Supplier s ON ts.suplier_id = s.suplier_id
    WHERE h.tipe = 'pengajuan'
    ORDER BY h.tanggal_history DESC
";
$result_pengajuan = $conn->query($sql_pengajuan);

// Fungsi helper tampilkan status dengan warna
function tampilkanStatus($status, $tipe) {
    if ($tipe == 'pembelian') {
        switch ($status) {
            case 'proses': return '<span class="text-yellow-600 font-semibold">Pending</span>';
            case 'lunas': return '<span class="text-green-600 font-semibold">Paid</span>';
            case 'batal': return '<span class="text-red-600 font-semibold">Batal</span>';
            default: return htmlspecialchars($status);
        }
    } elseif ($tipe == 'pengajuan') {
        switch ($status) {
            case 'proses': return '<span class="text-yellow-600 font-semibold">Pending</span>';
            case 'diterima': return '<span class="text-green-600 font-semibold">Diterima</span>';
            case 'batal': return '<span class="text-red-600 font-semibold">Batal</span>';
            default: return htmlspecialchars($status);
        }
    }
    return htmlspecialchars($status);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>History - Sestaria.co</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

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

<main class="container mx-auto mt-10 px-4 flex-grow max-w-7xl">

  <h1 class="text-3xl font-semibold mb-6">History Aktivitas</h1>

  <!-- History Pembelian -->
  <section class="mb-12 bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-semibold mb-4 text-red-600 border-b border-red-300 pb-2">History Pembelian</h2>
    <?php if ($result_pembelian && $result_pembelian->num_rows > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg text-gray-800">
          <thead class="bg-red-100 text-red-700 font-semibold">
            <tr>
              <th class="border px-4 py-2">ID History</th>
              <th class="border px-4 py-2">Nama Pembeli</th>
              <th class="border px-4 py-2">Produk</th>
              <th class="border px-4 py-2">Tanggal</th>
              <th class="border px-4 py-2">Status</th>
              <th class="border px-4 py-2">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result_pembelian->fetch_assoc()): ?> 
              <tr class="hover:bg-red-50">
                <td class="border px-4 py-2"><?= $row['id_history'] ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_pembeli']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['produk_pembelian']) ?></td>
                <td class="border px-4 py-2"><?= $row['tanggal_history'] ?></td>
                <td class="border px-4 py-2"><?= tampilkanStatus($row['status_pembelian'], 'pembelian') ?></td>
                <td class="border px-4 py-2">
                  <a href="?hapus_history=<?= $row['id_history'] ?>" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700" onclick="return confirm('Hapus history ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>Tidak ada history pembelian.</p>
    <?php endif; ?>
  </section>

  <!-- History Pengajuan Supplier -->
  <section class="bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-semibold mb-4 text-red-600 border-b border-red-300 pb-2">History Pengajuan Supplier</h2>
    <?php if ($result_pengajuan && $result_pengajuan->num_rows > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg text-gray-800">
          <thead class="bg-red-100 text-red-700 font-semibold">
            <tr>
              <th class="border px-4 py-2">ID History</th>
              <th class="border px-4 py-2">Nama Supplier</th>
              <th class="border px-4 py-2">Produk</th>
              <th class="border px-4 py-2">Tanggal</th>
              <th class="border px-4 py-2">Status</th>
              <th class="border px-4 py-2">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result_pengajuan->fetch_assoc()): ?>
              <tr class="hover:bg-red-50">
                <td class="border px-4 py-2"><?= $row['id_history'] ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_suplier']) ?></td>
                <td class="border px-4 py-2"><?= htmlspecialchars($row['produk_pengajuan']) ?></td>
                <td class="border px-4 py-2"><?= $row['tanggal_history'] ?></td>
                <td class="border px-4 py-2"><?= tampilkanStatus($row['status_pengajuan'], 'pengajuan') ?></td>
                <td class="border px-4 py-2">
                  <a href="?hapus_history=<?= $row['id_history'] ?>" class="bg-red-600 text-white px-2 py-1 rounded hover:bg-red-700" onclick="return confirm('Hapus history ini?')">Hapus</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>Tidak ada history pengajuan supplier.</p>
    <?php endif; ?>
  </section>

</main>

</body>
</html>
