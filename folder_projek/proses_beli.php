<?php
include 'koneksi.php';

// Ambil data dari form
$produk_id = $_POST['produk_id'];
$jumlah = intval($_POST['jumlah']);

// Validasi input sederhana
if ($jumlah < 1) {
    die("Jumlah pembelian tidak valid.");
}

// Ambil data produk untuk cek stok dan harga
$sql = "SELECT harga, stok FROM Produk WHERE produk_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $produk_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Produk tidak ditemukan.");
}

$produk = $result->fetch_assoc();

if ($produk['stok'] < $jumlah) {
    die("Stok produk tidak cukup.");// mennutup eksekusi
}

// Hitung total harga
$total_harga = $produk['harga'] * $jumlah;

// Insert pembeli default (karena tidak ada login, kita pakai pembeli default atau session nanti)
$pembeli_nama = "Pembeli Umum"; // nanti bisa dikembangkan form input pembeli
$pembeli_alamat = "";
$pembeli_telepon = "";
$pembeli_email = "";

// Cek apakah pembeli sudah ada (optional), kalau tidak insert pembeli baru
// Untuk sekarang, kita insert pembeli baru setiap pembelian untuk demo

$sql_insert_pembeli = "INSERT INTO Pembeli (nama_pembeli, alamat_pembeli, no_telepon, email) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql_insert_pembeli);
$stmt->bind_param("ssss", $pembeli_nama, $pembeli_alamat, $pembeli_telepon, $pembeli_email);
$stmt->execute();
$pembeli_id = $stmt->insert_id;

// Insert transaksi pembelian
$sql_insert_transaksi = "INSERT INTO Transaksi_Pembelian (pembeli_id, produk_id, jumlah, total_harga, tanggal, metode_pembayaran, status_pembelian) VALUES (?, ?, ?, ?, NOW(), ?, 'proses')";
$metode_pembayaran = "Belum Dipilih"; // bisa dikembangkan nanti

$stmt = $conn->prepare($sql_insert_transaksi);
$stmt->bind_param("iiids", $pembeli_id, $produk_id, $jumlah, $total_harga, $metode_pembayaran);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Pembelian berhasil dicatat dan sedang diproses.";
} else {
    echo "Terjadi kesalahan saat menyimpan data pembelian.";
}

$stmt->close();
$conn->close();
?>
