<?php
session_start();
include('koneksi.php'); // Pastikan file koneksi.php sudah tersedia

// Cek jika user sudah login, arahkan ke index.php
if (isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // --- Menggunakan Prepared Statement untuk Keamanan (Pencegahan SQL Injection) ---
    $query = "SELECT username, password FROM admin WHERE username = ?";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();
            
            // Verifikasi password (asumsi password di-hash menggunakan password_hash)
            if (password_verify($password, $admin['password'])) {
                // Login Berhasil
                $_SESSION['admin'] = $admin['username'];
                header("Location: index.php"); 
                exit();
            } else {
                $error = "Username atau Password salah!";
            }
        } else {
            $error = "Username atau Password salah!";
        }
        $stmt->close();
    } else {
        $error = "Terjadi kesalahan pada database.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Sestaria.co</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Style Body Disesuaikan dengan index.php */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Gradient yang sama */
            background: linear-gradient(135deg, #f9d423, #ff4e50); 
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center">

    <div class="bg-white bg-opacity-95 p-10 rounded-xl shadow-2xl w-full max-w-sm transform hover:scale-[1.01] transition duration-300">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-extrabold text-red-600 mb-2 drop-shadow-sm">Masuk</h2>
            <p class="text-gray-500">Akses Panel Admin Sestaria.co</p>
        </div>
        
        <?php if ($error) : ?>
            <p class='bg-red-100 text-red-700 p-3 rounded-lg text-center mb-4 border border-red-300 text-sm'>
                <?= htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="mb-5">
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" id="username" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required autocomplete="username">
            </div>
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" id="password" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required autocomplete="current-password">
            </div>
            <button type="submit" 
                    class="w-full bg-red-600 text-white font-bold p-3 rounded-lg hover:bg-red-700 transition shadow-lg">
                LOGIN
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="register.php" class="text-red-600 hover:text-red-800 text-sm font-medium">Belum punya akun? Daftar sekarang</a>
        </div>
    </div>

</body>
</html>