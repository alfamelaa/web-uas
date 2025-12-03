<?php
include('koneksi.php'); // Pastikan file koneksi.php sudah tersedia

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil dan bersihkan data dari form
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = trim($_POST['email']);

    // 1. Validasi password
    if ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok.";
    } else {
        // 2. Cek apakah username sudah ada (MENGGUNAKAN PREPARED STATEMENT)
        $check_query = "SELECT username FROM admin WHERE username = ?";
        
        if ($stmt_check = $conn->prepare($check_query)) {
            $stmt_check->bind_param("s", $username);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();
            $stmt_check->close();

            if ($result_check->num_rows > 0) {
                $error = "Username sudah terdaftar. Silakan pilih username lain.";
            } else {
                // 3. Hash password sebelum disimpan
                $password_hash = password_hash($password, PASSWORD_BCRYPT);

                // 4. Query untuk memasukkan data user baru (MENGGUNAKAN PREPARED STATEMENT)
                $insert_query = "INSERT INTO admin (username, password, email) VALUES (?, ?, ?)";
                
                if ($stmt_insert = $conn->prepare($insert_query)) {
                    $stmt_insert->bind_param("sss", $username, $password_hash, $email);
                    
                    if ($stmt_insert->execute()) {
                        header("Location: login.php"); // Redirect ke halaman login setelah register berhasil
                        exit();
                    } else {
                        $error = "Gagal mendaftar. Coba lagi: " . $stmt_insert->error;
                    }
                    $stmt_insert->close();
                } else {
                    $error = "Gagal menyiapkan query insert.";
                }
            }
        } else {
            $error = "Gagal menyiapkan query cek username.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin | Sestaria.co</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Style Body Disesuaikan dengan index.php dan login.php */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            /* Gradient yang sama */
            background: linear-gradient(135deg, #f9d423, #ff4e50); 
            min-height: 100vh;
        }
    </style>
</head>
<body class="flex items-center justify-center">

    <div class="bg-white bg-opacity-95 p-10 rounded-xl shadow-2xl w-full max-w-sm">
        <div class="text-center mb-8">
            <h2 class="text-4xl font-extrabold text-red-600 mb-2 drop-shadow-sm">Daftar</h2>
            <p class="text-gray-500">Buat akun admin Sestaria.co</p>
        </div>
        
        <?php if ($error) : ?>
            <p class='bg-red-100 text-red-700 p-3 rounded-lg text-center mb-4 border border-red-300 text-sm'>
                <?= htmlspecialchars($error); ?>
            </p>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="mb-5">
                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                <input type="text" name="username" id="username" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required autocomplete="username" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
            </div>
            <div class="mb-5">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                <input type="email" name="email" id="email" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required autocomplete="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
            </div>
            <div class="mb-5">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                <input type="password" name="password" id="password" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required>
            </div>
            <div class="mb-6">
                <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                <input type="password" name="confirm_password" id="confirm_password" 
                       class="w-full p-3 border border-gray-300 rounded-lg focus:ring-red-500 focus:border-red-500 transition duration-150" 
                       required>
            </div>
            <button type="submit" 
                    class="w-full bg-red-600 text-white font-bold p-3 rounded-lg hover:bg-red-700 transition shadow-lg">
                DAFTAR
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="login.php" class="text-red-600 hover:text-red-800 text-sm font-medium">Sudah punya akun? Login sekarang</a>
        </div>
    </div>

</body>
</html>