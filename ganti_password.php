<?php
session_start();

// Cek apakah user sudah login sebagai penjual
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'seller') {
    header('Location: halaman_utama.php');
    exit();
}

// Data penjual dari session (contoh)
$seller_data = [
    'nama_toko' => 'Warung Sederhana',
    'nama_pemilik' => 'Ahmad Fauzi',
    'email' => 'ahmad@warungsederhana.com'
];

// Proses form ganti password
$message = '';
$message_type = ''; // success atau error

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validasi
    $errors = [];
    
    if (empty($current_password)) {
        $errors[] = 'Password saat ini harus diisi';
    }
    
    if (empty($new_password)) {
        $errors[] = 'Password baru harus diisi';
    } elseif (strlen($new_password) < 6) {
        $errors[] = 'Password baru minimal 6 karakter';
    }
    
    if (empty($confirm_password)) {
        $errors[] = 'Konfirmasi password harus diisi';
    } elseif ($new_password !== $confirm_password) {
        $errors[] = 'Konfirmasi password tidak cocok';
    }
    
    // Simulasi validasi password saat ini (dalam aplikasi nyata, ini akan dicek ke database)
    $correct_current_password = 'password123'; // Ini contoh saja, dalam aplikasi nyata ambil dari database
    
    if (!empty($current_password) && $current_password !== $correct_current_password) {
        $errors[] = 'Password saat ini salah';
    }
    
    if (empty($errors)) {
        // Simulasi update password (dalam aplikasi nyata, ini akan update ke database)
        $message = 'Password berhasil diubah!';
        $message_type = 'success';
        
        // Log perubahan password (simulasi)
        $log_message = "Password diubah pada: " . date('Y-m-d H:i:s');
    } else {
        $message = implode('<br>', $errors);
        $message_type = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodyum - Ganti Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8f8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }

        header {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.1);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(5px);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 36px;
            font-weight: 800;
            color: #e91e63;
            text-decoration: none;
            letter-spacing: 1px;
            text-align: center;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo span {
            color: #333;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 40px 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .password-container {
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
            width: 100%;
            max-width: 500px;
        }

        .section-title {
            font-size: 28px;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: #e91e63;
            border-radius: 2px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s;
        }

        .form-input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .password-input-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 18px;
        }

        .password-requirements {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }

        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .requirement i {
            margin-right: 8px;
            font-size: 12px;
        }

        .requirement.valid {
            color: #4CAF50;
        }

        .requirement.invalid {
            color: #666;
        }

        /* Message Styles */
        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 16px;
            text-align: center;
        }

        .message.success {
            background-color: #e8f5e9;
            color: #388e3c;
            border: 1px solid #c8e6c9;
        }

        .message.error {
            background-color: #ffebee;
            color: #d32f2f;
            border: 1px solid #ffcdd2;
        }

        /* Button Styles */
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
        }

        .btn-secondary {
            background-color: #f8f8f8;
            color: #666;
            border: 1px solid #ddd;
        }

        .btn-secondary:hover {
            background-color: #eee;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #e91e63;
            text-decoration: none;
            font-weight: 600;
            margin-top: 20px;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-link:hover {
            background-color: rgba(233, 30, 99, 0.1);
        }

        /* Footer */
        footer {
            background-color: #af3a67;
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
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

        /* Responsive */
        @media (max-width: 768px) {
            .password-container {
                padding: 30px 25px;
                margin: 20px;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .password-container {
                padding: 25px 20px;
            }
            
            .section-title {
                font-size: 22px;
            }
            
            .form-input {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-container">
                <a href="dashboard_penjual.php" class="logo">Food<span>yum</span></a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="password-container">
                <h2 class="section-title">Ganti Password</h2>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="" id="passwordForm">
                    <div class="form-group">
                        <label class="form-label">Password Saat Ini</label>
                        <div class="password-input-container">
                            <input type="password" name="current_password" class="form-input" 
                                   placeholder="Masukkan password saat ini" required>
                            <button type="button" class="toggle-password" data-target="current_password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <div class="password-input-container">
                            <input type="password" name="new_password" class="form-input" 
                                   placeholder="Masukkan password baru" required id="newPassword">
                            <button type="button" class="toggle-password" data-target="newPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-requirements" id="passwordRequirements">
                            <div class="requirement invalid" id="reqLength">
                                <i class="fas fa-circle"></i> Minimal 6 karakter
                            </div>
                            <div class="requirement invalid" id="reqNumber">
                                <i class="fas fa-circle"></i> Mengandung angka
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <div class="password-input-container">
                            <input type="password" name="confirm_password" class="form-input" 
                                   placeholder="Masukkan kembali password baru" required id="confirmPassword">
                            <button type="button" class="toggle-password" data-target="confirmPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div id="passwordMatch" style="margin-top: 8px; font-size: 14px;"></div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="dashboard_penjual.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="dashboard_penjual.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="container footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© <?php echo date('Y'); ?> FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle show/hide password
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const input = document.getElementById(targetId) || 
                                 document.querySelector(`[name="${targetId}"]`);
                    const icon = this.querySelector('i');
                    
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });
            
            // Validasi password requirements
            const newPasswordInput = document.getElementById('newPassword');
            const confirmPasswordInput = document.getElementById('confirmPassword');
            const reqLength = document.getElementById('reqLength');
            const reqNumber = document.getElementById('reqNumber');
            const passwordMatch = document.getElementById('passwordMatch');
            
            function validatePassword() {
                const password = newPasswordInput.value;
                
                // Validasi panjang
                if (password.length >= 6) {
                    reqLength.classList.remove('invalid');
                    reqLength.classList.add('valid');
                    reqLength.innerHTML = '<i class="fas fa-check-circle"></i> Minimal 6 karakter';
                } else {
                    reqLength.classList.remove('valid');
                    reqLength.classList.add('invalid');
                    reqLength.innerHTML = '<i class="fas fa-circle"></i> Minimal 6 karakter';
                }
                
                // Validasi angka
                if (/\d/.test(password)) {
                    reqNumber.classList.remove('invalid');
                    reqNumber.classList.add('valid');
                    reqNumber.innerHTML = '<i class="fas fa-check-circle"></i> Mengandung angka';
                } else {
                    reqNumber.classList.remove('valid');
                    reqNumber.classList.add('invalid');
                    reqNumber.innerHTML = '<i class="fas fa-circle"></i> Mengandung angka';
                }
                
                // Validasi konfirmasi password
                if (confirmPasswordInput.value) {
                    if (password === confirmPasswordInput.value) {
                        passwordMatch.innerHTML = '<span style="color: #4CAF50;"><i class="fas fa-check-circle"></i> Password cocok</span>';
                    } else {
                        passwordMatch.innerHTML = '<span style="color: #f44336;"><i class="fas fa-times-circle"></i> Password tidak cocok</span>';
                    }
                } else {
                    passwordMatch.innerHTML = '';
                }
            }
            
            newPasswordInput.addEventListener('input', validatePassword);
            confirmPasswordInput.addEventListener('input', validatePassword);
            
            // Validasi form sebelum submit
            document.getElementById('passwordForm').addEventListener('submit', function(event) {
                const currentPassword = document.querySelector('[name="current_password"]').value;
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                
                if (!currentPassword) {
                    alert('Password saat ini harus diisi');
                    event.preventDefault();
                    return;
                }
                
                if (newPassword.length < 6) {
                    alert('Password baru minimal 6 karakter');
                    event.preventDefault();
                    return;
                }
                
                if (!/\d/.test(newPassword)) {
                    alert('Password baru harus mengandung angka');
                    event.preventDefault();
                    return;
                }
                
                if (newPassword !== confirmPassword) {
                    alert('Konfirmasi password tidak cocok');
                    event.preventDefault();
                    return;
                }
                
                // Tampilkan konfirmasi
                if (!confirm('Apakah Anda yakin ingin mengubah password?')) {
                    event.preventDefault();
                }
            });
            
            // Auto-hide success message setelah 5 detik
            const successMessage = document.querySelector('.message.success');
            if (successMessage) {
                setTimeout(() => {
                    successMessage.style.transition = 'opacity 0.5s';
                    successMessage.style.opacity = '0';
                    setTimeout(() => {
                        successMessage.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>