<?php
include 'koneksi.php';

// MENGGUNAKAN JOIN: 
// Kita LEFT JOIN ke Transaksi_Supplier (ts) untuk mengambil kolom foto_produk.
// LEFT JOIN memastikan semua produk dari tabel Produk (p) tetap muncul, 
// meskipun tidak ada entri yang cocok di Transaksi_Supplier.
$sql = "SELECT p.produk_id, p.nama_produk, p.harga, ts.foto_produk
        FROM Produk p
        LEFT JOIN Transaksi_Supplier ts ON p.produk_id = ts.produk_id
        LIMIT 10"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Produk | Sestaria.co</title>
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

    <main>
        <section id="produk" class="p-6">
            <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">All Items!</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <?php 
                            // LOGIKA BARU: Tentukan jalur gambar berdasarkan hasil JOIN
                            if (!empty($row['foto_produk'])) {
                                // Jika foto_produk ADA (berisi nama file random dari tabel Transaksi_Supplier)
                                // Kita gunakan nilai foto_produk sebagai path, karena kolom tersebut 
                                // di Transaksi_Supplier sudah menyimpan path lengkap (uploads/...)
                                $image_path = $row['foto_produk']; 
                            } else {
                                // Jika foto_produk KOSONG/NULL (karena LEFT JOIN tidak menemukan pasangan),
                                // itu berarti produk statis.
                                $image_path = "images/produk" . $row['produk_id'] . ".png";
                            }
                        ?>
                        <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition transform hover:scale-105">
                            
                            <div class="h-64 flex justify-center items-center overflow-hidden bg-gray-100 rounded-t-2xl">
                                <img 
                                    src="<?= $image_path ?>" 
                                    alt="<?= htmlspecialchars($row['nama_produk']) ?>" 
                                    class="w-full h-full object-contain"
                                    onerror="this.onerror=null;this.src='images/placeholder_image.png';" 
                                />
                            </div>
                            
                            <div class="p-4">
                                <h3 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($row['nama_produk']) ?></h3>
                                <p class="text-md text-gray-500 mb-2">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                                <a href="product.php?id=<?= $row['produk_id'] ?>" class="text-sm text-red-500 hover:underline">Lihat Detail</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-gray-800 col-span-full">Tidak ada produk tersedia.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

</body>
</html>