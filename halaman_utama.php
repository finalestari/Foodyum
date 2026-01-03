<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodYum - Halaman Utama</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            /* Fallback warna dulu */
            background-color: #fff5f7;
            
            /* Coba load gambar */
            background-image: url('umkm.jpg');
            background-repeat: no-repeat;
            background-position: center center;
            background-attachment: fixed;
            background-size: cover;
            
            /* Overlay di atas gambar */
            position: relative;
            min-height: 100vh;
            color: #333;
            display: flex;
            flex-direction: column;
        }

        /* Overlay untuk membuat teks terbaca */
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

        /* Header Styles */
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
            justify-content: center; /* Logo ditengah */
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

        .nav-links {
            display: none; /* Sembunyikan navigasi di header */
        }

        .auth-buttons {
            position: absolute;
            right: 0;
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
            cursor: pointer;
            border: none;
            backdrop-filter: blur(5px);
        }

        /* Tombol Daftar - Transparan dengan border pink */
        .btn-primary {
            background-color: rgba(255, 255, 255, 0.9);
            color: #e91e63;
            border: 2px solid #e91e63;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #e91e63 0%, #ff4081 100%);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(233, 30, 99, 0.3);
        }

        /* Tombol Masuk - Transparan dengan border pink */
        .btn-outline {
            background-color: rgba(255, 255, 255, 0.9);
            color: #e91e63;
            border: 2px solid #e91e63;
        }

        .btn-outline:hover {
            background-color: #e91e63;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.2);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 0 80px 0;
            position: relative;
            z-index: 1;
        }

        .hero-section {
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 204, 213, 0.3);
        }

        .hero-title {
            font-size: 48px;
            color: #333;
            margin-bottom: 25px;
            line-height: 1.2;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }

        .hero-subtitle {
            font-size: 20px;
            color: #666;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        .highlight {
            color: #e91e63;
            position: relative;
            display: inline-block;
        }

        .highlight:after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background-color: rgba(233, 30, 99, 0.15);
            z-index: -1;
            border-radius: 4px;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .cta-button {
            padding: 16px 40px;
            font-size: 18px;
            min-width: 200px;
            border-radius: 50px;
            background-color: rgba(255, 255, 255, 0.95);
        }

        /* Footer Styles - lebih pendek */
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

        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
            }
            
            .auth-buttons {
                position: static;
                margin-top: 15px;
                justify-content: center;
                width: 100%;
            }
            
            .hero-title {
                font-size: 36px;
                padding: 0 15px;
            }
            
            .hero-subtitle {
                font-size: 18px;
                padding: 0 20px;
            }
            
            .cta-buttons {
                flex-direction: column;
                align-items: center;
                padding: 0 20px;
            }
            
            .cta-button {
                width: 100%;
                max-width: 300px;
            }
            
            .hero-section {
                padding: 30px 20px;
                margin: 0 15px;
            }
            
            footer {
                padding: 25px 0; /* Footer lebih pendek di mobile */
            }
        }

        @media (max-width: 480px) {
            body {
                background-attachment: scroll;
            }
            
            .auth-buttons {
                flex-direction: column;
                width: 100%;
                max-width: 250px;
            }
            
            .btn {
                width: 100%;
            }
            
            .hero-title {
                font-size: 30px;
            }
            
            .footer-text {
                font-size: 14px;
                padding: 0 15px;
            }
            
            .footer-logo {
                font-size: 22px;
            }
            
            .hero-section {
                padding: 25px 15px;
                margin: 0 10px;
            }
        }

        /* Animasi untuk background */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .hero-section {
            animation: fadeIn 1s ease-out;
        }
    </style>
</head>
<body>
    <!-- Header dengan logo ditengah -->
    <header>
        <div class="container header-container">
            <a href="halaman_utama.php" class="logo">Food<span>Yum</span></a>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <section class="hero-section">
                <h1 class="hero-title">Nikmati Pengalaman <span class="highlight">Jajanan Terbaik</span> dengan FoodYum</h1>
                <p class="hero-subtitle">Temukan berbagai pilihan makanan lezat dari UMKM terpercaya di kota Anda. Pesan online dan nikmati kemudahan pengiriman bisa langsung ke pintu Anda.</p>
                
                <div class="cta-buttons">
                    <a href="akun_penjual.php" class="btn btn-primary cta-button">Daftar Sekarang</a>
                    <a href="masuk.php" class="btn btn-outline cta-button">Masuk</a>
                </div>
            </section>
        </div>
    </main>
    
    <!-- Footer yang lebih pendek -->
    <footer>
        <div class="container footer-content">
            <p class="footer-text">Platform pemesanan makanan online terpercaya dengan berbagai pilihan restoran.</p>
            <p class="copyright">© 2024 FoodYum. Semua hak dilindungi.</p>
        </div>
    </footer>
    
    <script>
        // Script untuk efek interaktif
        document.addEventListener('DOMContentLoaded', function() {
            // Efek hover tombol
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                    this.style.boxShadow = '0 8px 20px rgba(233, 30, 99, 0.2)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'none';
                });
            });
            
            // Efek scroll header
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 50) {
                    header.style.boxShadow = '0 5px 20px rgba(233, 30, 99, 0.15)';
                    header.style.padding = '15px 0';
                    header.style.backgroundColor = 'rgba(255, 255, 255, 0.98)';
                } else {
                    header.style.boxShadow = '0 5px 20px rgba(233, 30, 99, 0.1)';
                    header.style.padding = '20px 0';
                    header.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
                }
            });
            
            // Efek parallax sederhana untuk background
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const background = document.querySelector('body');
                background.style.backgroundPosition = 'center ' + (scrolled * 0.5) + 'px';
            });
        });
    </script>
</body>
</html>