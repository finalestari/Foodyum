<?php
session_start();

// Data profil penjual
$profil_penjual = [
    'nama_toko' => 'Warung Sederhana',
    'nama_pemilik' => 'Ahmad Fauzi',
    'email' => 'ahmad@warungsederhana.com',
    'telepon' => '081234567890',
    'alamat' => 'Jl. Merdeka No. 123, Jakarta Pusat',
    'deskripsi' => 'Warung makan sederhana dengan makanan rumahan yang lezat dan harga terjangkau.',
    'tanggal_bergabung' => '2023-01-15',
    'total_produk' => 8,
    'total_pesanan' => 320
];

// Simpan perubahan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $profil_penjual['nama_toko'] = $_POST['nama_toko'] ?? $profil_penjual['nama_toko'];
    $profil_penjual['nama_pemilik'] = $_POST['nama_pemilik'] ?? $profil_penjual['nama_pemilik'];
    $profil_penjual['email'] = $_POST['email'] ?? $profil_penjual['email'];
    $profil_penjual['telepon'] = $_POST['telepon'] ?? $profil_penjual['telepon'];
    $profil_penjual['alamat'] = $_POST['alamat'] ?? $profil_penjual['alamat'];
    $profil_penjual['deskripsi'] = $_POST['deskripsi'] ?? $profil_penjual['deskripsi'];
    
    $pesan_sukses = "Profil berhasil diperbarui!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodyum - Edit Profil</title>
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
            padding-bottom: 80px;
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

        .seller-nav {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 30px;
            padding: 0 20px;
        }

        .nav-btn {
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 50px;
            background-color: rgba(255, 255, 255, 0.9);
            color: #e91e63;
            border: 2px solid #e91e63;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 200px;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .nav-btn:hover {
            background-color: #fce4ec;
            transform: translateY(-2px);
        }

        .main-content {
            flex: 1;
            padding: 40px 0;
            position: relative;
            z-index: 1;
        }

        .edit-container {
            background-color: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
            max-width: 800px;
            margin: 30px auto;
        }

        @media (max-width: 768px) {
            .edit-container {
                padding: 25px;
                margin: 20px 15px;
            }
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

        .profile-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: white;
            font-weight: bold;
        }

        .edit-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 600;
            color: #555;
            font-size: 16px;
        }

        .form-group input,
        .form-group textarea {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            font-family: inherit;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .submit-btn, .cancel-btn {
            flex: 1;
            padding: 15px;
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
            gap: 10px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
        }

        .cancel-btn {
            background-color: #f8f8f8;
            color: #666;
            border: 1px solid #ddd;
        }

        .cancel-btn:hover {
            background-color: #eee;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .alert-success {
            background-color: #e8f5e9;
            border-left: 4px solid #4CAF50;
            color: #2e7d32;
        }

        .alert-icon {
            font-size: 20px;
        }

        footer {
            background-color: #af3a67;
            color: white;
            padding: 20px 0;
            text-align: center;
            width: 100%;
            position: fixed;
            bottom: 0;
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

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            
            .seller-nav {
                flex-direction: column;
                align-items: center;
                gap: 15px;
            }
            
            .nav-btn {
                width: 100%;
                max-width: 300px;
            }
            
            .section-title {
                font-size: 24px;
            }

            .logo {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-container">
                <div style="width: 44px;"></div>
                <a href="dashboard_penjual.php" class="logo">Food<span>yum</span></a>
                <div style="width: 44px;"></div>
            </div>
        </div>
    </header>

    <!-- Navigation untuk tombol kembali -->
    <div class="container">
        <div class="seller-nav">
            <a href="dashboard.php" class="nav-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Title -->
            <h2 class="section-title">Edit Profil Penjual</h2>

            <!-- Alert Sukses -->
            <?php if (isset($pesan_sukses)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle alert-icon"></i>
                    <div class="alert-message"><?php echo $pesan_sukses; ?></div>
                </div>
            <?php endif; ?>

            <!-- Form Edit -->
            <div class="edit-container">
                <div class="profile-header">
                    <div class="profile-avatar"><?php echo strtoupper(substr($profil_penjual['nama_pemilik'], 0, 2)); ?></div>
                    <h2 style="color: #e91e63; margin-bottom: 10px;"><?php echo htmlspecialchars($profil_penjual['nama_toko']); ?></h2>
                    <p style="color: #666;">Edit informasi profil toko Anda</p>
                </div>

                <form method="POST" class="edit-form">
                    <div class="form-group">
                        <label for="nama_toko">Nama Toko</label>
                        <input type="text" 
                               id="nama_toko" 
                               name="nama_toko" 
                               value="<?php echo htmlspecialchars($profil_penjual['nama_toko']); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="nama_pemilik">Nama Pemilik</label>
                        <input type="text" 
                               id="nama_pemilik" 
                               name="nama_pemilik" 
                               value="<?php echo htmlspecialchars($profil_penjual['nama_pemilik']); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="<?php echo htmlspecialchars($profil_penjual['email']); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="telepon">Telepon</label>
                        <input type="tel" 
                               id="telepon" 
                               name="telepon" 
                               value="<?php echo htmlspecialchars($profil_penjual['telepon']); ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat Toko</label>
                        <textarea id="alamat" 
                                  name="alamat"
                                  required><?php echo htmlspecialchars($profil_penjual['alamat']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Toko</label>
                        <textarea id="deskripsi" 
                                  name="deskripsi"
                                  required><?php echo htmlspecialchars($profil_penjual['deskripsi']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Bergabung</label>
                        <input type="text" 
                               value="<?php echo date('d F Y', strtotime($profil_penjual['tanggal_bergabung'])); ?>"
                               disabled
                               style="background-color: #f5f5f5;">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="dashboard.php" class="cancel-btn">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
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
</body>
</html>