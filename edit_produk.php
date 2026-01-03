<?php
session_start();

// Data produk dengan gambar (sama seperti di file utama)
$produk_list = [
    [
        'id_produk' => 1,
        'nama_produk' => 'Nasi Goreng Spesial',
        'kategori' => 'Makanan Berat',
        'stok' => 50,
        'harga' => 25000,
        'terjual' => 125,
        'deskripsi' => 'Nasi goreng dengan bumbu spesial dan tambahan ayam suwir, telur, dan sayuran segar.',
        'gambar' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 2,
        'nama_produk' => 'Mie Goreng Jawa',
        'kategori' => 'Makanan Berat',
        'stok' => 45,
        'harga' => 22000,
        'terjual' => 98,
        'deskripsi' => 'Mie goreng khas Jawa dengan bumbu rempah dan tambahan udang serta sayuran.',
        'gambar' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 3,
        'nama_produk' => 'Es Teh Manis',
        'kategori' => 'Minuman',
        'stok' => 100,
        'harga' => 5000,
        'terjual' => 210,
        'deskripsi' => 'Es teh manis segar dengan gula pasir pilihan.',
        'gambar' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ]
];

// Ambil ID produk dari URL
$id_produk = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Cari produk berdasarkan ID
$produk = null;
foreach ($produk_list as $item) {
    if ($item['id_produk'] == $id_produk) {
        $produk = $item;
        break;
    }
}

// Jika produk tidak ditemukan, redirect ke halaman utama
if (!$produk) {
    header('Location: dashboard_penjual.php');
    exit();
}

