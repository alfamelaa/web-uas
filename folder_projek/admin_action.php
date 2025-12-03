<?php
include 'koneksi.php';

function redirect_alert($msg, $url = 'admin.php') {
    echo "<script>alert('{$msg}'); window.location='{$url}';</script>";
    exit;
}

// Konfirmasi pembelian
if (isset($_GET['konfirmasi_pembelian'])) {
    $id = intval($_GET['konfirmasi_pembelian']); //ubaah
    $sql = "SELECT produk_id, jumlah FROM Transaksi_Pembelian WHERE transaksi_id = ? AND status_pembelian = 'proses'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {     //meriksa apakh ada 1 baris dari query
        $data = $res->fetch_assoc(); // Mengambil data hasil query
        $stmt2 = $conn->prepare("UPDATE Produk SET stok = stok - ? WHERE produk_id = ?");
        $stmt2->bind_param("ii", $data['jumlah'], $data['produk_id']); // Mengikat parameter
        $stmt2->execute();  // Menjalankan query yang telah dipersiapkan
        $stmt3 = $conn->prepare("UPDATE Transaksi_Pembelian SET status_pembelian = 'lunas' WHERE transaksi_id = ?"); //nyiapin query untuk eks
        $stmt3->bind_param("i", $id);
        $stmt3->execute();
        redirect_alert("Pembelian berhasil dikonfirmasi dan stok diperbarui.");
    } else {
        redirect_alert("Pembelian tidak ditemukan atau sudah diproses.");
    }
}

// Batal pembelian
if (isset($_GET['batal_pembelian'])) { //memeriksa parameter
    $id = intval($_GET['batal_pembelian']);
    $stmt = $conn->prepare("UPDATE Transaksi_Pembelian SET status_pembelian = 'batal' WHERE transaksi_id = ? AND status_pembelian = 'proses'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    redirect_alert("Pembelian dibatalkan.");
}

// Batal pengajuan
if (isset($_GET['batal_pengajuan'])) { //diliat
    $id = intval($_GET['batal_pengajuan']);
    $stmt = $conn->prepare("UPDATE Transaksi_Supplier SET status_pengajuan = 'batal' WHERE transaksi_id = ? AND status_pengajuan = 'proses'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    redirect_alert("Pengajuan dibatalkan.");
}

// Konfirmasi pengajuan supplier
if (isset($_POST['konfirmasi_pengajuan'])) { // tdk
    $id = intval($_POST['transaksi_id']);
    $harga_jual = floatval($_POST['harga_jual']);
    
    // Mengambil data transaksi supplier berdasarkan transaksi_id
    $sql = "SELECT suplier_id, nama_produk, deskripsi, jumlah FROM Transaksi_Supplier WHERE transaksi_id = ? AND status_pengajuan = 'proses'";
    $stmt = $conn->prepare($sql); // nyiapin query
    $stmt->bind_param("i", $id); // ikat parameter
    $stmt->execute(); // jalankan query
    $res = $stmt->get_result();
    
    if ($res->num_rows === 1) {
        $data = $res->fetch_assoc();// mengambil data hasil query
        
        // Langkah 1: Menyimpan produk baru ke dalam tabel Produk
        $ins = $conn->prepare("INSERT INTO Produk (nama_produk, deskripsi, harga, stok, suplier_id) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param("ssdii", $data['nama_produk'], $data['deskripsi'], $harga_jual, $data['jumlah'], $data['suplier_id']);
        $ins->execute();
        
        // Langkah 2: Mendapatkan produk_id yang baru dimasukkan
        $produk_id = $conn->insert_id;

        // Langkah 3: Memperbarui Transaksi_Supplier dengan produk_id yang baru
        $upd = $conn->prepare("UPDATE Transaksi_Supplier SET produk_id = ?, status_pengajuan = 'diterima' WHERE transaksi_id = ?");
        $upd->bind_param("ii", $produk_id, $id);
        $upd->execute();
        
        // Redirect atau menampilkan pesan sukses
        redirect_alert("Pengajuan supplier diterima dan produk ditambahkan.");
    } else {
        redirect_alert("Pengajuan tidak ditemukan atau sudah diproses.");
    }
}
// Jika tidak ada aksi, redirect ke admin.php
header("Location: admin.php");
exit;
?>
