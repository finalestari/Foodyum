<?php
session_start();

// Inisialisasi variabel
$error_message = "";
$success_message = "";

// Proses login (tanpa validasi database)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email_username = trim($_POST['email_username']);
    $password = $_POST['password'];
    
    if (empty($email_username) || empty($password)) {
        $error_message = "Email/Username dan password harus diisi!";
    } else {
        // Langsung set session untuk demo
        $_SESSION['user_id'] = 1;
        $_SESSION['user_nama'] = "Demo User";
        $_SESSION['username'] = "demo";
        $_SESSION['user_email'] = $email_username;
        $_SESSION['user_role'] = 'demo';
        $_SESSION['user_telepon'] = "081234567890";
        $_SESSION['login_time'] = time();
        
        // Set cookie untuk remember me (opsional)
        if (isset($_POST['remember'])) {
            setcookie('user_email', $email_username, time() + (30 * 24 * 60 * 60), '/'); // 30 hari
        }
        
        // REDIRECT KE DASHBOARD.PHP
        header("Location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodYum - Masuk</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        body {
            background-color: #fff5f7;
            background-image: url('umkm.jpg');
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            background-size: cover;
            position: relative;
            min-height: 100vh;
            color: #333;
            display: flex;
            flex-direction: column;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.7);
            z-index: -1;
        }
        
        /* HEADER SEPERTI HALAMAN UTAMA */
        header {
            background-color: white;
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.1);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-container {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .logo {
            font-size: 36px;
            font-weight: 800;
            color: #e91e63;
            text-decoration: none;
            letter-spacing: 1px;
            text-align: center;
        }

        .logo span {
            color: #333;
        }

        .nav-links {
            display: none;
        }

        .auth-buttons {
            position: absolute;
            right: 0;
            display: flex;
            gap: 15px;
        }

        .btn-header {
            padding: 10px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
            cursor: pointer;
        }

        .btn-outline {
            background-color: transparent;
            color: #e91e63;
            border: 2px solid #e91e63;
        }

        .btn-outline:hover {
            background-color: #e91e63;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
        }

        .btn-primary-header {
            background-color: #e91e63;
            color: white;
            border: 2px solid #e91e63;
        }

        .btn-primary-header:hover {
            background-color: #d81b60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        }
        
        /* MAIN CONTENT */
        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            width: 100%;
        }
        
        .content-container { 
            width: 100%;
            max-width: 450px; /* Diperkecil untuk form login saja */
            padding: 20px; 
        }
        
        .tagline { 
            color: #e91e63; 
            font-size: 18px; 
            font-weight: 500; 
            margin-bottom: 5px; 
            text-align: center;
        }
        
        /* KOTAK FORM */
        .card { 
            background-color: white; 
            border-radius: 15px; 
            padding: 40px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15); 
            border-top: 5px solid #e91e63;
            width: 100%;
        }
        
        .card-title { 
            text-align: center; 
            color: #e91e63; 
            font-size: 26px;
            font-weight: 700; 
            margin-bottom: 30px; 
        }
        
        .demo-notice {
            background-color: #ffe6ee;
            border-left: 4px solid #e91e63;
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 14px;
            color: #666;
        }
        
        .demo-notice strong {
            color: #e91e63;
        }
        
        .form-group { 
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 10px;
            color: #e91e63; 
            font-weight: 600;
            font-size: 16px;
        }
        
        .form-control { 
            width: 100%; 
            padding: 14px 16px;
            border: 2px solid #ffccd5; 
            border-radius: 10px;
            font-size: 16px; 
            transition: all 0.3s; 
            padding-right: 45px;
        }
        
        .form-control:focus { 
            outline: none; 
            border-color: #e91e63; 
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1); 
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .remember-me input {
            margin-right: 10px;
            transform: scale(1.2);
        }
        
        .remember-me label {
            color: #666;
            font-weight: normal;
            cursor: pointer;
        }
        
        .btn { 
            width: 100%; 
            padding: 16px;
            background-color: #e91e63; 
            color: white; 
            border: none; 
            border-radius: 10px;
            font-size: 18px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s; 
            margin-top: 10px; 
        }
        
        .btn:hover { 
            background-color: #d81b60; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3); 
        }
        
        .icon { 
            color: #e91e63; 
            margin-right: 10px;
            font-size: 18px;
        }
        
        /* PERBAIKAN: STYLE UNTUK TOGGLE PASSWORD */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: #666;
            font-size: 18px;
            z-index: 10;
            background: transparent;
            border: none;
            outline: none;
            padding: 0;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .password-toggle:hover {
            color: #e91e63;
        }
        
        /* Footer */
        footer {
            background-color: #af3a67;
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            margin-top: auto;
        }

        .footer-content {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .footer-text {
            color: #ffccd5;
            max-width: 600px;
            margin: 0 auto 10px auto;
            line-height: 1.5;
            font-size: 15px;
        }

        .copyright {
            color: #ffccd5;
            margin-top: 5px;
            font-size: 14px;
        }
        
        /* Message styles */
        .message { 
            text-align: center; 
            margin-bottom: 20px; 
            padding: 12px; 
            border-radius: 8px; 
        }
        
        .error { 
            background-color: #ffebee; 
            color: #e91e63; 
            border: 1px solid #ffcdd2; 
        }
        
        .success { 
            background-color: #e8f5e9; 
            color: #4CAF50; 
            border: 1px solid #c8e6c9; 
        }
        
        .register-link { 
            text-align: center; 
            margin-top: 20px;
            color: #666; 
            font-size: 15px;
        }
        
        .register-link a { 
            color: #e91e63; 
            text-decoration: none; 
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .register-link a:hover { 
            text-decoration: underline; 
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 15px;
        }
        
        .forgot-password a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        .forgot-password a:hover {
            color: #e91e63;
            text-decoration: underline;
        }
        
        @media (max-width: 768px) { 
            .content-container {
                max-width: 95%;
                padding: 15px;
            }
            
            .card {
                padding: 30px 25px;
            }
            
            .auth-buttons {
                position: static;
                margin-top: 15px;
                justify-content: center;
                width: 100%;
            }
            
            .header-container {
                flex-direction: column;
                gap: 15px;
            }
        }
        
        @media (max-width: 480px) { 
            .card {
                padding: 25px 20px;
            }
            
            .logo { 
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="container header-container">
            <a href="halaman_utama.php" class="logo">Food<span>Yum</span></a>
        </div>
    </header>
    
    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="content-container">
            <!-- KOTAK FORM -->
            <div class="card">
                <h2 class="card-title">MASUK</h2>
                <h3 class="tagline">Rasakan Kenikmatan Dalam Setiap Gigitan</h3>
                
                <?php if (!empty($error_message)): ?>
                    <div class="message error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($success_message)): ?>
                    <div class="message success">
                        <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email_username"><i class="fas fa-user icon"></i> Email atau Username</label>
                        <input type="text" class="form-control" id="email_username" name="email_username" 
                               placeholder="Masukkan email atau username" required 
                               value="<?php echo isset($_COOKIE['user_email']) ? htmlspecialchars($_COOKIE['user_email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock icon"></i> Password</label>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Masukkan password" required>
                        <!-- Tombol toggle password -->
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" <?php echo isset($_COOKIE['user_email']) ? 'checked' : ''; ?>>
                        <label for="remember">Ingat saya</label>
                    </div>
                    
                    <button type="button" class="btn" onclick="window.location.href='dashboard.php'">
    <i class="fas fa-sign-in-alt"></i> Masuk
</button>
                    
                    <div class="register-link">
                        Belum Punya Akun? <a href="akun_penjual.php">Daftar di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="container footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© <?php echo date('Y'); ?> FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            
            if (togglePasswordBtn && passwordInput) {
                togglePasswordBtn.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    // Ubah ikon
                    const icon = this.querySelector('i');
                    if (type === 'password') {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    } else {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    }
                });
            }
            
            // Auto-focus ke input pertama
            const emailInput = document.getElementById('email_username');
            if (emailInput) {
                emailInput.focus();
            }
            
            // Form submission animation
            const submitBtn = document.querySelector('.btn');
            if (submitBtn) {
                submitBtn.addEventListener('click', function() {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                    this.disabled = true;
                    
                    // Reset button setelah 2 detik
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 2000);
                });
            }
        });
    </script>
</body>
</html>