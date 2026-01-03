<?php
// File: sukses.php
session_start();

// Jika data tidak dikirim dari akun_penjual.php, gunakan data dummy untuk demo
if (!isset($_SESSION['pendaftaran_penjual'])) {
    // Data dummy untuk demo jika tidak ada data dari form
    $_SESSION['pendaftaran_penjual'] = [
        'nama_toko' => 'Warung Sederhana',
        'nama_lengkap' => 'Ahmad Fauzi',
        'username' => 'ahmadfauzi',
        'email' => 'ahmad@warungsederhana.com',
        'telepon' => '081234567890',
        'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
        'role' => 'penjual',
        'waktu_pendaftaran' => date('Y-m-d H:i:s')
    ];
}

// Ambil data dari session
$data = $_SESSION['pendaftaran_penjual'];

// Set variabel untuk tampilan
$nama_toko = $data['nama_toko'];
$nama_lengkap = $data['nama_lengkap'];
$username = $data['username'];
$email = $data['email'];
$telepon = $data['telepon'];
$alamat = $data['alamat'];
$role = isset($data['role']) ? $data['role'] : 'penjual';
$waktu_pendaftaran = $data['waktu_pendaftaran'];

// Judul berdasarkan role
$title = ($role == 'penjual') ? 'Pendaftaran Penjual Berhasil' : 'Pendaftaran Berhasil';
$subtitle = ($role == 'penjual') ? 'Selamat bergabung sebagai penjual di FoodYum!' : 'Selamat bergabung di FoodYum!';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodYum - Pendaftaran Berhasil</title>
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
        
        /* KOTAK SUKSES */
        .card { 
            background-color: white; 
            border-radius: 15px; 
            padding: 40px 50px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15); 
            border-top: 5px solid #4CAF50;
            width: 100%;
            min-height: 550px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        
        .success-icon {
            font-size: 80px;
            color: #4CAF50;
            margin-bottom: 20px;
        }
        
        .card-title { 
            color: #4CAF50; 
            font-size: 32px;
            font-weight: 700; 
            margin-bottom: 10px; 
        }
        
        .subtitle {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
            max-width: 600px;
            line-height: 1.6;
        }
        
        /* BADGE ROLE */
        .role-badge { 
            display: inline-block; 
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%); 
            color: white; 
            padding: 8px 20px; 
            border-radius: 20px; 
            font-size: 16px; 
            font-weight: 600; 
            margin-bottom: 30px;
        }
        
        /* INFO BOX */
        .info-box {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 25px;
            margin: 20px 0;
            width: 100%;
            max-width: 700px;
            border-left: 4px solid #4CAF50;
            text-align: left;
        }
        
        .info-title {
            color: #e91e63;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-detail {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .info-detail:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .detail-label {
            font-weight: 600;
            color: #555;
            min-width: 150px;
            text-align: left;
        }
        
        .detail-value {
            color: #333;
            font-weight: 500;
            flex: 1;
            text-align: right;
            word-break: break-word;
        }
        
        /* TOMBOL */
        .button-container {
            display: flex;
            gap: 20px;
            margin-top: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn { 
            padding: 15px 30px;
            background-color: #e91e63; 
            color: white; 
            border: none; 
            border-radius: 8px;
            font-size: 16px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s; 
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn:hover { 
            background-color: #d81b60; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3); 
        }
        
        .btn-success {
            background-color: #4CAF50;
        }
        
        .btn-success:hover {
            background-color: #45a049;
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
        }
        
        .btn-outline {
            background-color: transparent;
            color: #e91e63;
            border: 2px solid #e91e63;
        }
        
        .btn-outline:hover {
            background-color: #e91e63;
            color: white;
        }
        
        /* PESAN */
        .message-box {
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
            max-width: 700px;
            width: 100%;
        }
        
        .message-title {
            color: #2e7d32;
            font-weight: 600;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .message-content {
            color: #555;
            line-height: 1.6;
        }
        
        /* Footer Styles */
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
        
        /* Responsive */
        @media (max-width: 768px) { 
            .content-container {
                max-width: 95%;
                padding: 15px;
            }
            
            .card {
                padding: 30px 25px;
                min-height: auto;
            }
            
            .button-container {
                flex-direction: column;
                gap: 15px;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .info-detail {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .detail-value {
                text-align: left;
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
                font-size: 26px;
            }
            
            .success-icon {
                font-size: 60px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER SEPERTI HALAMAN UTAMA -->
    <header>
        <div class="container header-container">
            <a href="halaman_utama.php" class="logo">Food<span>Yum</span></a>
        </div>
    </header>
    
    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="content-container">
            <!-- KOTAK SUKSES -->
            <div class="card">
                <!-- Icon Sukses -->
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                
                <!-- Judul -->
                <h1 class="card-title"><?php echo $title; ?></h1>
                <p class="subtitle"><?php echo $subtitle; ?></p>
                
                <!-- Badge Role -->
                <div class="role-badge">
                    <?php 
                    if ($role == 'penjual') {
                        echo '<i class="fas fa-store"></i> Akun Penjual';
                    } else {
                        echo '<i class="fas fa-user"></i> Akun Pembeli';
                    }
                    ?>
                </div>
                
                <!-- Pesan Sukses -->
                <div class="message-box">
                    <div class="message-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Pendaftaran
                    </div>
                    <div class="message-content">
                        <?php if ($role == 'penjual'): ?>
                            Akun penjual Anda telah berhasil dibuat. Sekarang Anda dapat mulai menjual produk makanan di platform FoodYum. 
                            Simpan informasi akun Anda dengan baik untuk login ke dashboard penjual.
                        <?php else: ?>
                            Akun pembeli Anda telah berhasil dibuat. Sekarang Anda dapat mulai memesan makanan dari berbagai restoran di FoodYum.
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Data Pendaftaran -->
                <div class="info-box">
                    <div class="info-title">
                        <i class="fas fa-user-check"></i>
                        Data Pendaftaran Anda
                    </div>
                    
                    <?php if ($role == 'penjual'): ?>
                        <!-- Data untuk Penjual -->
                        <div class="info-detail">
                            <span class="detail-label">Nama Toko:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($nama_toko); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Nama Lengkap:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($nama_lengkap); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Username:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($username); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($email); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">No. Telepon:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($telepon); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Alamat Toko:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($alamat); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Waktu Pendaftaran:</span>
                            <span class="detail-value"><?php echo date('d F Y H:i', strtotime($waktu_pendaftaran)); ?></span>
                        </div>
                        
                    <?php else: ?>
                        <!-- Data untuk Pembeli -->
                        <div class="info-detail">
                            <span class="detail-label">Nama Lengkap:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($nama_lengkap); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Username:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($username); ?></span>
                        </div>
                        
                        <div class="info-detail">
                            <span class="detail-label">Email:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($email); ?></span>
                        </div>
                        
                        <?php if (!empty($telepon)): ?>
                        <div class="info-detail">
                            <span class="detail-label">No. Telepon:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($telepon); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($alamat)): ?>
                        <div class="info-detail">
                            <span class="detail-label">Alamat:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($alamat); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="info-detail">
                            <span class="detail-label">Waktu Pendaftaran:</span>
                            <span class="detail-value"><?php echo date('d F Y', strtotime($waktu_pendaftaran)); ?></span>
                        </div>
                        
                    <?php endif; ?>
                </div>
                
               <a href="halaman_utama.php" class="btn btn-outline">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                </div>
                
                <!-- Pesan Penting -->
                <div style="margin-top: 30px; padding: 15px; background-color: #fff3cd; border-radius: 8px; border: 1px solid #ffeaa7; max-width: 700px; width: 100%;">
                    <p style="color: #856404; margin: 0; font-size: 14px;">
                        <i class="fas fa-exclamation-triangle" style="color: #856404;"></i>
                        <strong>Penting:</strong> Simpan informasi akun Anda dengan baik. Gunakan email <strong><?php echo htmlspecialchars($email); ?></strong> dan password Anda untuk login.
                    </p>
                </div>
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
            // Animasi untuk tombol
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
            
            // Auto scroll ke atas
            window.scrollTo(0, 0);
            
            // Tampilkan alert jika ada data dari form
            setTimeout(function() {
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.has('from_form')) {
                    alert('Data dari form telah berhasil disimpan dan ditampilkan!');
                }
            }, 1000);
        });
    </script>
</body>
</html>