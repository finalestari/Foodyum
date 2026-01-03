<?php
// File: akun_penjual.php
session_start();

// Fungsi untuk format pesan
function formatPesan($pesan, $tipe = 'error') {
    $warna = $tipe == 'success' ? '#4CAF50' : '#e91e63';
    return "<p style='color: $warna; text-align: center; margin-bottom: 15px; font-weight: 500;'>$pesan</p>";
}

// Inisialisasi variabel
$nama_lengkap = $username = $telepon = $email = $nama_toko = $alamat = $password = "";
$message = "";

// Proses form jika metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama_lengkap = htmlspecialchars(trim($_POST['nama_lengkap']));
    $username = htmlspecialchars(trim($_POST['username']));
    $telepon = trim($_POST['telepon']);
    $email = htmlspecialchars(trim($_POST['email']));
    $nama_toko = htmlspecialchars(trim($_POST['nama_toko']));
    $alamat = htmlspecialchars(trim($_POST['alamat']));
    $password = $_POST['password'];
    
    // Validasi sederhana
    $errors = [];
    
    if (empty($nama_lengkap)) $errors[] = "Nama lengkap harus diisi";
    if (empty($username)) $errors[] = "Username harus diisi";
    if (empty($telepon)) $errors[] = "Nomor telepon harus diisi";
    if (empty($email)) $errors[] = "Email harus diisi";
    if (empty($nama_toko)) $errors[] = "Nama toko harus diisi";
    if (empty($alamat)) $errors[] = "Alamat harus diisi";
    if (empty($password)) $errors[] = "Password harus diisi";
    
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid";
    }
    
    if (!empty($username) && !preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = "Username hanya boleh berisi huruf, angka, dan underscore";
    }
    
    if (!empty($password) && strlen($password) < 6) {
        $errors[] = "Password minimal 6 karakter";
    }
    
    if (!empty($username) && strlen($username) < 3) {
        $errors[] = "Username minimal 3 karakter";
    }
    
    if (!empty($alamat) && strlen($alamat) < 10) {
        $errors[] = "Alamat terlalu pendek! Minimal 10 karakter";
    }
    
    // Validasi nomor telepon
    if (!empty($telepon)) {
        $telepon_clean = preg_replace('/[^0-9]/', '', $telepon);
        if (strlen($telepon_clean) < 10) {
            $errors[] = "Nomor telepon minimal 10 digit";
        }
    }
    
    // Jika ada error
    if (!empty($errors)) {
        $message = formatPesan(implode("<br>", $errors));
    } else {
        // Simpan data di session untuk ditampilkan di sukses.php
        $_SESSION['pendaftaran_penjual'] = [
            'nama_lengkap' => $nama_lengkap,
            'username' => $username,
            'telepon' => $telepon,
            'email' => $email,
            'nama_toko' => $nama_toko,
            'alamat' => $alamat,
            'waktu_pendaftaran' => date('Y-m-d H:i:s')
        ];
        
        // Simpan juga di cookie untuk remember (opsional)
        if (isset($_POST['remember'])) {
            setcookie('last_email', $email, time() + (30 * 24 * 60 * 60), '/');
        }
        
        // Redirect ke halaman sukses
        header("Location: sukses.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodYum - Daftar Sebagai Penjual</title>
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
            padding-bottom: 80px; /* Tambahkan padding untuk footer */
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
            max-width: 850px;
            padding: 20px; 
        }
        
        .tagline { 
            color: #e91e63; 
            font-size: 15px; 
            font-weight: 500; 
            margin-bottom: 5px; 
            text-align: center;
        }
        
        /* KOTAK FORM */
        .card { 
            background-color: white; 
            border-radius: 15px; 
            padding: 40px 50px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15); 
            border-top: 5px solid #e91e63;
            width: 100%;
            min-height: 600px;
            display: flex;
            flex-direction: column;
        }
        
        .card-title { 
            text-align: center; 
            color: #e91e63; 
            font-size: 26px;
            font-weight: 700; 
            margin-bottom: 30px; 
        }
        
        .form-container {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        
        .form-main {
            flex: 1;
        }
        
        .form-group { 
            margin-bottom: 20px;
        }
        
        .form-group label { 
            display: block; 
            margin-bottom: 8px;
            color: #e91e63; 
            font-weight: 600;
            font-size: 15px;
        }
        
        .form-control { 
            width: 100%; 
            padding: 13px 15px;
            border: 2px solid #ffccd5; 
            border-radius: 8px;
            font-size: 15px; 
            transition: all 0.3s; 
        }
        
        .form-control-textarea { 
            width: 100%; 
            padding: 13px 15px;
            border: 2px solid #ffccd5; 
            border-radius: 8px;
            font-size: 15px; 
            transition: all 0.3s;
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }
        
        .form-control:focus,
        .form-control-textarea:focus { 
            outline: none; 
            border-color: #e91e63; 
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1); 
        }
        
        .form-note { 
            color: #666; 
            font-size: 12px; 
            margin-top: 5px; 
        }
        
        .required { 
            color: #e91e63; 
        }
        
        .btn { 
            width: 100%; 
            padding: 15px;
            background-color: #e91e63; 
            color: white; 
            border: none; 
            border-radius: 8px;
            font-size: 17px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s; 
            margin-top: 5px; 
        }
        
        .btn:hover { 
            background-color: #d81b60; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3); 
        }
        
        /* SECTION UNTUK PELANGGAN DAN PENGUNJUNG DALAM SATU BARIS */
        .options-row {
            display: flex;
            gap: 20px;
            margin: 25px 0;
            padding: 20px 0;
            border-top: 2px dashed #ffccd5;
            border-bottom: 2px dashed #ffccd5;
        }
        
        .option-column {
            flex: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .option-title {
            color: #e91e63;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        /* TOMBOL TRANSPARAN */
        .btn-pelanggan {
            width: 100%;
            max-width: 220px;
            padding: 12px;
            background-color: transparent;
            color: #e91e63;
            border: 2px solid #e91e63;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        
        .btn-pelanggan:hover {
            background-color: #e91e63;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        }
        
        .visitor-btn { 
            width: 100%;
            max-width: 220px;
            padding: 12px;
            background-color: transparent;
            color: #e91e63;
            border: 2px solid #e91e63;
            border-radius: 8px;
            font-size: 15px; 
            font-weight: 600; 
            text-decoration: none; 
            transition: all 0.3s; 
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        
        .visitor-btn:hover { 
            background-color: #e91e63;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        }
        
        .icon { 
            color: #e91e63; 
            margin-right: 8px;
            font-size: 16px;
        }
        
        /* IKON */
        .pelanggan-icon {
            color: #e91e63;
            font-size: 16px;
            transition: color 0.3s;
        }
        
        .btn-pelanggan:hover .pelanggan-icon {
            color: white;
        }
        
        .visitor-icon {
            color: #e91e63;
            font-size: 16px;
            transition: color 0.3s;
        }
        
        .visitor-btn:hover .visitor-icon {
            color: white;
        }
        
        /* Password strength */
        .password-strength { 
            margin-top: 6px;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .password-strength.weak { color: #e91e63; }
        .password-strength.medium { color: #ff9800; }
        .password-strength.strong { color: #4CAF50; }

        /* FOOTER YANG TETAP DI BAWAH - TIDAK IKUT SCROLL */
        footer {
            background-color: #af3a67;
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            position: fixed; /* Ubah menjadi fixed */
            bottom: 0; /* Tempel di bawah */
            left: 0;
            z-index: 100;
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
        
        /* Style untuk link login */
        .login-link { 
            text-align: center; 
            margin-top: 15px;
            color: #666; 
            font-size: 14px;
        }
        
        .login-link a { 
            color: #e91e63; 
            text-decoration: none; 
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .login-link a:hover { 
            text-decoration: underline; 
        }
        
        /* Field layout */
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        /* Remember me checkbox */
        .remember-me {
            display: flex;
            align-items: center;
            margin: 15px 0;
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
        
        @media (max-width: 768px) { 
            .content-container {
                max-width: 95%;
                padding: 15px;
            }
            
            .card {
                padding: 30px 25px;
                min-height: auto;
            }
            
            .options-row {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn-pelanggan,
            .visitor-btn {
                max-width: 100%;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            /* Adjust untuk mobile */
            footer {
                padding: 15px 0;
                position: fixed;
            }
            
            .footer-text {
                font-size: 14px;
            }
        }
        
        @media (max-width: 480px) { 
            .card {
                padding: 25px 20px;
            }
            
            .logo { 
                font-size: 32px;
            }
            
            .card-title {
                font-size: 22px;
            }
            
            body {
                padding-bottom: 70px; /* Kurangi padding untuk mobile */
            }
            
            footer {
                padding: 12px 0;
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
                <h2 class="card-title">PEMILIK TOKO</h2>
                <h3 class="tagline">Jual Makanan Anda dengan Mudah</h3>
                
                <?php if (!empty($message)): ?>
                    <?php echo $message; ?>
                <?php endif; ?>
                
                <div class="form-container">
                    <div class="form-main">
                        <form method="POST" action="" id="registerForm">
                            <div class="form-group">
                                <label for="nama_toko">
                                    <i class="fas fa-store icon"></i> Nama Toko <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="nama_toko" name="nama_toko" 
                                       value="<?php echo htmlspecialchars($nama_toko); ?>" 
                                       placeholder="Nama toko Anda" required>
                                <div class="form-note">Nama toko yang akan ditampilkan di platform</div>
                            </div>

                            <div class="form-group">
                                <label for="nama_lengkap">
                                    <i class="fas fa-user-tie icon"></i> Nama Lengkap <span class="required">*</span>
                                </label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                       value="<?php echo htmlspecialchars($nama_lengkap); ?>" 
                                       placeholder="Nama lengkap Anda" required>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="username">
                                        <i class="fas fa-user icon"></i> Username <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?php echo htmlspecialchars($username); ?>" 
                                           placeholder="username_anda" required minlength="3">
                                    <div class="form-note">Hanya huruf, angka, dan underscore</div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="telepon">
                                        <i class="fas fa-phone icon"></i> No. HP <span class="required">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="telepon" name="telepon" 
                                           value="<?php echo htmlspecialchars($telepon); ?>" 
                                           placeholder="08*********" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope icon"></i> Email <span class="required">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($email); ?>" 
                                       placeholder="email@anda.com" required>
                                <div class="form-note">Email akan digunakan untuk login</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="alamat">
                                    <i class="fas fa-map-marker-alt icon"></i> Alamat Toko <span class="required">*</span>
                                </label>
                                <textarea class="form-control-textarea" id="alamat" name="alamat" 
                                          placeholder="Alamat lengkap toko Anda" required minlength="10"><?php echo htmlspecialchars($alamat); ?></textarea>
                                <div class="form-note">Alamat lengkap untuk pengiriman dan lokasi toko</div>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">
                                    <i class="fas fa-lock icon"></i> Password <span class="required">*</span>
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Minimal 6 karakter" required minlength="6">
                                <div id="passwordStrength" class="password-strength"></div>
                            </div>
                            
                            <div class="remember-me">
                                <input type="checkbox" id="remember" name="remember">
                                <label for="remember">Ingat data saya</label>
                            </div>
                            
                            <button type="submit" class="btn" id="submitBtn">
                                <i class="fas fa-store"></i> Daftar Toko
                            </button>
                        </form>
                    </div>
                    
                    <div class="login-link">
                        Sudah punya akun? <a href="masuk.php">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FOOTER YANG TETAP DI BAWAH -->
    <footer>
        <div class="container footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© <?php echo date('Y'); ?> FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control, .form-control-textarea');
            const submitBtn = document.querySelector('.btn');
            const passwordInput = document.getElementById('password');
            const passwordStrength = document.getElementById('passwordStrength');
            const form = document.getElementById('registerForm');
            const usernameInput = document.getElementById('username');
            const teleponInput = document.getElementById('telepon');
            const pelangganBtn = document.getElementById('pelangganBtn');
            const alamatInput = document.getElementById('alamat');
            
            // Format nomor telepon
            if (teleponInput) {
                teleponInput.addEventListener('input', function() {
                    let value = this.value.replace(/\D/g, '');
                    this.value = value;
                });
            }
            
            // Validasi username real-time
            if (usernameInput) {
                usernameInput.addEventListener('input', function() {
                    const username = this.value;
                    const usernamePattern = /^[a-zA-Z0-9_]+$/;
                    
                    if (username.length > 0 && !usernamePattern.test(username)) {
                        this.style.borderColor = '#e91e63';
                        this.style.boxShadow = '0 0 0 3px rgba(233, 30, 99, 0.1)';
                    } else {
                        this.style.borderColor = username.length >= 3 ? '#4CAF50' : '#ffccd5';
                    }
                });
            }
            
            // Validasi alamat real-time
            if (alamatInput) {
                alamatInput.addEventListener('input', function() {
                    const alamat = this.value;
                    
                    if (alamat.length > 0 && alamat.length < 10) {
                        this.style.borderColor = '#e91e63';
                        this.style.boxShadow = '0 0 0 3px rgba(233, 30, 99, 0.1)';
                    } else {
                        this.style.borderColor = alamat.length >= 10 ? '#4CAF50' : '#ffccd5';
                    }
                });
            }
            
            // Animasi input focus
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
            
            // Password strength indicator
            if (passwordInput && passwordStrength) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    let strength = 0;
                    let message = '';
                    let className = '';
                    
                    if (password.length >= 6) strength++;
                    if (password.length >= 8) strength++;
                    if (/[A-Z]/.test(password)) strength++;
                    if (/[0-9]/.test(password)) strength++;
                    if (/[^A-Za-z0-9]/.test(password)) strength++;
                    
                    if (password.length === 0) {
                        message = '';
                        className = '';
                    } else if (password.length < 6) {
                        message = 'Password terlalu pendek';
                        className = 'weak';
                    } else {
                        switch(strength) {
                            case 1:
                            case 2:
                                message = 'Password lemah';
                                className = 'weak';
                                break;
                            case 3:
                            case 4:
                                message = 'Password cukup';
                                className = 'medium';
                                break;
                            case 5:
                                message = 'Password kuat';
                                className = 'strong';
                                break;
                        }
                    }
                    
                    passwordStrength.textContent = message;
                    passwordStrength.className = 'password-strength ' + className;
                });
            }
            
            // Form submission animation
            if (submitBtn && form) {
                form.addEventListener('submit', function(e) {
                    if (submitBtn.innerHTML.includes('Mendaftarkan')) {
                        e.preventDefault();
                        return;
                    }
                    
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendaftarkan...';
                    submitBtn.disabled = true;
                    
                    // Validasi tambahan
                    let valid = true;
                    
                    // Validasi username
                    if (usernameInput) {
                        const usernamePattern = /^[a-zA-Z0-9_]+$/;
                        if (!usernamePattern.test(usernameInput.value)) {
                            alert('Username hanya boleh berisi huruf, angka, dan underscore!');
                            valid = false;
                        } else if (usernameInput.value.length < 3) {
                            alert('Username minimal 3 karakter!');
                            valid = false;
                        }
                    }
                    
                    // Validasi nomor telepon
                    if (teleponInput) {
                        const teleponValue = teleponInput.value.replace(/\D/g, '');
                        if (teleponValue.length < 10) {
                            alert('Nomor telepon minimal 10 digit!');
                            valid = false;
                        }
                    }
                    
                    // Validasi alamat
                    if (alamatInput && alamatInput.value.length < 10) {
                        alert('Alamat terlalu pendek! Minimal 10 karakter.');
                        valid = false;
                    }
                    
                    if (!valid) {
                        e.preventDefault();
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        return;
                    }
                    
                    // Jika form valid, lanjutkan
                    if (form.checkValidity()) {
                        return true;
                    } else {
                        setTimeout(() => {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }, 2000);
                    }
                });
            }
            
            // Animasi untuk button pelanggan
            if (pelangganBtn) {
                pelangganBtn.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 5px 15px rgba(233, 30, 99, 0.2)';
                });
                
                pelangganBtn.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            }
            
            // Auto-focus ke input pertama
            if (inputs.length > 0) {
                inputs[0].focus();
            }
            
            // Pastikan konten tidak tertutup footer
            function adjustContentForFooter() {
                const footerHeight = document.querySelector('footer').offsetHeight;
                document.body.style.paddingBottom = footerHeight + 'px';
            }
            
            // Panggil fungsi saat halaman dimuat dan di-resize
            adjustContentForFooter();
            window.addEventListener('resize', adjustContentForFooter);
        });
    </script>
</body>
</html>