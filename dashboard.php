<?php
session_start();

// Data statistik 
$stats = [
    'pendapatan' => 12500000,
    'pesanan_aktif' => 8,
    'total_pengikut' => 142,
    'rating' => 4.7
];

// Data produk dengan gambar
$produk_list = [
    [
        'id_produk' => 1,
        'nama_produk' => 'Nasi Goreng Spesial',
        'kategori' => 'Makanan Berat',
        'stok' => 50,
        'harga' => 25000,
        'terjual' => 125,
        'gambar' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 2,
        'nama_produk' => 'Mie Goreng Jawa',
        'kategori' => 'Makanan Berat',
        'stok' => 45,
        'harga' => 22000,
        'terjual' => 98,
        'gambar' => 'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 3,
        'nama_produk' => 'Es Teh Manis',
        'kategori' => 'Minuman',
        'stok' => 100,
        'harga' => 5000,
        'terjual' => 210,
        'gambar' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 4,
        'nama_produk' => 'Ayam Goreng Krispi',
        'kategori' => 'Makanan Berat',
        'stok' => 30,
        'harga' => 18000,
        'terjual' => 75,
        'gambar' => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 5,
        'nama_produk' => 'Tahu Crispy',
        'kategori' => 'Snack',
        'stok' => 60,
        'harga' => 10000,
        'terjual' => 89,
        'gambar' => 'https://images.unsplash.com/photo-1482049016688-2d3e1b311543?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 6,
        'nama_produk' => 'Es Cendol',
        'kategori' => 'Minuman',
        'stok' => 70,
        'harga' => 12000,
        'terjual' => 45,
        'gambar' => 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 7,
        'nama_produk' => 'Jus Alpukat',
        'kategori' => 'Minuman',
        'stok' => 40,
        'harga' => 15000,
        'terjual' => 65,
        'gambar' => 'https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ],
    [
        'id_produk' => 8,
        'nama_produk' => 'Kopi Hitam',
        'kategori' => 'Minuman',
        'stok' => 80,
        'harga' => 8000,
        'terjual' => 120,
        'gambar' => 'https://images.unsplash.com/photo-1498804103079-a6351b050096?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
    ]
];

// Data pesanan 
$pesanan_list = [
    [
        'id_pesanan' => 101,
        'tanggal_pesan' => '2024-03-20 14:30',
        'nama_lengkap' => 'Budi Santoso',
        'status_pesanan' => 'pending',
        'items' => [
            ['nama_produk' => 'Nasi Goreng Spesial', 'jumlah' => 2, 'subtotal' => 50000],
            ['nama_produk' => 'Es Teh Manis', 'jumlah' => 2, 'subtotal' => 10000]
        ],
        'total_harga' => 60000
    ],
    [
        'id_pesanan' => 102,
        'tanggal_pesan' => '2024-03-20 13:15',
        'nama_lengkap' => 'Sari Dewi',
        'status_pesanan' => 'diproses',
        'items' => [
            ['nama_produk' => 'Mie Goreng Jawa', 'jumlah' => 1, 'subtotal' => 22000],
            ['nama_produk' => 'Tahu Crispy', 'jumlah' => 1, 'subtotal' => 10000]
        ],
        'total_harga' => 32000
    ],
    [
        'id_pesanan' => 103,
        'tanggal_pesan' => '2024-03-20 12:45',
        'nama_lengkap' => 'Ahmad Fauzi',
        'status_pesanan' => 'selesai',
        'items' => [
            ['nama_produk' => 'Ayam Goreng Krispi', 'jumlah' => 3, 'subtotal' => 54000],
            ['nama_produk' => 'Es Cendol', 'jumlah' => 3, 'subtotal' => 36000]
        ],
        'total_harga' => 90000
    ]
];

// Data pengikut 
$pengikut_list = [
    [
        'id_user' => 1,
        'nama_lengkap' => 'Budi Santoso',
        'username' => 'budisant',
        'email' => 'budi@email.com',
        'tanggal_mengikuti' => '2024-03-15',
        'avatar_color' => '#e91e63'
    ],
    [
        'id_user' => 2,
        'nama_lengkap' => 'Sari Dewi',
        'username' => 'saridewi',
        'email' => 'sari@email.com',
        'tanggal_mengikuti' => '2024-03-10',
        'avatar_color' => '#4CAF50'
    ],
    [
        'id_user' => 3,
        'nama_lengkap' => 'Ahmad Fauzi',
        'username' => 'ahmadf',
        'email' => 'ahmad@email.com',
        'tanggal_mengikuti' => '2024-03-05',
        'avatar_color' => '#2196F3'
    ],
    [
        'id_user' => 4,
        'nama_lengkap' => 'Rina Wati',
        'username' => 'rinaw',
        'email' => 'rina@email.com',
        'tanggal_mengikuti' => '2024-03-01',
        'avatar_color' => '#9C27B0'
    ],
    [
        'id_user' => 5,
        'nama_lengkap' => 'Doni Prasetyo',
        'username' => 'donip',
        'email' => 'doni@email.com',
        'tanggal_mengikuti' => '2024-02-28',
        'avatar_color' => '#FF9800'
    ],
    [
        'id_user' => 6,
        'nama_lengkap' => 'Maya Sari',
        'username' => 'mayas',
        'email' => 'maya@email.com',
        'tanggal_mengikuti' => '2024-02-25',
        'avatar_color' => '#009688'
    ]
];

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

// Data chat dari beberapa pelanggan
$chat_data = [
    'pelanggan' => [
        [
            'id' => 1,
            'nama' => 'Budi Santoso',
            'avatar' => 'BS',
            'unread' => 2,
            'last_active' => '10:30',
            'chats' => [
                ['pesan' => 'Halo, apakah masih ada stok Nasi Goreng Spesial?', 'pengirim' => 'customer', 'waktu' => '10:25'],
                ['pesan' => 'Masih ada stok 50 porsi.', 'pengirim' => 'seller', 'waktu' => '10:26'],
                ['pesan' => 'Bagus! Saya mau pesan 2 porsi untuk jam 12 siang.', 'pengirim' => 'customer', 'waktu' => '10:28'],
                ['pesan' => 'Baik, pesanan Anda akan kami siapkan.', 'pengirim' => 'seller', 'waktu' => '10:30']
            ]
        ],
        [
            'id' => 2,
            'nama' => 'Sari Dewi',
            'avatar' => 'SD',
            'unread' => 1,
            'last_active' => '09:45',
            'chats' => [
                ['pesan' => 'Selamat pagi, apakah ada promo hari ini?', 'pengirim' => 'customer', 'waktu' => '09:30'],
                ['pesan' => 'Selamat pagi, ada promo beli 2 gratis 1 untuk minuman.', 'pengirim' => 'seller', 'waktu' => '09:35'],
                ['pesan' => 'Wah menarik! Nanti saya pesan ya.', 'pengirim' => 'customer', 'waktu' => '09:40']
            ]
        ],
        [
            'id' => 3,
            'nama' => 'Ahmad Fauzi',
            'avatar' => 'AF',
            'unread' => 0,
            'last_active' => 'Kemarin',
            'chats' => [
                ['pesan' => 'Pesanannya enak sekali!', 'pengirim' => 'customer', 'waktu' => '20:15'],
                ['pesan' => 'Terima kasih atas apresiasinya!', 'pengirim' => 'seller', 'waktu' => '20:20'],
                ['pesan' => 'Saya akan pesan lagi besok.', 'pengirim' => 'customer', 'waktu' => '20:25']
            ]
        ],
        [
            'id' => 4,
            'nama' => 'Rina Wati',
            'avatar' => 'RW',
            'unread' => 3,
            'last_active' => '14:20',
            'chats' => [
                ['pesan' => 'Apakah bisa delivery ke daerah Menteng?', 'pengirim' => 'customer', 'waktu' => '14:00'],
                ['pesan' => 'Bisa, minimal order Rp 50.000.', 'pengirim' => 'seller', 'waktu' => '14:05'],
                ['pesan' => 'Baik, saya akan cek menu dulu.', 'pengirim' => 'customer', 'waktu' => '14:10'],
                ['pesan' => 'Ada yang ingin ditanyakan?', 'pengirim' => 'seller', 'waktu' => '14:15']
            ]
        ],
        [
            'id' => 5,
            'nama' => 'Doni Prasetyo',
            'avatar' => 'DP',
            'unread' => 0,
            'last_active' => '2 hari lalu',
            'chats' => [
                ['pesan' => 'Pesanannya kapan sampai?', 'pengirim' => 'customer', 'waktu' => '18:30'],
                ['pesan' => 'Estimasi 30-45 menit.', 'pengirim' => 'seller', 'waktu' => '18:35']
            ]
        ]
    ],
    'total_unread' => 6
];

// Data laporan penjualan
$laporan_penjualan = [
    'bulanan' => [
        'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        'data' => [12000000, 15000000, 12500000, 18000000, 20000000, 17500000],
        'pesanan' => [280, 320, 300, 350, 380, 340]
    ],
    'harian' => [
        'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        'data' => [1500000, 1800000, 1200000, 2000000, 2500000, 3000000, 2800000],
        'pesanan' => [35, 42, 28, 48, 60, 72, 65]
    ],
    'produk_terlaris' => [
        ['nama' => 'Nasi Goreng Spesial', 'terjual' => 125, 'pendapatan' => 3125000],
        ['nama' => 'Es Teh Manis', 'terjual' => 210, 'pendapatan' => 1050000],
        ['nama' => 'Mie Goreng Jawa', 'terjual' => 98, 'pendapatan' => 2156000],
        ['nama' => 'Kopi Hitam', 'terjual' => 120, 'pendapatan' => 960000],
        ['nama' => 'Ayam Goreng Krispi', 'terjual' => 75, 'pendapatan' => 1350000]
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodyum - Dashboard Penjual</title>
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
            position: relative;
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

        .header-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            position: relative;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
        }

        .header-btn:hover {
            background-color: rgba(233, 30, 99, 0.1);
        }

        .chat-btn {
            color: #4CAF50;
        }

        .settings-btn {
            color: #9C27B0;
        }

        .profile-btn {
            color: #2196F3;
        }

        /* Badge */
        .badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #FF5722;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Navigation Menu */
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
            min-width: 120px;
            text-align: center;
        }

        .nav-btn:hover {
            background-color: #fce4ec;
            transform: translateY(-2px);
        }

        .nav-btn.active {
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 40px 0;
            position: relative;
            z-index: 1;
        }

        /* Dashboard Container Styles */
        .dashboard-container {
            display: none;
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
            max-width: 1000px;
            margin: 30px auto 0;
        }

        .dashboard-container.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(233, 30, 99, 0.15);
            border-color: #ffccd5;
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #e91e63;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 16px;
            color: #666;
        }

        /* TAMBAH PRODUK BUTTON YANG BAGUS */
        .tambah-produk-section {
            text-align: center;
            margin: 30px 0;
            padding: 20px 0;
            border-bottom: 2px solid #ffccd5;
            border-top: 2px solid #ffccd5;
        }

        .tambah-produk-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 16px 40px;
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
            min-width: 250px;
        }

        .tambah-produk-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(233, 30, 99, 0.3);
        }

        .tambah-produk-btn:active {
            transform: translateY(0);
        }

        .tambah-produk-btn i {
            font-size: 20px;
        }

        /* Product List dengan Gambar */
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .product-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(233, 30, 99, 0.15);
            border-color: #ffccd5;
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-content {
            padding: 25px;
        }

        .product-name {
            font-size: 22px;
            font-weight: 700;
            color: #e91e63;
            margin-bottom: 15px;
            text-align: center;
        }

        .product-divider {
            height: 2px;
            background-color: #f0f0f0;
            margin: 10px 0;
        }

        .product-info {
            margin-top: 15px;
        }

        .product-detail {
            font-size: 16px;
            color: #666;
            margin-bottom: 5px;
        }

        .product-price {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-top: 5px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .edit-btn, .delete-btn {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .edit-btn {
            background-color: #f8f8f8;
            color: #e91e63;
            border: 1px solid #e91e63;
        }

        .edit-btn:hover {
            background-color: #e91e63;
            color: white;
        }

        .delete-btn {
            background-color: #ffebee;
            color: #f44336;
            border: 1px solid #f44336;
        }

        .delete-btn:hover {
            background-color: #f44336;
            color: white;
        }

        /* Orders List */
        .orders-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .order-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(233, 30, 99, 0.15);
            border-color: #ffccd5;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .order-id {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .order-date {
            font-size: 14px;
            color: #666;
        }

        .order-status {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3e0;
            color: #f57c00;
        }

        .status-processing {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .status-completed {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .status-cancelled {
            background-color: #ffebee;
            color: #d32f2f;
        }

        .order-details {
            margin-top: 15px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-total {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #eee;
            text-align: right;
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }

        .order-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .action-btn {
            flex: 1;
            padding: 10px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .accept-btn {
            background-color: #e8f5e9;
            color: #388e3c;
            border: 1px solid #388e3c;
        }

        .accept-btn:hover {
            background-color: #388e3c;
            color: white;
        }

        .reject-btn {
            background-color: #ffebee;
            color: #d32f2f;
            border: 1px solid #d32f2f;
        }

        .reject-btn:hover {
            background-color: #d32f2f;
            color: white;
        }

        .complete-btn {
            background-color: #e3f2fd;
            color: #1976d2;
            border: 1px solid #1976d2;
        }

        .complete-btn:hover {
            background-color: #1976d2;
            color: white;
        }

        /* Followers List */
        .followers-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
        }

        .follower-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
            text-align: center;
        }

        .follower-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(233, 30, 99, 0.15);
            border-color: #ffccd5;
        }

        .follower-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            font-weight: bold;
        }

        .follower-name {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .follower-email {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .follower-date {
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
        }

        .follower-actions {
            display: flex;
            gap: 10px;
        }

        .message-btn {
            flex: 1;
            padding: 8px;
            background-color: #f8f8f8;
            color: #e91e63;
            border: 1px solid #e91e63;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .message-btn:hover {
            background-color: #e91e63;
            color: white;
        }

        /* Profil Penjual */
        .profile-card {
            background-color: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            max-width: 800px;
            margin: 0 auto;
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

        .profile-name {
            font-size: 28px;
            font-weight: 700;
            color: #e91e63;
            margin-bottom: 10px;
        }

        .profile-email {
            font-size: 16px;
            color: #666;
        }

        .profile-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-group {
            margin-bottom: 20px;
        }

        .info-label {
            font-size: 14px;
            color: #999;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }

        .profile-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }

        .save-btn, .cancel-btn {
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .save-btn {
            background-color: #e91e63;
            color: white;
        }

        .save-btn:hover {
            background-color: #d81b60;
        }

        .cancel-btn {
            background-color: #f8f8f8;
            color: #666;
            border: 1px solid #ddd;
        }

        .cancel-btn:hover {
            background-color: #eee;
        }

        /* Laporan Penjualan */
        .laporan-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .laporan-card {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid #f0f0f0;
        }

        .laporan-card.wide {
            grid-column: span 2;
        }

        .laporan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .laporan-title {
            font-size: 20px;
            font-weight: 600;
            color: #e91e63;
        }

        .periode-selector {
            padding: 8px 15px;
            border: 1px solid #e91e63;
            border-radius: 25px;
            color: #e91e63;
            font-weight: 500;
            background: white;
            cursor: pointer;
        }

        .chart-container {
            height: 250px;
            margin-top: 20px;
            position: relative;
        }

        .chart-bar {
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            height: 200px;
            padding: 20px 0;
            border-bottom: 1px solid #eee;
        }

        .bar-group {
            display: flex;
            flex-direction: column;
            align-items: center;
            height: 100%;
        }

        .bar-label {
            font-size: 12px;
            color: #666;
            margin-top: 10px;
        }

        .bar {
            width: 30px;
            background: linear-gradient(to top, #e91e63, #ff4081);
            border-radius: 5px 5px 0 0;
            transition: all 0.3s ease;
        }

        .bar:hover {
            opacity: 0.8;
            transform: scale(1.05);
        }

        .bar-value {
            font-size: 12px;
            font-weight: 600;
            color: #e91e63;
            margin-bottom: 5px;
        }

        .chart-line {
            height: 200px;
            display: flex;
            align-items: flex-end;
            position: relative;
        }

        .line-path {
            fill: none;
            stroke: #e91e63;
            stroke-width: 3px;
        }

        .data-point {
            position: absolute;
            width: 8px;
            height: 8px;
            background-color: #e91e63;
            border-radius: 50%;
            transform: translate(-50%, 50%);
        }

        .data-value {
            position: absolute;
            font-size: 12px;
            font-weight: 600;
            color: #e91e63;
            transform: translate(-50%, -25px);
        }

        .ring-chart {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 200px;
        }

        .ring {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: conic-gradient(
                #e91e63 0% 35%,
                #ff4081 35% 65%,
                #f48fb1 65% 85%,
                #f8bbd9 85% 100%
            );
            position: relative;
        }

        .ring-center {
            position: absolute;
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .ring-total {
            font-size: 24px;
            font-weight: 700;
            color: #e91e63;
        }

        .ring-label {
            font-size: 14px;
            color: #666;
        }

        .ring-legend {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .legend-color {
            width: 15px;
            height: 15px;
            border-radius: 3px;
        }

        .legend-label {
            font-size: 14px;
            color: #333;
        }

        .legend-value {
            font-size: 14px;
            font-weight: 600;
            color: #e91e63;
            margin-left: auto;
        }

        .terlaris-list {
            margin-top: 20px;
        }

        .terlaris-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .terlaris-item:last-child {
            border-bottom: none;
        }

        .terlaris-info {
            flex: 1;
        }

        .terlaris-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .terlaris-sold {
            font-size: 14px;
            color: #666;
        }

        .terlaris-income {
            font-weight: 600;
            color: #e91e63;
            font-size: 18px;
        }

        .terlaris-rank {
            background-color: #e91e63;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }

        .metric-card {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .metric-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, #e91e63, #ff4081);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .metric-info h3 {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .metric-info p {
            font-size: 14px;
            color: #666;
        }

        .metric-change {
            font-size: 14px;
            font-weight: 600;
            color: #4CAF50;
        }

        .metric-change.negative {
            color: #f44336;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #888;
            font-size: 18px;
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

        /* ============= FITUR CHAT & PENGATURAN ============= */
        
        /* Panel Overlay */
        .panel-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            display: none;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(3px);
        }

        .panel-overlay.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .panel {
            background-color: white;
            border-radius: 20px;
            width: 90%;
            max-width: 900px;
            max-height: 80vh;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
        }

        .panel-header {
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .panel-title {
            font-size: 24px;
            font-weight: 600;
        }

        .panel-close {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s;
        }

        .panel-close:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .panel-content {
            padding: 0;
            flex: 1;
            overflow: hidden;
            display: flex;
            height: calc(80vh - 70px);
        }

        /* Chat Sidebar */
        .chat-sidebar {
            width: 300px;
            flex-shrink: 0;
            border-right: 1px solid #eee;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .chat-search {
            padding: 15px;
            border-bottom: 1px solid #eee;
            background: #f9f9f9;
        }

        .chat-search-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }

        .chat-search-input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .chat-list {
            flex: 1;
            overflow-y: auto;
        }

        .chat-user {
            display: flex;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.3s;
        }

        .chat-user:hover {
            background-color: #f5f5f5;
        }

        .chat-user.active {
            background-color: #fce4ec;
            border-left: 4px solid #e91e63;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            margin-right: 15px;
            font-size: 16px;
        }

        .user-info {
            flex: 1;
            overflow: hidden;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
            font-size: 15px;
            display: flex;
            justify-content: space-between;
        }

        .user-last-message {
            font-size: 13px;
            color: #666;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 5px;
        }

        .user-time {
            font-size: 11px;
            color: #999;
            font-weight: normal;
            margin-left: 10px;
        }

        .user-unread {
            background-color: #FF5722;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-left: 5px;
        }

        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #f8f8f8;
        }

        .chat-header {
            padding: 15px 20px;
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-to-list {
            display: none;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .chat-user-info {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .chat-user-status {
            font-size: 12px;
            color: rgba(255,255,255,0.8);
        }

        .chat-actions {
            display: none;
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: linear-gradient(180deg, #f5f5f5 0%, #fff 100%);
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .message {
            max-width: 70%;
            word-wrap: break-word;
            padding: 12px 16px;
            border-radius: 20px;
            position: relative;
            margin-bottom: 8px;
        }

        .message.customer {
            background-color: white;
            color: #333;
            align-self: flex-start;
            border-bottom-left-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .message.seller {
            background: linear-gradient(135deg, #e91e63, #ff4081);
            color: white;
            align-self: flex-end;
            border-bottom-right-radius: 5px;
        }

        .message-time {
            font-size: 11px;
            margin-top: 5px;
            text-align: right;
        }

        .message.customer .message-time {
            color: #999;
        }

        .message.seller .message-time {
            color: rgba(255, 255, 255, 0.8);
        }

        .chat-input-container {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            background-color: white;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .chat-input {
            flex: 1;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }

        .chat-input:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .chat-send {
            background: linear-gradient(135deg, #e91e63, #ff4081);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .chat-send:hover {
            transform: scale(1.05);
            box-shadow: 0 3px 10px rgba(233, 30, 99, 0.3);
        }

        .empty-chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: #888;
            text-align: center;
        }

        .empty-chat i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #e0e0e0;
        }

        .empty-chat h3 {
            margin-bottom: 10px;
            color: #666;
            font-size: 20px;
        }

        /* Settings Styles */
        .settings-content {
            padding: 30px;
            flex: 1;
            overflow-y: auto;
        }

        .settings-section {
            margin-bottom: 30px;
        }

        .settings-section-title {
            font-size: 20px;
            font-weight: 600;
            color: #e91e63;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f0f0f0;
        }

        .settings-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: white;
            border-radius: 10px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border: 1px solid #f0f0f0;
        }

        .settings-option:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.1);
            border-color: #ffccd5;
        }

        .settings-option:last-child {
            margin-bottom: 0;
        }

        .settings-option-info {
            flex: 1;
        }

        .settings-option-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .settings-option-info p {
            font-size: 14px;
            color: #666;
        }

        .settings-icon {
            font-size: 20px;
            color: #e91e63;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fce4ec;
            border-radius: 50%;
        }

        .toggle-switch {
            position: relative;
            width: 50px;
            height: 26px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: #e91e63;
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(24px);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            
            .header-actions {
                position: static;
                margin-top: 15px;
                justify-content: center;
                width: 100%;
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
            
            .dashboard-container {
                padding: 20px;
                margin: 20px 15px 0;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .product-list {
                grid-template-columns: 1fr;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .followers-list {
                grid-template-columns: 1fr;
            }
            
            .profile-card {
                padding: 25px;
            }
            
            .profile-actions {
                flex-direction: column;
            }
            
            .save-btn, .cancel-btn {
                width: 100%;
            }

            .panel {
                width: 95%;
                max-height: 85vh;
            }

            .logo {
                font-size: 32px;
            }

            .header-btn {
                width: 40px;
                height: 40px;
                font-size: 22px;
            }

            .tambah-produk-btn {
                padding: 14px 30px;
                font-size: 16px;
                min-width: 200px;
            }

            .laporan-container {
                grid-template-columns: 1fr;
            }

            .laporan-card.wide {
                grid-column: span 1;
            }

            /* Responsive Chat */
            .chat-sidebar {
                width: 100%;
                border-right: none;
            }

            .chat-main {
                display: none;
            }

            .chat-main.active {
                display: flex;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: white;
                z-index: 10;
            }

            .back-to-list {
                display: flex;
            }

            .panel {
                max-width: 95%;
            }

            /* Responsive Settings */
            .settings-content {
                padding: 20px;
            }

            .settings-option {
                padding: 12px;
            }
        }

        @media (max-width: 480px) {
            .product-image {
                height: 150px;
            }
            
            .profile-avatar {
                width: 100px;
                height: 100px;
                font-size: 36px;
            }
            
            footer {
                padding: 15px 0;
            }
            
            .footer-text {
                font-size: 14px;
            }

            .tambah-produk-btn {
                padding: 12px 20px;
                font-size: 15px;
                min-width: 180px;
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
                    <!-- Tidak ada keranjang untuk penjual -->
                </div>
                
                <a href="halaman_utama.php" class="logo">Food<span>yum</span></a>
                
                <div class="header-actions">
                    <button class="header-btn chat-btn" id="chatBtn">
                        <i class="fas fa-comments"></i>
                        <span class="badge" id="chatBadge"><?php echo $chat_data['total_unread']; ?></span>
                    </button>
                    <button class="header-btn settings-btn" id="settingsBtn">
                        <i class="fas fa-cog"></i>
                    </button>
                    <button class="header-btn profile-btn" id="profileBtn">
                        <i class="fas fa-user"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Seller Navigation -->
    <div class="container">
        <div class="seller-nav">
            <button id="berandaBtn" class="nav-btn active">Beranda</button>
            <button id="pesananBtn" class="nav-btn">Pesanan</button>
            <button id="pengikutBtn" class="nav-btn">Pengikut</button>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Beranda Section (Default Active) -->
            <div id="berandaContainer" class="dashboard-container active">
                <h2 class="section-title">Dashboard Penjual</h2>
                
                <!-- Stats Cards -->
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-icon">💰</div>
                        <div class="stat-value">Rp <?php echo number_format($stats['pendapatan'], 0, ',', '.'); ?></div>
                        <div class="stat-label">Pendapatan Bulan Ini</div>
                    </div>
                    
                   <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-value"><?php echo $stats['total_pengikut']; ?></div>
                        <div class="stat-label">Total Pengikut</div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">⭐</div>
                        <div class="stat-value"><?php echo $stats['rating']; ?>/5</div>
                        <div class="stat-label">Rating Toko</div>
                    </div>
                </div>
                
                <!-- Produk Saya -->
                <h3 class="section-title">Produk Saya</h3>
                
                <!-- TAMBAH PRODUK BUTTON YANG RAPI -->
                <div class="tambah-produk-section">
                    <a href="tambah_produk.php" class="tambah-produk-btn">
                        <i class="fas fa-plus-circle"></i> Tambah Produk Baru
                    </a>
                </div>
                
                <div class="product-list">
                    <?php if (count($produk_list) > 0): ?>
                        <?php foreach ($produk_list as $produk): ?>
                            <div class="product-card">
                                <img src="<?php echo $produk['gambar']; ?>" alt="<?php echo htmlspecialchars($produk['nama_produk']); ?>" class="product-image">
                                <div class="product-content">
                                    <h3 class="product-name"><?php echo htmlspecialchars($produk['nama_produk']); ?></h3>
                                    <div class="product-divider"></div>
                                    <div class="product-info">
                                        <p class="product-detail">Kategori: <?php echo htmlspecialchars($produk['kategori'] ?? 'Umum'); ?></p>
                                        <p class="product-detail">Stok: <?php echo $produk['stok']; ?></p>
                                        <p class="product-price">Harga: Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></p>
                                        <p class="product-detail">Terjual: <?php echo $produk['terjual']; ?></p>
                                    </div>
                                    <div class="product-actions">
                                        <button class="edit-btn" onclick="editProduct(<?php echo $produk['id_produk']; ?>)">Edit</button>
                                        <button class="delete-btn" onclick="deleteProduct(<?php echo $produk['id_produk']; ?>)">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">Belum ada produk. Tambahkan produk pertama Anda!</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pesanan Section -->
            <div id="pesananContainer" class="dashboard-container">
                <h2 class="section-title">Pesanan</h2>
                
                <div class="orders-list">
                    <?php if (count($pesanan_list) > 0): ?>
                        <?php foreach ($pesanan_list as $pesanan): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <div>
                                        <div class="order-id">#ORD-<?php echo str_pad($pesanan['id_pesanan'], 3, '0', STR_PAD_LEFT); ?></div>
                                        <div class="order-date"><?php echo date('d M Y, H:i', strtotime($pesanan['tanggal_pesan'])); ?></div>
                                        <div class="order-detail">Pelanggan: <?php echo htmlspecialchars($pesanan['nama_lengkap']); ?></div>
                                    </div>
                                    <div class="order-status status-<?php echo $pesanan['status_pesanan']; ?>">
                                        <?php 
                                        $status_text = [
                                            'pending' => 'Menunggu',
                                            'diproses' => 'Diproses',
                                            'dikirim' => 'Dikirim',
                                            'selesai' => 'Selesai',
                                            'dibatalkan' => 'Dibatalkan'
                                        ];
                                        echo $status_text[$pesanan['status_pesanan']] ?? $pesanan['status_pesanan'];
                                        ?>
                                    </div>
                                </div>
                                <div class="order-details">
                                    <?php foreach ($pesanan['items'] as $item): ?>
                                        <div class="order-item">
                                            <span><?php echo htmlspecialchars($item['nama_produk']); ?> (<?php echo $item['jumlah']; ?>x)</span>
                                            <span>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="order-total">
                                        Total: Rp <?php echo number_format($pesanan['total_harga'], 0, ',', '.'); ?>
                                    </div>
                                </div>
                                <div class="order-actions">
                                    <?php if ($pesanan['status_pesanan'] == 'pending'): ?>
                                        <button class="action-btn accept-btn" onclick="acceptOrder(<?php echo $pesanan['id_pesanan']; ?>)">Terima</button>
                                        <button class="action-btn reject-btn" onclick="rejectOrder(<?php echo $pesanan['id_pesanan']; ?>)">Tolak</button>
                                    <?php elseif ($pesanan['status_pesanan'] == 'diproses'): ?>
                                        <button class="action-btn complete-btn" onclick="completeOrder(<?php echo $pesanan['id_pesanan']; ?>)">Selesai</button>
                                    <?php else: ?>
                                        <button class="action-btn complete-btn" disabled>Selesai</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">Belum ada pesanan</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Pengikut Section -->
            <div id="pengikutContainer" class="dashboard-container">
                <h2 class="section-title">Pengikut Toko</h2>
                
                <div class="followers-list">
                    <?php if (count($pengikut_list) > 0): ?>
                        <?php foreach ($pengikut_list as $pengikut): 
                            $nama = $pengikut['nama_lengkap'] ?: $pengikut['username'];
                            $inisial = strtoupper(substr($nama, 0, 2));
                            $email = $pengikut['email'];
                            $tanggal = date('d M Y', strtotime($pengikut['tanggal_mengikuti']));
                        ?>
                            <div class="follower-card">
                                <div class="follower-avatar" style="background-color: <?php echo $pengikut['avatar_color'] ?? '#e91e63'; ?>;"><?php echo $inisial; ?></div>
                                <h3 class="follower-name"><?php echo htmlspecialchars($nama); ?></h3>
                                <p class="follower-email"><?php echo htmlspecialchars($email); ?></p>
                                <p class="follower-date">Bergabung: <?php echo $tanggal; ?></p>
                                <div class="follower-actions">
                                    <button class="message-btn" onclick="openChatFromFollowers(<?php echo $pengikut['id_user']; ?>, '<?php echo htmlspecialchars($nama); ?>', '<?php echo $pengikut['avatar_color'] ?? '#e91e63'; ?>')">Pesan</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">Belum ada pengikut</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Profil Section -->
            <div id="profilContainer" class="dashboard-container">
                <h2 class="section-title">Profil Penjual</h2>
                
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar"><?php echo strtoupper(substr($profil_penjual['nama_pemilik'], 0, 2)); ?></div>
                        <h2 class="profile-name"><?php echo htmlspecialchars($profil_penjual['nama_toko']); ?></h2>
                        <p class="profile-email"><?php echo htmlspecialchars($profil_penjual['email']); ?></p>
                    </div>
                    
                    <div class="profile-info">
                        <div class="info-group">
                            <div class="info-label">Nama Pemilik</div>
                            <div class="info-value"><?php echo htmlspecialchars($profil_penjual['nama_pemilik']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?php echo htmlspecialchars($profil_penjual['email']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Telepon</div>
                            <div class="info-value"><?php echo htmlspecialchars($profil_penjual['telepon']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Alamat Toko</div>
                            <div class="info-value"><?php echo htmlspecialchars($profil_penjual['alamat']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Deskripsi Toko</div>
                            <div class="info-value"><?php echo htmlspecialchars($profil_penjual['deskripsi']); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Tanggal Bergabung</div>
                            <div class="info-value"><?php echo date('d F Y', strtotime($profil_penjual['tanggal_bergabung'])); ?></div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Total Produk</div>
                            <div class="info-value"><?php echo $profil_penjual['total_produk']; ?> produk</div>
                        </div>
                        
                        <div class="info-group">
                            <div class="info-label">Total Pesanan</div>
                            <div class="info-value"><?php echo $profil_penjual['total_pesanan']; ?> pesanan</div>
                        </div>
                    </div>
                    
                    <div class="profile-actions">
                        <button class="save-btn" onclick="editProfil()">Edit Profil</button>
                        <button class="cancel-btn" onclick="goToBeranda()">Kembali</button>
                    </div>
                </div>
            </div>

            <!-- Laporan Penjualan Section -->
            <div id="laporanContainer" class="dashboard-container">
                <h2 class="section-title">Laporan Penjualan</h2>
                
                <!-- Stats Metrics -->
                <div class="stats-container">
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="metric-info">
                            <h3>Rp <?php echo number_format($stats['pendapatan'], 0, ',', '.'); ?></h3>
                            <p>Pendapatan Bulan Ini</p>
                            <span class="metric-change">+12.5%</span>
                        </div>
                    </div>
                    
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="metric-info">
                            <h3><?php echo $profil_penjual['total_pesanan']; ?></h3>
                            <p>Total Pesanan</p>
                            <span class="metric-change">+8.3%</span>
                        </div>
                    </div>
                    
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="metric-info">
                            <h3>762</h3>
                            <p>Produk Terjual</p>
                            <span class="metric-change">+5.7%</span>
                        </div>
                    </div>
                    
                    <div class="metric-card">
                        <div class="metric-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="metric-info">
                            <h3><?php echo $stats['total_pengikut']; ?></h3>
                            <p>Pelanggan Aktif</p>
                            <span class="metric-change">+15.2%</span>
                        </div>
                    </div>
                </div>
                
                <!-- Charts and Reports -->
                <div class="laporan-container">
                    <!-- Grafik Pendapatan Bulanan -->
                    <div class="laporan-card wide">
                        <div class="laporan-header">
                            <h3 class="laporan-title">Pendapatan Bulanan</h3>
                            <select class="periode-selector" onchange="changeChartPeriod(this.value)">
                                <option value="bulanan">6 Bulan Terakhir</option>
                                <option value="tahunan">1 Tahun Terakhir</option>
                                <option value="mingguan">Minggu Ini</option>
                            </select>
                        </div>
                        <div class="chart-container">
                            <div class="chart-bar" id="monthlyChart">
                                <?php foreach ($laporan_penjualan['bulanan']['data'] as $index => $pendapatan): ?>
                                    <div class="bar-group">
                                        <div class="bar-value">Rp <?php echo number_format($pendapatan/1000000, 1); ?>jt</div>
                                        <div class="bar" style="height: <?php echo ($pendapatan / max($laporan_penjualan['bulanan']['data'])) * 80; ?>%;"></div>
                                        <div class="bar-label"><?php echo $laporan_penjualan['bulanan']['labels'][$index]; ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Grafik Tren Pesanan -->
                    <div class="laporan-card">
                        <div class="laporan-header">
                            <h3 class="laporan-title">Tren Pesanan Harian</h3>
                        </div>
                        <div class="chart-container">
                            <div class="chart-bar" id="dailyChart">
                                <?php foreach ($laporan_penjualan['harian']['pesanan'] as $index => $pesanan): ?>
                                    <div class="bar-group">
                                        <div class="bar-value"><?php echo $pesanan; ?></div>
                                        <div class="bar" style="height: <?php echo ($pesanan / max($laporan_penjualan['harian']['pesanan'])) * 80; ?>%;"></div>
                                        <div class="bar-label"><?php echo $laporan_penjualan['harian']['labels'][$index]; ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Distribusi Kategori -->
                    <div class="laporan-card">
                        <div class="laporan-header">
                            <h3 class="laporan-title">Distribusi Kategori</h3>
                        </div>
                        <div class="chart-container">
                            <div class="ring-chart">
                                <div class="ring">
                                    <div class="ring-center">
                                        <div class="ring-total">8</div>
                                        <div class="ring-label">Produk</div>
                                    </div>
                                </div>
                            </div>
                            <div class="ring-legend">
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #e91e63;"></div>
                                    <div class="legend-label">Makanan Berat</div>
                                    <div class="legend-value">3 produk</div>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #ff4081;"></div>
                                    <div class="legend-label">Minuman</div>
                                    <div class="legend-value">4 produk</div>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background-color: #f48fb1;"></div>
                                    <div class="legend-label">Snack</div>
                                    <div class="legend-value">1 produk</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Produk Terlaris -->
                    <div class="laporan-card wide">
                        <div class="laporan-header">
                            <h3 class="laporan-title">Produk Terlaris</h3>
                        </div>
                        <div class="terlaris-list">
                            <?php foreach ($laporan_penjualan['produk_terlaris'] as $index => $produk): ?>
                                <div class="terlaris-item">
                                    <div class="terlaris-rank"><?php echo $index + 1; ?></div>
                                    <div class="terlaris-info">
                                        <div class="terlaris-name"><?php echo $produk['nama']; ?></div>
                                        <div class="terlaris-sold"><?php echo $produk['terjual']; ?> terjual</div>
                                    </div>
                                    <div class="terlaris-income">Rp <?php echo number_format($produk['pendapatan'], 0, ',', '.'); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <!-- Summary Card -->
                    <div class="laporan-card">
                        <div class="laporan-header">
                            <h3 class="laporan-title">Ringkasan Performa</h3>
                        </div>
                        <div class="terlaris-list">
                            <div class="terlaris-item">
                                <div class="terlaris-info">
                                    <div class="terlaris-name">Rata-rata Pesanan/Hari</div>
                                </div>
                                <div class="terlaris-income">45</div>
                            </div>
                            <div class="terlaris-item">
                                <div class="terlaris-info">
                                    <div class="terlaris-name">Nilai Pesanan Rata-rata</div>
                                </div>
                                <div class="terlaris-income">Rp 45.250</div>
                            </div>
                            <div class="terlaris-item">
                                <div class="terlaris-info">
                                    <div class="terlaris-name">Tingkat Pengulangan</div>
                                </div>
                                <div class="terlaris-income">68%</div>
                            </div>
                            <div class="terlaris-item">
                                <div class="terlaris-info">
                                    <div class="terlaris-name">Waktu Proses Pesanan</div>
                                </div>
                                <div class="terlaris-income">25 menit</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Export Options -->
                <div style="text-align: center; margin-top: 30px;">
                    <button class="tambah-produk-btn" onclick="exportLaporan()" style="background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);">
                        <i class="fas fa-file-export"></i> Export Laporan
                    </button>
                </div>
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

    <!-- ============= FITUR CHAT & PENGATURAN ============= -->
    
    <!-- Chat Panel -->
    <div class="panel-overlay" id="chatPanel">
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">Chat dengan Pelanggan</h3>
                <button class="panel-close" onclick="closePanel('chatPanel')">×</button>
            </div>
            <div class="panel-content">
                <!-- Chat Sidebar -->
                <div class="chat-sidebar">
                    <div class="chat-search">
                        <input type="text" class="chat-search-input" id="chatSearch" placeholder="Cari percakapan..." onkeyup="filterChats()">
                    </div>
                    <div class="chat-list" id="chatList">
                        <!-- Daftar pelanggan akan diisi oleh JavaScript -->
                    </div>
                </div>
                
                <!-- Chat Main Area -->
                <div class="chat-main" id="chatMain">
                    <div class="chat-header">
                        <button class="back-to-list" id="backToList">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </button>
                        <div class="chat-user-info" id="currentChatUser">
                            <div class="user-avatar" id="currentUserAvatar">BS</div>
                            <div>
                                <div class="user-name" id="currentUserName">Budi Santoso</div>
                                <div class="chat-user-status" id="currentUserStatus">Online</div>
                            </div>
                        </div>
                    </div>
                    <div class="chat-messages" id="chatMessages">
                        <!-- Pesan chat akan ditampilkan di sini -->
                    </div>
                    <div class="chat-input-container">
                        <input type="text" class="chat-input" id="chatInput" placeholder="Ketik pesan Anda..." onkeypress="handleChatInput(event)">
                        <button class="chat-send" onclick="sendMessage()">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Empty Chat State -->
                <div class="empty-chat" id="emptyChat">
                    <i class="fas fa-comments"></i>
                    <h3>Pilih percakapan untuk memulai chat</h3>
                    <p>Pilih salah satu pelanggan dari daftar di samping untuk melihat percakapan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Panel -->
    <div class="panel-overlay" id="settingsPanel">
        <div class="panel">
            <div class="panel-header">
                <h3 class="panel-title">Pengaturan Penjual</h3>
                <button class="panel-close" onclick="closePanel('settingsPanel')">×</button>
            </div>
            <div class="panel-content">
                <div class="settings-content">
                    <div class="settings-section">
                        <h3 class="settings-section-title">Pengaturan Umum</h3>
                        
                        <div class="settings-option" onclick="showLaporanPenjualan()">
                            <div class="settings-option-info">
                                <h4>Laporan Penjualan</h4>
                                <p>Lihat laporan penjualan toko</p>
                            </div>
                            <div class="settings-icon"><i class="fas fa-chart-bar"></i></div>
                        </div>
                        
                        <div class="settings-option" onclick="showProfilPage()">
                            <div class="settings-option-info">
                                <h4>Profil Penjual</h4>
                                <p>Kelola profil toko Anda</p>
                            </div>
                            <div class="settings-icon"><i class="fas fa-store"></i></div>
                        </div>
                    </div>
                    
                    <div class="settings-section">
                        <h3 class="settings-section-title">Notifikasi</h3>
                        
                        <div class="settings-option">
                            <div class="settings-option-info">
                                <h4>Notifikasi Pesanan</h4>
                                <p>Terima notifikasi saat ada pesanan baru</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked onchange="toggleOrderNotifications(this.checked)">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                        
                        <div class="settings-option">
                            <div class="settings-option-info">
                                <h4>Notifikasi Chat</h4>
                                <p>Terima notifikasi saat ada pesan baru</p>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" checked onchange="toggleChatNotifications(this.checked)">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="settings-section">
                        <h3 class="settings-section-title">Akun</h3>
                        
                        <div class="settings-option" onclick="changePassword()">
                            <div class="settings-option-info">
                                <h4>Ganti Password</h4>
                                <p>Ubah password akun penjual</p>
                            </div>
                            <div class="settings-icon"><i class="fas fa-key"></i></div>
                        </div>
                        
                        <div class="settings-option" onclick="logout()" style="background-color: #ffebee; border-color: #f44336;">
                            <div class="settings-option-info">
                                <h4 style="color: #d32f2f;">Keluar</h4>
                                <p style="color: #d32f2f;">Keluar dari akun penjual</p>
                            </div>
                            <div class="settings-icon" style="background-color: #ffcdd2; color: #d32f2f;"><i class="fas fa-sign-out-alt"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ============= DATA CHAT =============
        const chatData = <?php echo json_encode($chat_data['pelanggan']); ?>;
        let currentChatId = null;

        // ============= NAVIGASI PENJUAL =============
        document.getElementById('berandaBtn').addEventListener('click', function() {
            setActiveNav('beranda');
        });

        document.getElementById('pesananBtn').addEventListener('click', function() {
            setActiveNav('pesanan');
        });

        document.getElementById('pengikutBtn').addEventListener('click', function() {
            setActiveNav('pengikut');
        });

        // Icon profil di header
        document.getElementById('profileBtn').addEventListener('click', function() {
            showProfilPage();
        });

        function setActiveNav(section) {
            // Reset all nav buttons
            document.getElementById('berandaBtn').classList.remove('active');
            document.getElementById('pesananBtn').classList.remove('active');
            document.getElementById('pengikutBtn').classList.remove('active');
            
            // Hide all containers
            document.getElementById('berandaContainer').classList.remove('active');
            document.getElementById('pesananContainer').classList.remove('active');
            document.getElementById('pengikutContainer').classList.remove('active');
            document.getElementById('profilContainer').classList.remove('active');
            document.getElementById('laporanContainer').classList.remove('active');
            
            // Set active nav and show container
            document.getElementById(section + 'Btn').classList.add('active');
            document.getElementById(section + 'Container').classList.add('active');
        }

        function showProfilPage() {
            closePanel('settingsPanel');
            // Hide all containers
            document.getElementById('berandaContainer').classList.remove('active');
            document.getElementById('pesananContainer').classList.remove('active');
            document.getElementById('pengikutContainer').classList.remove('active');
            document.getElementById('profilContainer').classList.remove('active');
            document.getElementById('laporanContainer').classList.remove('active');
            
            // Remove active from all nav buttons
            document.getElementById('berandaBtn').classList.remove('active');
            document.getElementById('pesananBtn').classList.remove('active');
            document.getElementById('pengikutBtn').classList.remove('active');
            
            // Show profile container
            document.getElementById('profilContainer').classList.add('active');
        }

        // Fungsi untuk tombol kembali di halaman profil
        function goToBeranda() {
            setActiveNav('beranda');
        }

        // ============= FUNGSI PRODUK =============
        function editProduct(productId) {
            window.location.href = 'edit_produk.php?id=' + productId;
        }

        function deleteProduct(productId) {
            if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                alert(`Produk dengan ID ${productId} berhasil dihapus!`);
            }
        }

        // ============= FUNGSI PESANAN =============
        function acceptOrder(orderId) {
            if (confirm('Terima pesanan ini?')) {
                alert(`Pesanan ${orderId} berhasil diterima! Status diubah menjadi Diproses.`);
            }
        }

        function rejectOrder(orderId) {
            if (confirm('Tolak pesanan ini?')) {
                alert(`Pesanan ${orderId} ditolak! Status diubah menjadi Dibatalkan.`);
            }
        }

        function completeOrder(orderId) {
            if (confirm('Tandai pesanan sebagai selesai?')) {
                alert(`Pesanan ${orderId} berhasil diselesaikan!`);
            }
        }

        // ============= FITUR CHAT =============
        
        // Inisialisasi chat list dengan style yang lebih baik
        function initChatList() {
            const chatList = document.getElementById('chatList');
            chatList.innerHTML = '';
            
            if (chatData.length === 0) {
                chatList.innerHTML = '<div style="padding: 20px; text-align: center; color: #888;">Belum ada percakapan</div>';
                return;
            }
            
            chatData.forEach(pelanggan => {
                const lastMessage = pelanggan.chats[pelanggan.chats.length - 1];
                const chatItem = document.createElement('div');
                chatItem.className = 'chat-user';
                chatItem.dataset.id = pelanggan.id;
                chatItem.onmouseover = () => chatItem.style.backgroundColor = '#f5f5f5';
                chatItem.onmouseout = () => chatItem.style.backgroundColor = 'transparent';
                chatItem.onclick = () => openChat(pelanggan.id, pelanggan.nama, pelanggan.avatar);
                
                // Generate warna avatar dari nama
                const avatarColor = getAvatarColor(pelanggan.nama);
                
                chatItem.innerHTML = `
                    <div class="user-avatar" style="background: ${avatarColor};">${pelanggan.avatar}</div>
                    <div class="user-info">
                        <div class="user-name">
                            <span>${pelanggan.nama}</span>
                            <span class="user-time">${pelanggan.last_active}</span>
                        </div>
                        <div class="user-last-message">
                            <span>${lastMessage.pesan.length > 30 ? lastMessage.pesan.substring(0, 30) + '...' : lastMessage.pesan}</span>
                            ${pelanggan.unread > 0 ? `<span class="user-unread">${pelanggan.unread}</span>` : ''}
                        </div>
                    </div>
                `;
                
                chatList.appendChild(chatItem);
            });
        }

        // Fungsi untuk membuka chat dengan pelanggan tertentu
        function openChat(userId, userName, userAvatar) {
            currentChatId = userId;
            
            // Update UI
            document.getElementById('emptyChat').style.display = 'none';
            document.getElementById('chatMain').style.display = 'flex';
            
            // Update header chat
            document.getElementById('currentUserName').textContent = userName;
            document.getElementById('currentUserAvatar').textContent = userAvatar;
            document.getElementById('currentUserAvatar').style.backgroundColor = getAvatarColor(userName);
            
            // Tampilkan status
            const statuses = ['Online', 'Aktif 5 menit lalu', 'Aktif 1 jam lalu'];
            document.getElementById('currentUserStatus').textContent = statuses[Math.floor(Math.random() * statuses.length)];
            
            // Tampilkan pesan
            loadMessages(userId);
            
            // Set active di sidebar
            document.querySelectorAll('.chat-user').forEach(item => {
                item.classList.remove('active');
                if (item.dataset.id == userId) {
                    item.classList.add('active');
                }
            });
            
            // Reset unread
            const user = chatData.find(p => p.id === userId);
            if (user && user.unread > 0) {
                user.unread = 0;
                updateChatBadge();
                initChatList(); // Refresh list
            }
            
            // Focus input
            setTimeout(() => {
                document.getElementById('chatInput').focus();
            }, 100);
            
            // Untuk mobile, sembunyikan sidebar
            if (window.innerWidth <= 768) {
                document.querySelector('.chat-sidebar').style.display = 'none';
                document.getElementById('backToList').style.display = 'flex';
            }
        }

        // Load pesan untuk pelanggan tertentu
        function loadMessages(userId) {
            const user = chatData.find(p => p.id === userId);
            const messagesDiv = document.getElementById('chatMessages');
            
            if (!user) {
                messagesDiv.innerHTML = '<div style="text-align: center; padding: 40px; color: #888;">Pelanggan tidak ditemukan</div>';
                return;
            }
            
            messagesDiv.innerHTML = '';
            
            user.chats.forEach(chat => {
                const messageDiv = document.createElement('div');
                const isSeller = chat.pengirim === 'seller';
                messageDiv.className = `message ${isSeller ? 'seller' : 'customer'}`;
                
                messageDiv.innerHTML = `
                    <div style="font-size: 14px; line-height: 1.4;">${chat.pesan}</div>
                    <div class="message-time">
                        ${chat.waktu} ${isSeller ? '<i class="fas fa-check" style="margin-left: 5px;"></i>' : ''}
                    </div>
                `;
                messagesDiv.appendChild(messageDiv);
            });
            
            // Scroll ke bawah
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        // Kirim pesan baru
        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            
            if (message && currentChatId) {
                const now = new Date();
                const timeString = now.getHours().toString().padStart(2, '0') + ':' + 
                                 now.getMinutes().toString().padStart(2, '0');
                
                // Tambahkan ke data
                const user = chatData.find(p => p.id === currentChatId);
                if (user) {
                    user.chats.push({
                        pesan: message,
                        pengirim: 'seller',
                        waktu: timeString
                    });
                    user.last_active = 'Baru saja';
                    
                    // Update UI
                    const messagesDiv = document.getElementById('chatMessages');
                    const messageDiv = document.createElement('div');
                    messageDiv.className = 'message seller';
                    
                    messageDiv.innerHTML = `
                        <div style="font-size: 14px; line-height: 1.4;">${message}</div>
                        <div class="message-time">
                            ${timeString} <i class="fas fa-check" style="margin-left: 5px;"></i>
                        </div>
                    `;
                    messagesDiv.appendChild(messageDiv);
                    
                    // Clear input
                    input.value = '';
                    
                    // Scroll ke bawah
                    messagesDiv.scrollTop = messagesDiv.scrollHeight;
                    
                    // Animate send button
                    const sendBtn = document.querySelector('.chat-send');
                    sendBtn.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        sendBtn.style.transform = 'scale(1)';
                    }, 200);
                    
                    // Simulasi balasan otomatis setelah 1.5 detik
                    setTimeout(() => {
                        const replies = [
                            "Terima kasih pesannya!",
                            "Pesan Anda sudah saya terima.",
                            "Baik, akan saya proses.",
                            "Ada yang bisa saya bantu lagi?",
                            "Pesanan sedang diproses.",
                            "Oke, terima kasih informasinya."
                        ];
                        const randomReply = replies[Math.floor(Math.random() * replies.length)];
                        
                        user.chats.push({
                            pesan: randomReply,
                            pengirim: 'customer',
                            waktu: timeString
                        });
                        
                        // Update UI
                        const replyDiv = document.createElement('div');
                        replyDiv.className = 'message customer';
                        
                        replyDiv.innerHTML = `
                            <div style="font-size: 14px; line-height: 1.4;">${randomReply}</div>
                            <div class="message-time">
                                ${timeString}
                            </div>
                        `;
                        messagesDiv.appendChild(replyDiv);
                        
                        // Scroll ke bawah
                        messagesDiv.scrollTop = messagesDiv.scrollHeight;
                        
                        // Update badge
                        updateChatBadge();
                        
                        // Update chat list untuk last message
                        initChatList();
                    }, 1500);
                }
            }
        }

        // Filter chat berdasarkan pencarian
        function filterChats() {
            const searchTerm = document.getElementById('chatSearch').value.toLowerCase();
            const chatUsers = document.querySelectorAll('.chat-user');
            
            chatUsers.forEach(user => {
                const userName = user.querySelector('.user-name span:first-child').textContent.toLowerCase();
                
                if (userName.includes(searchTerm)) {
                    user.style.display = 'flex';
                } else {
                    user.style.display = 'none';
                }
            });
        }

        // Handle enter key untuk chat input
        function handleChatInput(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        // Kembali ke list chat (mobile)
        document.getElementById('backToList').addEventListener('click', function() {
            document.querySelector('.chat-sidebar').style.display = 'block';
            document.getElementById('chatMain').style.display = 'none';
            document.getElementById('emptyChat').style.display = 'flex';
            this.style.display = 'none';
            
            // Reset active chat
            document.querySelectorAll('.chat-user').forEach(item => {
                item.classList.remove('active');
            });
        });

        // Update badge chat
        function updateChatBadge() {
            const badge = document.getElementById('chatBadge');
            const totalUnread = chatData.reduce((sum, user) => sum + user.unread, 0);
            badge.textContent = totalUnread;
            badge.style.display = totalUnread > 0 ? 'flex' : 'none';
        }

        // Fungsi untuk membuka chat dari halaman pengikut
        function openChatFromFollowers(userId, userName, avatarColor) {
            const user = chatData.find(p => p.id === userId);
            if (user) {
                openChat(userId, userName, user.avatar);
            } else {
                // Jika user tidak ada di data chat, buat data baru
                const newUser = {
                    id: userId,
                    nama: userName,
                    avatar: userName.substring(0, 2).toUpperCase(),
                    unread: 0,
                    last_active: 'Baru saja',
                    chats: [
                        {
                            pesan: `Halo ${userName.split(' ')[0]}, ada yang bisa saya bantu?`,
                            pengirim: 'seller',
                            waktu: new Date().getHours().toString().padStart(2, '0') + ':' + 
                                   new Date().getMinutes().toString().padStart(2, '0')
                        }
                    ]
                };
                chatData.unshift(newUser);
                initChatList();
                openChat(userId, userName, newUser.avatar);
            }
            openPanel('chatPanel');
        }

        // ============= PANEL FUNCTIONS =============
        function openPanel(panelId) {
            document.getElementById(panelId).classList.add('active');
            
            if (panelId === 'chatPanel') {
                initChatList();
                // Tampilkan empty state jika tidak ada chat aktif
                if (!currentChatId) {
                    document.getElementById('emptyChat').style.display = 'flex';
                    document.getElementById('chatMain').style.display = 'none';
                    document.getElementById('backToList').style.display = 'none';
                } else {
                    document.getElementById('emptyChat').style.display = 'none';
                    document.getElementById('chatMain').style.display = 'flex';
                }
            }
        }

        function closePanel(panelId) {
            document.getElementById(panelId).classList.remove('active');
            currentChatId = null;
        }

        // Event listeners untuk tombol di header
        document.getElementById('chatBtn').addEventListener('click', function() {
            openPanel('chatPanel');
        });

        document.getElementById('settingsBtn').addEventListener('click', function() {
            openPanel('settingsPanel');
        });

        // ============= FITUR PROFIL =============
        function editProfil() {
            window.location.href = 'edit_profil.php';
        }

        // ============= FITUR PENGATURAN =============
        function showLaporanPenjualan() {
            closePanel('settingsPanel');
            
            // Hide all containers and remove active from all nav buttons
            document.getElementById('berandaContainer').classList.remove('active');
            document.getElementById('pesananContainer').classList.remove('active');
            document.getElementById('pengikutContainer').classList.remove('active');
            document.getElementById('profilContainer').classList.remove('active');
            document.getElementById('laporanContainer').classList.remove('active');
            
            document.getElementById('berandaBtn').classList.remove('active');
            document.getElementById('pesananBtn').classList.remove('active');
            document.getElementById('pengikutBtn').classList.remove('active');
            
            // Show laporan container
            document.getElementById('laporanContainer').classList.add('active');
        }

        function toggleOrderNotifications(checked) {
            if (checked) {
                alert('Notifikasi pesanan diaktifkan');
            } else {
                alert('Notifikasi pesanan dinonaktifkan');
            }
        }

        function toggleChatNotifications(checked) {
            if (checked) {
                alert('Notifikasi chat diaktifkan');
            } else {
                alert('Notifikasi chat dinonaktifkan');
            }
        }

        function changePassword() {
            // Redirect ke halaman ganti password
            window.location.href = 'ganti_password.php';
        }

        function logout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                window.location.href = 'halaman_utama.php';
            }
        }

        // ============= FITUR LAPORAN PENJUALAN =============
        function changeChartPeriod(period) {
            const chartData = {
                'bulanan': {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    data: [12000000, 15000000, 12500000, 18000000, 20000000, 17500000]
                },
                'tahunan': {
                    labels: ['2022', '2023', '2024'],
                    data: [95000000, 120000000, 75000000]
                },
                'mingguan': {
                    labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                    data: [4000000, 5500000, 4800000, 5200000]
                }
            };
            
            const data = chartData[period] || chartData['bulanan'];
            const maxValue = Math.max(...data.data);
            
            let chartHTML = '';
            data.data.forEach((value, index) => {
                chartHTML += `
                    <div class="bar-group">
                        <div class="bar-value">Rp ${(value/1000000).toFixed(1)}jt</div>
                        <div class="bar" style="height: ${(value / maxValue) * 80}%;"></div>
                        <div class="bar-label">${data.labels[index]}</div>
                    </div>
                `;
            });
            
            document.getElementById('monthlyChart').innerHTML = chartHTML;
        }

        function exportLaporan() {
            alert('Laporan penjualan berhasil diexport dalam format PDF!\n\nFile akan diunduh otomatis.');
            setTimeout(() => {
                alert('Download selesai!');
            }, 1000);
        }

        // ============= HELPER FUNCTIONS =============
        function getAvatarColor(name) {
            const colors = [
                '#e91e63', '#4CAF50', '#2196F3', '#9C27B0', 
                '#FF9800', '#009688', '#3F51B5', '#FF5722'
            ];
            let sum = 0;
            for (let i = 0; i < name.length; i++) {
                sum += name.charCodeAt(i);
            }
            return colors[sum % colors.length];
        }

        // Inisialisasi
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi chat
            initChatList();
            
            // Set badge awal
            updateChatBadge();
            
            // Inisialisasi chart
            changeChartPeriod('bulanan');
            
            // Animasi untuk input chat
            const chatInput = document.getElementById('chatInput');
            chatInput.addEventListener('focus', function() {
                this.style.borderColor = '#e91e63';
                this.style.boxShadow = '0 0 0 3px rgba(233, 30, 99, 0.1)';
            });
            
            chatInput.addEventListener('blur', function() {
                this.style.borderColor = '#e0e0e0';
                this.style.boxShadow = 'none';
            });
            
            // Animasi untuk send button
            const sendBtn = document.querySelector('.chat-send');
            sendBtn.addEventListener('mouseover', function() {
                this.style.transform = 'scale(1.05)';
                this.style.boxShadow = '0 3px 10px rgba(233, 30, 99, 0.3)';
            });
            
            sendBtn.addEventListener('mouseout', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = 'none';
            });
            
            // Responsif untuk mobile
            function checkMobileView() {
                if (window.innerWidth <= 768) {
                    const backBtn = document.getElementById('backToList');
                    if (backBtn) {
                        backBtn.style.display = 'none';
                    }
                }
            }
            
            checkMobileView();
            window.addEventListener('resize', checkMobileView);
            
            // Simulasikan pesan chat baru setiap 60 detik
            setInterval(() => {
                if (Math.random() > 0.8 && chatData.length > 0) {
                    const randomUser = chatData[Math.floor(Math.random() * chatData.length)];
                    randomUser.unread = (randomUser.unread || 0) + 1;
                    updateChatBadge();
                    
                    // Update UI
                    initChatList();
                }
            }, 60000);
        });
    </script>
</body>
</html>