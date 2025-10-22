<?php
session_start();
// Pastikan file koneksi.php sudah di-include
include "koneksi.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (empty($username) || empty($password)) {
        $error = "Username dan password harus diisi!";
    } else {
        // Logika Login Member/Customer
        // Menggunakan prepared statement untuk mencegah SQL Injection
        $sql = "SELECT * FROM customer WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        
        // Periksa apakah prepared statement berhasil
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                // Verifikasi password (SANGAT disarankan untuk menggunakan password_verify jika password di-hash)
                // Asumsi: Saat ini password disimpan sebagai plain text sesuai kode asli
                if ($password === $row['password']) { 
                    $_SESSION['customer_id'] = $row['id_customer'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['role'] = 'customer';
                    
                    // Redirect ke halaman utama
                    header('Location: index.php');
                    exit;
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Akun tidak ditemukan!";
            }
            mysqli_stmt_close($stmt);
        } else {
            // Handle error jika prepared statement gagal
            $error = "Terjadi kesalahan saat menyiapkan query.";
        }
    }
}
// Tidak perlu mysqli_close($koneksi) di sini jika koneksi digunakan di bagian lain.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - Le Cafe de Paris</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Skema Warna:
         * Background: #F5F5F5 (Light Gray/Cream)
         * Utama/Aksen: #A08A63 (Muted Gold/Krem Tua) - Mengganti warna hijau
         * Teks: #333333 (Dark Gray/Hitam Soft)
         * Kontainer: #FFFFFF (White)
         */
        @import url("https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Montserrat:wght@100..900&display=swap");
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Montserrat", sans-serif;
            /* Background Cream lembut */
            background-color: #f8f8f8; 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            border-radius: 12px;
            /* Bayangan lebih halus, sedikit terangkat */
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); 
            overflow: hidden;
            width: 100%;
            max-width: 450px; /* Lebih lebar untuk kesan mewah */
            border: 1px solid #eee;
            animation: fadeIn 0.7s ease-out;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            /* Header minimalis, warna teks hitam/krem */
            background: #ffffff;
            padding: 30px 25px 20px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }
        
        .login-header h1 {
            font-family: "Playfair Display", serif; /* Font elegan untuk judul */
            font-size: 2.2rem;
            margin-bottom: 5px;
            color: #333333; /* Hitam soft */
        }
        
        .login-header p {
            font-size: 0.9rem;
            color: #777;
        }
        
        .login-body {
            padding: 30px 40px; 
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #A08A63; /* Warna emas/krem */
            font-size: 1.1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: #333;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #A08A63;
            box-shadow: 0 0 0 1px #A08A63;
        }

        /* Tampilan Alert */
        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .alert-danger {
            background: #fef4f4; /* Merah sangat muda */
            color: #c0392b; /* Merah gelap */
            border: 1px solid #c0392b;
        }
        
        .alert-danger i {
            color: #c0392b;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #A08A63; /* Warna Emas/Krem */
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            background: #8B775C; /* Emas sedikit lebih gelap */
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(160, 138, 99, 0.4);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #eee; 
            font-size: 0.85rem;
            color: #777;
        }
        
        .form-footer a {
            color: #A08A63;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .form-footer a:hover {
            color: #8B775C;
            text-decoration: underline;
        }
        
        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #999;
            text-decoration: none;
            margin-top: 25px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }
        
        .back-home:hover {
            color: #A08A63;
        }
        
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Le Cafe de Paris</h1>
            <p>Silakan masuk untuk menikmati pengalaman premium kami.</p>
        </div>
        
        <div class="login-body">
            
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="ri-error-warning-fill"></i>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="ri-user-line"></i>
                        <input type="text" id="username" name="username" class="form-control" 
                               placeholder="Masukkan Username Anda" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="ri-lock-line"></i>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Masukkan Password Anda" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="ri-login-box-line"></i> LOGIN MEMBER
                </button>
            </form>
            
            <div class="form-footer">
                <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
            </div>
            
            <div style="text-align: center;">
                <a href="index.php" class="back-home">
                    <i class="ri-arrow-left-line"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html>