// Simpan perubahan jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_produk = $_POST['nama_produk'] ?? $produk['nama_produk'];
    $kategori = $_POST['kategori'] ?? $produk['kategori'];
    $stok = intval($_POST['stok'] ?? $produk['stok']);
    $harga = intval($_POST['harga'] ?? $produk['harga']);
    $deskripsi = $_POST['deskripsi'] ?? $produk['deskripsi'];
    
    // Simulasi penyimpanan ke database
    // Di sini Anda bisa menambahkan koneksi database dan query UPDATE
    
    $pesan_sukses = "Produk <strong>$nama_produk</strong> berhasil diperbarui!";
    
    // Update data produk
    $produk['nama_produk'] = $nama_produk;
    $produk['kategori'] = $kategori;
    $produk['stok'] = $stok;
    $produk['harga'] = $harga;
    $produk['deskripsi'] = $deskripsi;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodyum - Edit Produk</title>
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
            padding-bottom: 80px; /* Untuk memberi ruang footer */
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

        /* Header Actions Styles */
        .header-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        /* Navigation untuk tombol kembali */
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

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 40px 0;
            position: relative;
            z-index: 1;
        }

        /* Edit Container Styles */
        .edit-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background-color: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
            max-width: 1000px;
            margin: 30px auto;
        }

        @media (max-width: 768px) {
            .edit-container {
                grid-template-columns: 1fr;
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

        /* Preview Produk */
        .product-preview {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .product-image {
            width: 100%;
            max-width: 400px;
            height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .product-info-preview {
            width: 100%;
            background-color: #f9f9f9;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #eee;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .product-info-preview h3 {
            color: #e91e63;
            margin-bottom: 15px;
            font-size: 22px;
            text-align: center;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ddd;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
            font-weight: 500;
        }

        /* Form Edit */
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
        .form-group select,
        .form-group textarea {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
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

        .alert-message {
            flex: 1;
        }

        .form-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .product-id {
            background-color: #fce4ec;
            color: #e91e63;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
        }

        /* Footer Styles - Fixed di bawah */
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

        /* Responsive Styles */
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

        @media (max-width: 480px) {
            .product-image {
                height: 200px;
            }
            
            footer {
                padding: 15px 0;
            }
            
            .footer-text {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="container">
            <div class="header-container">
                <div class="header-actions">
                    <!-- Kosong, sesuai permintaan -->
                </div>
                
                <a href="dashboard_penjual.php" class="logo">Food<span>yum</span></a>
                
                <div class="header-actions">
                    <!-- Kosong, sesuai permintaan -->
                </div>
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
            <h2 class="section-title">Edit Produk</h2>

            <!-- Alert Sukses -->
            <?php if (isset($pesan_sukses)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle alert-icon"></i>
                    <div class="alert-message"><?php echo $pesan_sukses; ?></div>
                </div>
            <?php endif; ?>

            <!-- Form Edit -->
            <div class="edit-container">
                <!-- Preview Produk -->
                <div class="product-preview">
                    <img src="<?php echo htmlspecialchars($produk['gambar']); ?>" 
                         alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" 
                         class="product-image">
                    
                    <div class="product-info-preview">
                        <h3>Preview Produk</h3>
                        <div class="info-item">
                            <span class="info-label">Nama Produk:</span>
                            <span class="info-value" id="previewNama"><?php echo htmlspecialchars($produk['nama_produk']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Kategori:</span>
                            <span class="info-value" id="previewKategori"><?php echo htmlspecialchars($produk['kategori']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Harga:</span>
                            <span class="info-value" id="previewHarga">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Stok Tersedia:</span>
                            <span class="info-value" id="previewStok"><?php echo $produk['stok']; ?> porsi</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Terjual:</span>
                            <span class="info-value"><?php echo $produk['terjual']; ?> porsi</span>
                        </div>
                    </div>
                </div>

                <!-- Form Edit -->
                <form method="POST" class="edit-form" id="editForm">
                    <div class="form-header">
                        <h3 style="color: #e91e63;">Edit Informasi Produk</h3>
                        <span class="product-id">ID: <?php echo $produk['id_produk']; ?></span>
                    </div>

                    <div class="form-group">
                        <label for="nama_produk">Nama Produk</label>
                        <input type="text" 
                               id="nama_produk" 
                               name="nama_produk" 
                               value="<?php echo htmlspecialchars($produk['nama_produk']); ?>"
                               required
                               oninput="updatePreview('nama', this.value)">
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" onchange="updatePreview('kategori', this.value)">
                            <option value="Makanan Berat" <?php echo $produk['kategori'] == 'Makanan Berat' ? 'selected' : ''; ?>>Makanan Berat</option>
                            <option value="Minuman" <?php echo $produk['kategori'] == 'Minuman' ? 'selected' : ''; ?>>Minuman</option>
                            <option value="Snack" <?php echo $produk['kategori'] == 'Snack' ? 'selected' : ''; ?>>Snack</option>
                            <option value="Makanan Ringan" <?php echo $produk['kategori'] == 'Makanan Ringan' ? 'selected' : ''; ?>>Makanan Ringan</option>
                            <option value="Dessert" <?php echo $produk['kategori'] == 'Dessert' ? 'selected' : ''; ?>>Dessert</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="harga">Harga (Rp)</label>
                            <input type="number" 
                                   id="harga" 
                                   name="harga" 
                                   value="<?php echo $produk['harga']; ?>"
                                   min="1000"
                                   step="500"
                                   required
                                   oninput="updatePreview('harga', this.value)">
                        </div>

                        <div class="form-group">
                            <label for="stok">Stok Tersedia</label>
                            <input type="number" 
                                   id="stok" 
                                   name="stok" 
                                   value="<?php echo $produk['stok']; ?>"
                                   min="0"
                                   required
                                   oninput="updatePreview('stok', this.value)">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Produk</label>
                        <textarea id="deskripsi" 
                                  name="deskripsi"
                                  placeholder="Deskripsikan produk Anda..."><?php echo htmlspecialchars($produk['deskripsi'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                        <a href="dashboard_penjual.php" class="cancel-btn">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer Section - Tetap di bawah -->
    <footer>
        <div class="container footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© <?php echo date('Y'); ?> FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        // Fungsi untuk update preview secara real-time
        function updatePreview(type, value) {
            switch(type) {
                case 'nama':
                    document.getElementById('previewNama').textContent = value;
                    break;
                case 'kategori':
                    document.getElementById('previewKategori').textContent = value;
                    break;
                case 'harga':
                    if (value) {
                        document.getElementById('previewHarga').textContent = 'Rp ' + parseInt(value).toLocaleString('id-ID');
                    }
                    break;
                case 'stok':
                    if (value || value === 0) {
                        document.getElementById('previewStok').textContent = value + ' porsi';
                    }
                    break;
            }
        }

        // Format harga saat input
        document.getElementById('harga').addEventListener('input', function(e) {
            let value = parseInt(e.target.value);
            if (isNaN(value) || value < 1000) {
                value = 1000;
            }
            e.target.value = value;
        });

        // Format stok saat input
        document.getElementById('stok').addEventListener('input', function(e) {
            let value = parseInt(e.target.value);
            if (isNaN(value) || value < 0) {
                value = 0;
            }
            e.target.value = value;
        });

        // Validasi form sebelum submit
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const harga = document.getElementById('harga').value;
            const stok = document.getElementById('stok').value;
            
            if (parseInt(harga) < 1000) {
                e.preventDefault();
                alert('Harga minimal Rp 1.000');
                return false;
            }
            
            if (parseInt(stok) < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif');
                return false;
            }
            
            const nama = document.getElementById('nama_produk').value;
            if (!nama.trim()) {
                e.preventDefault();
                alert('Nama produk tidak boleh kosong');
                return false;
            }
            
            return true;
        });

        // Initialize preview dengan data awal
        document.addEventListener('DOMContentLoaded', function() {
            // Format harga untuk preview
            const harga = <?php echo $produk['harga']; ?>;
            document.getElementById('previewHarga').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        });
    </script>
</body>
</html>