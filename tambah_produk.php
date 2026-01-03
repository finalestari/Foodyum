<?php
// PHP: Inisialisasi variabel dan proses form
session_start();

// Inisialisasi session untuk menyimpan produk (simulasi)
if (!isset($_SESSION['produk_simulasi'])) {
    $_SESSION['produk_simulasi'] = [];
}

// Asumsi ID penjual (dalam implementasi nyata gunakan session)
$id_penjual = 1; // ID toko yang dimiliki penjual

// Inisialisasi variabel
$form_data = [
    'nama_produk' => '',
    'harga' => '',
    'deskripsi' => '',
    'stok' => '',
    'kategori' => 'Makanan',
    'gambar_produk' => ''
];

$message = '';
$message_class = '';

// Proses form saat dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $form_data['nama_produk'] = htmlspecialchars(trim($_POST['nama_produk']));
    $form_data['harga'] = htmlspecialchars(trim($_POST['harga']));
    $form_data['deskripsi'] = htmlspecialchars(trim($_POST['deskripsi']));
    $form_data['stok'] = htmlspecialchars(trim($_POST['stok']));
    $form_data['kategori'] = $_POST['kategori'];
    
    // Validasi
    $errors = [];
    
    if (empty($form_data['nama_produk'])) {
        $errors[] = "Nama produk harus diisi";
    }
    
    if (empty($form_data['harga'])) {
        $errors[] = "Harga harus diisi";
    } elseif (!is_numeric(str_replace(['.', ','], '', $form_data['harga']))) {
        $errors[] = "Harga harus berupa angka";
    }
    
    if (empty($form_data['deskripsi'])) {
        $errors[] = "Deskripsi harus diisi";
    }
    
    if (empty($form_data['stok'])) {
        $errors[] = "Stok harus diisi";
    } elseif (!is_numeric($form_data['stok'])) {
        $errors[] = "Stok harus berupa angka";
    }
    
    // Proses upload gambar (simulasi)
    $uploaded_file = '';
    if (isset($_FILES['gambar_produk']) && $_FILES['gambar_produk']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (in_array($_FILES['gambar_produk']['type'], $allowed_types)) {
            if ($_FILES['gambar_produk']['size'] <= $max_size) {
                // Generate unique filename
                $ext = pathinfo($_FILES['gambar_produk']['name'], PATHINFO_EXTENSION);
                $uploaded_file = 'produk_' . time() . '_' . uniqid() . '.' . $ext;
                
                // Simpan file ke folder uploads (pastikan folder uploads ada)
                $upload_dir = 'uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                
                $target_file = $upload_dir . $uploaded_file;
                if (move_uploaded_file($_FILES['gambar_produk']['tmp_name'], $target_file)) {
                    $form_data['gambar_produk'] = $uploaded_file;
                } else {
                    $errors[] = "Gagal mengupload gambar";
                }
            } else {
                $errors[] = "Ukuran gambar terlalu besar (maksimal 2MB)";
            }
        } else {
            $errors[] = "Format gambar tidak didukung (hanya JPG, PNG, GIF, WebP)";
        }
    }
    
    // Jika tidak ada error, simpan ke session (simulasi database)
    if (empty($errors)) {
        // Format harga
        $harga = intval(str_replace(['.', ','], '', $form_data['harga']));
        $stok = intval($form_data['stok']);
        
        // Buat ID produk unik
        $id_produk = time() . '_' . uniqid();
        
        // Simpan produk ke session (simulasi database)
        $_SESSION['produk_simulasi'][$id_produk] = [
            'id_produk' => $id_produk,
            'id_toko' => $id_penjual,
            'nama_produk' => $form_data['nama_produk'],
            'deskripsi' => $form_data['deskripsi'],
            'harga' => $harga,
            'kategori' => $form_data['kategori'],
            'stok' => $stok,
            'gambar' => $form_data['gambar_produk'],
            'tanggal_ditambahkan' => date('Y-m-d H:i:s')
        ];
        
        $message = "Produk <strong>" . $form_data['nama_produk'] . "</strong> berhasil ditambahkan! (Disimpan dalam session)";
        $message_class = "success";
        
        // Reset form
        $form_data = [
            'nama_produk' => '',
            'harga' => '',
            'deskripsi' => '',
            'stok' => '',
            'kategori' => 'Makanan',
            'gambar_produk' => ''
        ];
    } else {
        $message = implode("<br>", $errors);
        $message_class = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambahkan Produk - Foodyum</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Semua style CSS tetap sama persis seperti sebelumnya */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f8f8f8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #333;
        }

        /* Header */
        .main-header {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.1);
            padding: 20px 0;
            backdrop-filter: blur(5px);
            margin-bottom: 40px;
        }

        .header-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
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
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .logo span {
            color: #333;
        }

        .back-btn {
            padding: 10px 25px;
            background-color: #f8f8f8;
            color: #e91e63;
            border: 2px solid #e91e63;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background-color: #e91e63;
            color: white;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 0 20px 40px;
        }

        .content-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-title {
            font-size: 36px;
            font-weight: 800;
            color: #e91e63;
            margin-bottom: 10px;
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            border-radius: 2px;
        }

        .page-subtitle {
            font-size: 18px;
            color: #666;
            margin-top: 15px;
        }

        /* Form Container */
        .form-container {
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
            max-width: 800px;
            margin: 0 auto;
        }

        /* Messages */
        .message {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-weight: 500;
            text-align: center;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* Form Layout */
        .form-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 768px) {
            .form-content {
                grid-template-columns: 1fr;
            }
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #e91e63;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group label i {
            font-size: 18px;
            width: 24px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #ffccd5;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #fff9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
            background-color: white;
        }

        textarea.form-control {
            min-height: 140px;
            resize: vertical;
        }

        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%23e91e63' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            padding-right: 40px;
        }

        /* Image Upload */
        .image-section {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .image-upload-label {
            display: block;
            text-align: center;
            color: #e91e63;
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .image-upload {
            width: 100%;
            height: 300px;
            border: 3px dashed #ffccd5;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            background-color: #fff9fa;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .image-upload:hover {
            border-color: #e91e63;
            background-color: #fff5f7;
        }

        .image-upload i {
            font-size: 60px;
            color: #ff4081;
            margin-bottom: 15px;
        }

        .image-upload span {
            color: #e91e63;
            font-weight: 600;
            font-size: 16px;
        }

        .image-upload small {
            color: #888;
            margin-top: 5px;
            font-size: 14px;
            text-align: center;
        }

        #gambar-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
            border-radius: 12px;
        }

        #file-input {
            display: none;
        }

        .upload-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Form Row */
        .form-row {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        /* Submit Button */
        .btn-submit {
            grid-column: 1 / -1;
            padding: 16px 30px;
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(233, 30, 99, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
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

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 25px;
                margin: 0 15px;
            }
            
            .page-title {
                font-size: 28px;
            }
            
            .logo {
                font-size: 28px;
            }
            
            .back-btn {
                padding: 8px 20px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 20px;
            }
            
            .form-control {
                padding: 12px 15px;
                font-size: 15px;
            }
            
            .image-upload {
                height: 250px;
            }
            
            .image-upload i {
                font-size: 50px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="header-container">
            <a href="javascript:history.back()" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            
            <a href="#" class="logo">Food<span>yum</span></a>
            
            <div style="width: 120px;"></div> <!-- Spacer untuk balance -->
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="content-container">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Tambah Produk Baru</h1>
                <p class="page-subtitle">Lengkapi informasi produk untuk ditambahkan ke toko Anda</p>
            </div>
            
            <!-- Messages -->
            <?php if (!empty($message)): ?>
            <div class="message <?php echo $message_class; ?>" id="formMessage">
                <i class="fas <?php echo ($message_class == 'success') ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <!-- Form Container -->
            <div class="form-container">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-content">
                        <!-- Left Column -->
                        <div class="form-column">
                            <!-- Nama Produk -->
                            <div class="form-group">
                                <label for="nama_produk">
                                    <i class="fas fa-tag"></i> Nama Produk
                                </label>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" 
                                       value="<?php echo htmlspecialchars($form_data['nama_produk']); ?>"
                                       placeholder="Masukkan nama produk" required>
                            </div>
                            
                            <!-- Harga -->
                            <div class="form-group">
                                <label for="harga">
                                    <i class="fas fa-money-bill-wave"></i> Harga
                                </label>
                                <input type="text" class="form-control" id="harga" name="harga" 
                                       value="<?php echo htmlspecialchars($form_data['harga']); ?>"
                                       placeholder="Contoh: 75.000" required>
                            </div>
                            
                            <!-- Deskripsi -->
                            <div class="form-group">
                                <label for="deskripsi">
                                    <i class="fas fa-align-left"></i> Deskripsi
                                </label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                          placeholder="Deskripsikan produk secara detail..." 
                                          required><?php echo htmlspecialchars($form_data['deskripsi']); ?></textarea>
                            </div>
                        </div>
                        
                        <!-- Right Column (Image) -->
                        <div class="image-section">
                            <label class="image-upload-label">
                                <i class="fas fa-image"></i> Gambar Produk
                            </label>
                            
                            <div class="image-upload" onclick="document.getElementById('file-input').click()">
                                <input type="file" id="file-input" name="gambar_produk" accept="image/*">
                                <img id="gambar-preview" src="" alt="Preview Gambar">
                                
                                <div class="upload-placeholder" id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span>Klik untuk Upload Gambar</span>
                                    <small>Format: JPG, PNG, GIF, WebP</small>
                                    <small>Ukuran maksimal: 2MB</small>
                                </div>
                            </div>
                            
                            <small style="color: #666; text-align: center; font-style: italic;">
                                Gambar yang menarik dapat meningkatkan penjualan
                            </small>
                        </div>
                        
                        <!-- Form Row (Stok dan Kategori) -->
                        <div class="form-row">
                            <!-- Stok -->
                            <div class="form-group">
                                <label for="stok">
                                    <i class="fas fa-boxes"></i> Stok
                                </label>
                                <input type="number" class="form-control" id="stok" name="stok" 
                                       value="<?php echo htmlspecialchars($form_data['stok']); ?>"
                                       placeholder="Jumlah stok" min="0" required>
                            </div>
                            
                            <!-- Kategori -->
                            <div class="form-group">
                                <label for="kategori">
                                    <i class="fas fa-list"></i> Kategori
                                </label>
                                <select class="form-control" id="kategori" name="kategori">
                                    <option value="Makanan" <?php echo ($form_data['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                    <option value="Minuman" <?php echo ($form_data['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                    <option value="Snack" <?php echo ($form_data['kategori'] == 'Snack') ? 'selected' : ''; ?>>Snack</option>
                                    <option value="Dessert" <?php echo ($form_data['kategori'] == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                                    <option value="Lainnya" <?php echo ($form_data['kategori'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-plus-circle"></i> Tambah Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© <?php echo date('Y'); ?> FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script>
        // Preview gambar sebelum upload
        document.getElementById('file-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('gambar-preview');
            const placeholder = document.getElementById('upload-placeholder');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
                placeholder.style.display = 'flex';
            }
        });
        
        // Format harga input
        document.getElementById('harga').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                e.target.value = value;
            }
        });
        
        // Auto-hide message
        const formMessage = document.getElementById('formMessage');
        if (formMessage) {
            setTimeout(() => {
                formMessage.style.opacity = '0';
                formMessage.style.transition = 'opacity 0.5s';
                setTimeout(() => {
                    formMessage.style.display = 'none';
                }, 500);
            }, 5000);
        }
        
        // Form validation before submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const nama = document.getElementById('nama_produk').value.trim();
            const harga = document.getElementById('harga').value.replace(/[^\d]/g, '');
            const deskripsi = document.getElementById('deskripsi').value.trim();
            const stok = document.getElementById('stok').value;
            
            // Validasi required fields
            if (!nama || !harga || !deskripsi || !stok) {
                e.preventDefault();
                
                // Tampilkan pesan error jika belum ada
                if (!document.getElementById('formMessage')) {
                    const newMessage = document.createElement('div');
                    newMessage.className = 'message error';
                    newMessage.id = 'formMessage';
                    newMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> Harap lengkapi semua data yang wajib diisi!';
                    document.querySelector('.form-container').insertBefore(newMessage, document.querySelector('.form-container form'));
                    
                    // Auto hide message
                    setTimeout(() => {
                        newMessage.style.opacity = '0';
                        newMessage.style.transition = 'opacity 0.5s';
                        setTimeout(() => {
                            newMessage.remove();
                        }, 500);
                    }, 5000);
                }
                
                return false;
            }
            
            // Validasi stok
            if (parseInt(stok) < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif!');
                return false;
            }
            
            // Validasi harga
            if (parseInt(harga) <= 0) {
                e.preventDefault();
                alert('Harga harus lebih dari 0!');
                return false;
            }
            
            // Efek loading
            const submitBtn = document.querySelector('.btn-submit');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            // Reset button setelah 5 detik jika tidak ada redirect
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });
        
        // Focus on first input
        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.getElementById('nama_produk');
            if (firstInput && !firstInput.value) {
                firstInput.focus();
            }
        });
    </script>
</body>
</html>