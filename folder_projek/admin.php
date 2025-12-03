<?php
session_start();
include('koneksi.php');

// Pastikan pengguna sudah login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

//AMBIL DATA pembelian dalam proses
$sql_pembelian = "SELECT tp.transaksi_id, p.nama_pembeli, p.alamat_pembeli, p.no_telepon, p.email,
                  pr.nama_produk, tp.jumlah, tp.total_harga, tp.tanggal, tp.metode_pembayaran
                  FROM Transaksi_Pembelian tp
                  JOIN Pembeli p ON tp.pembeli_id = p.pembeli_id
                  JOIN Produk pr ON tp.produk_id = pr.produk_id
                  WHERE tp.status_pembelian = 'proses'";
$result_pembelian = $conn->query($sql_pembelian);

//ambil data pengajuan supplier dalam proses
$sql_pengajuan = "SELECT ts.transaksi_id, s.nama_suplier, s.alamat, s.no_telepon, s.email,
                  ts.nama_produk, ts.jumlah, ts.harga_pembelian, ts.tanggal, ts.foto_produk
                  FROM Transaksi_Supplier ts
                  JOIN Supplier s ON ts.suplier_id = s.suplier_id
                  WHERE ts.status_pengajuan = 'proses'";
$result_pengajuan = $conn->query($sql_pengajuan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin - Sestaria.co</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #f9d423, #ff4e50);
      background-repeat: no-repeat;
      background-attachment: fixed;
      background-size: cover;
      min-height: 100vh;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      max-width: 90%;
      max-height: 80%;
      overflow: auto;
    }
    .close-btn {
      position: absolute;
      top: 10px;
      right: 10px;
      font-size: 30px;
      font-weight: bold;
      color: #ffffffff;
      cursor: pointer;
    }
    @media (max-width: 768px) {
      .modal-content {
        max-width: 100%;
        max-height: 70%;
      }
      .close-btn {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

<nav class="bg-white shadow-md p-4 flex justify-between items-center sticky top-0 z-50">
  <h1 class="text-2xl font-bold text-red-600">SESTARIA.CO</h1>
  <ul class="flex space-x-6 text-gray-700">
    <li><a href="index.php" class="hover:text-red-600 transition">Home</a></li>
    <li><a href="admin.php" class="hover:text-red-600 transition">Admin</a></li>
    <li><a href="produk.php" class="hover:text-red-600 transition">Product</a></li>
    <li><a href="supplier.php" class="hover:text-red-600 transition">Supplier</a></li>
    <li><a href="history.php" class="hover:text-red-600 transition">History</a></li>
    <li><a href="logout.php" class="hover:text-red-600 transition text-red-600">Logout</a></li>
  </ul>
</nav>

<main class="container mx-auto mt-10 px-4 max-w-7xl">
  <h1 class="text-4xl font-bold text-gray-800 mb-10 text-center">Admin Panel</h1>
  
  <!-- Pembelian Dalam Proses -->
  <section class="mb-16 bg-white rounded-xl shadow-lg p-8">
    <h2 class="text-3xl font-semibold mb-6 text-red-600 border-b border-red-300 pb-3">Pembelian Dalam Proses</h2>
    <?php if ($result_pembelian && $result_pembelian->num_rows > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg text-gray-800">
          <thead class="bg-red-100 text-red-700 font-semibold">
            <tr>
              <th class="border px-4 py-3 text-left">ID</th>
              <th class="border px-4 py-3 text-left">Nama Pembeli</th>
              <th class="border px-4 py-3 text-left">Alamat</th>
              <th class="border px-4 py-3 text-left">No. Telepon</th>
              <th class="border px-4 py-3 text-left">Email</th>
              <th class="border px-4 py-3 text-left">Produk</th>
              <th class="border px-4 py-3 text-left">Jumlah</th>
              <th class="border px-4 py-3 text-left">Total Harga</th>
              <th class="border px-4 py-3 text-left">Tanggal</th>
              <th class="border px-4 py-3 text-left">Metode Bayar</th>
              <th class="border px-4 py-3 text-left">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result_pembelian->fetch_assoc()): ?>
            <tr class="hover:bg-red-50">
              <td class="border px-4 py-2"><?= $row['transaksi_id'] ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_pembeli']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['alamat_pembeli']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['no_telepon']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_produk']) ?></td>
              <td class="border px-4 py-2"><?= $row['jumlah'] ?></td>
              <td class="border px-4 py-2">Rp <?= number_format($row['total_harga'],0,',','.') ?></td>
              <td class="border px-4 py-2"><?= $row['tanggal'] ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['metode_pembayaran']) ?></td>
              <td class="border px-4 py-2 space-y-2">
                <a href="admin_action.php?konfirmasi_pembelian=<?= $row['transaksi_id'] ?>" 
                   onclick="return confirm('Konfirmasi pembelian ini?')" 
                   class="block bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 text-center">Konfirmasi</a>
                <a href="admin_action.php?batal_pembelian=<?= $row['transaksi_id'] ?>" 
                   onclick="return confirm('Batalkan pembelian ini?')" 
                   class="block bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-center">Batal</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-gray-700 text-center">Tidak ada pembelian dalam proses.</p>
    <?php endif; ?>
  </section>
  
  <!-- Pengajuan Supplier Dalam Proses -->
  <section class="bg-white rounded-xl shadow-lg p-8">
    <h2 class="text-3xl font-semibold mb-6 text-red-600 border-b border-red-300 pb-3">Pengajuan Supplier Dalam Proses</h2>
    <?php if ($result_pengajuan && $result_pengajuan->num_rows > 0): ?>
      <div class="overflow-x-auto">
        <table class="min-w-full border border-gray-300 rounded-lg text-gray-800">
          <thead class="bg-red-100 text-red-700 font-semibold">
            <tr>
              <th class="border px-4 py-3 text-left">ID</th>
              <th class="border px-4 py-3 text-left">Nama Supplier</th>
              <th class="border px-4 py-3 text-left">Alamat Supplier</th>
              <th class="border px-4 py-3 text-left">No. Telepon</th>
              <th class="border px-4 py-3 text-left">Email Supplier</th>
              <th class="border px-4 py-3 text-left">Nama Produk</th>
              <th class="border px-4 py-3 text-left">Jumlah</th>
              <th class="border px-4 py-3 text-left">Harga Pembelian</th>
              <th class="border px-4 py-3 text-left">Tanggal</th>
              <th class="border px-4 py-3 text-left">Foto Produk</th>
              <th class="border px-4 py-3 text-left">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result_pengajuan->fetch_assoc()): ?>
            <tr class="hover:bg-red-50">
              <td class="border px-4 py-2"><?= $row['transaksi_id'] ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_suplier']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['alamat']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['no_telepon']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['email']) ?></td>
              <td class="border px-4 py-2"><?= htmlspecialchars($row['nama_produk']) ?></td>
              <td class="border px-4 py-2"><?= $row['jumlah'] ?></td>
              <td class="border px-4 py-2">Rp <?= number_format($row['harga_pembelian'],0,',','.') ?></td>
              <td class="border px-4 py-2"><?= $row['tanggal'] ?></td>
              <td class="border px-4 py-2">
                <?php if ($row['foto_produk']): ?>
                  <button onclick="openModal('modal-<?= $row['transaksi_id'] ?>')" class="text-blue-600 hover:underline">Lihat Foto</button>
                  <div id="modal-<?= $row['transaksi_id'] ?>" class="modal">
                    <div class="modal-content">
                      <span onclick="closeModal('modal-<?= $row['transaksi_id'] ?>')" class="close-btn">&times;</span>
                      <img src="<?= $row['foto_produk'] ?>" alt="Foto Produk" class="w-full h-auto" />
                    </div>
                  </div>
                <?php else: ?>
                  <p class="text-red-600">Tidak ada foto</p>
                <?php endif; ?>
              </td>
              <td class="border px-4 py-2">
                <button onclick="toggleForm(<?= $row['transaksi_id'] ?>)" 
                        class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700 w-full mb-2">Terima</button>
                <a href="admin_action.php?batal_pengajuan=<?= $row['transaksi_id'] ?>" 
                   onclick="return confirm('Batalkan pengajuan ini?')" 
                   class="block bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 text-center">Batal</a>

                <form action="admin_action.php" method="POST" id="form-<?= $row['transaksi_id'] ?>" class="hidden mt-3">
                  <input type="hidden" name="transaksi_id" value="<?= $row['transaksi_id'] ?>" />
                  <input type="number" name="harga_jual" min="0" step="1000" required placeholder="Masukkan Harga Jual" 
                         class="border border-gray-300 rounded px-3 py-2 w-full mb-2" />
                  <button type="submit" name="konfirmasi_pengajuan" 
                          class="w-full bg-green-700 text-white py-2 rounded hover:bg-green-800">Simpan & Terima</button>
                </form>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="text-gray-700 text-center">Tidak ada pengajuan supplier dalam proses.</p>
    <?php endif; ?>
  </section>
</main>

<script>
// Fungsi untuk membuka modal
function openModal(modalId) {
  document.getElementById(modalId).style.display = 'flex';
}

// Fungsi untuk menutup modal
function closeModal(modalId) {
  document.getElementById(modalId).style.display = 'none';
}

function toggleForm(id) {
  const form = document.getElementById('form-' + id);
  form.classList.toggle('hidden');
}
</script>

</body>
</html>
