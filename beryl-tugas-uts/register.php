<?php
session_start();
include "koneksi.php";

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $no_telp = trim($_POST['no_telp'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    
    // Validasi
    if (empty($username) || empty($email) || empty($password) || empty($nama_lengkap)) {
        $error = "Semua field harus diisi!";
    } elseif ($password !== $confirm_password) {
        $error = "Password dan konfirmasi password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        // Cek apakah username atau email sudah ada
        $check_sql = "SELECT id_customer FROM customer WHERE username = ? OR email = ?";
        $stmt = mysqli_prepare($koneksi, $check_sql);
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        mysqli_stmt_execute($stmt);
        $check_result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = "Username atau email sudah terdaftar!";
        } else {
            // Hash password SANGAT disarankan di sini: $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert_sql = "INSERT INTO customer (username, email, password, nama_customer, telepon, alamat, created_at) 
                           VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $stmt = mysqli_prepare($koneksi, $insert_sql);
            
            // Tipe 'ssssss' untuk 6 string
            mysqli_stmt_bind_param($stmt, "ssssss", $username, $email, $password, $nama_lengkap, $no_telp, $alamat);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = "Registrasi berhasil! Anda akan diarahkan ke halaman login.";
                // Auto redirect setelah 3 detik
                header("refresh:3;url=login.php");
                // Tidak perlu exit jika menggunakan refresh header, tapi disarankan untuk memanggil exit setelah header Location
            } else {
                $error = "Registrasi gagal: " . mysqli_error($koneksi);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Le Cafe de Paris</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        /* Skema Warna: Minimalis Modern (Hitam, Putih, Emas/Krem) */
        :root {
            --color-primary: #A08A63; /* Muted Gold/Krem Tua */
            --color-primary-dark: #8B775C; 
            --color-text-dark: #333333;
            --color-bg-light: #f8f8f8;
            --color-white: #ffffff;
            --color-border: #eee;
        }

        @import url("https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Montserrat:wght@100..900&display=swap");
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Montserrat", sans-serif;
            background-color: var(--color-bg-light); 
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .register-container {
            background: var(--color-white);
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08); 
            overflow: hidden;
            width: 100%;
            max-width: 500px; /* Sedikit lebih besar dari login */
            border: 1px solid var(--color-border);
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
        
        .register-header {
            background: var(--color-white);
            padding: 30px 40px 20px;
            text-align: center;
            border-bottom: 1px solid var(--color-border);
        }
        
        .register-header h1 {
            font-family: "Playfair Display", serif; 
            font-size: 2.2rem;
            margin-bottom: 5px;
            color: var(--color-text-dark); 
        }
        
        .register-header p {
            font-size: 0.9rem;
            color: #777;
        }
        
        .register-body {
            padding: 30px 40px; 
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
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
            color: var(--color-primary); /* Warna emas/krem */
            font-size: 1.1rem;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            color: var(--color-text-dark);
        }

        /* Styling untuk textarea, karena Anda mungkin ingin menambahkannya untuk Alamat */
        textarea.form-control {
            padding-left: 15px; /* Tanpa ikon */
            min-height: 80px;
            resize: vertical;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 1px var(--color-primary);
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
            background: #fef4f4; 
            color: #c0392b; 
            border: 1px solid #c0392b;
        }
        
        .alert-danger i {
            color: #c0392b;
        }

        .alert-success {
            background: #f4fff4; 
            color: #2e7d32;
            border: 1px solid #2e7d32;
        }
        
        .alert-success i {
            color: #2e7d32;
        }
        
        .btn-register {
            width: 100%;
            padding: 12px;
            background: var(--color-primary); 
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
        
        .btn-register:hover {
            background: var(--color-primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(160, 138, 99, 0.4);
        }
        
        .form-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--color-border); 
            font-size: 0.85rem;
            color: #777;
        }
        
        .form-footer a {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .form-footer a:hover {
            color: var(--color-primary-dark);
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
            color: var(--color-primary);
        }
        
        /* Penyesuaian Responsif */
        @media (max-width: 480px) {
            .register-body {
                padding: 30px 20px;
            }
        }
        
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Create Your Account</h1>
            <p>Bergabunglah dengan Le Cafe de Paris dan nikmati penawaran eksklusif.</p>
        </div>
        
        <div class="register-body">
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="ri-error-warning-fill"></i>
                <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="ri-checkbox-circle-fill"></i>
                <?= htmlspecialchars($success) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="ri-user-3-line"></i>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" 
                               placeholder="Masukkan nama lengkap Anda" required value="<?= htmlspecialchars($_POST['nama_lengkap'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="ri-user-line"></i>
                        <input type="text" id="username" name="username" class="form-control" 
                               placeholder="Pilih username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <i class="ri-mail-line"></i>
                        <input type="email" id="email" name="email" class="form-control" 
                               placeholder="Masukkan email aktif" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <div class="input-wrapper">
                         <i class="ri-map-2-line"></i>
                        <input type="text" id="alamat" name="alamat" class="form-control" 
                               placeholder="Alamat lengkap (optional)" value="<?= htmlspecialchars($_POST['alamat'] ?? '') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="no_telp">Nomor Telepon</label>
                    <div class="input-wrapper">
                        <i class="ri-phone-line"></i>
                        <input type="tel" id="no_telp" name="no_telp" class="form-control" 
                               placeholder="Nomor telepon (optional)" value="<?= htmlspecialchars($_POST['no_telp'] ?? '') ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="ri-lock-line"></i>
                        <input type="password" id="password" name="password" class="form-control" 
                               placeholder="Buat password (min. 6 karakter)" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <div class="input-wrapper">
                        <i class="ri-lock-line"></i>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                               placeholder="Ketik ulang password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="ri-user-add-line"></i> DAFTAR SEKARANG
                </button>
            </form>
            
            <div class="form-footer">
                <p>Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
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