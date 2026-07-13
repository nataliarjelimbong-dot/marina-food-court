<?php
// 1. KONEKSI LANGSUNG KE DATABASE XAMPP (db_marina_food_court)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marina_food_court";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Jika database mati atau namanya salah, munculkan pesan error
if (!$koneksi) {
    die("<div style='color:red; background:white; padding:10px;'>Koneksi Database Gagal: " . mysqli_connect_error() . "</div>");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.75)), 
                        url('baground.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* --- NAVBAR --- */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-text {
            font-weight: 600;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        /* --- HERO SECTION --- */
        main {
            max-width: 800px;
            padding: 0 40px;
            margin: -40px auto 0 auto; 
            display: flex;
            flex-direction: column;
            align-items: center; 
            text-align: center;  
        }

        .welcome-tag {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #ffb74d; 
            margin-bottom: 10px;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.1;
        }

        .description {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #e0e0e0;
            margin-bottom: 40px;
            max-width: 650px;
            font-weight: 300;
            text-align: center; 
        }

        .highlight {
            color: #ffb74d;
            font-weight: 400;
        }

        /* --- BUTTONS (CTA) --- */
        .cta-container {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 18px 35px;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 200px;
            border: none;
        }

        .btn-subtext {
            font-size: 0.75rem;
            font-weight: 300;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            opacity: 0.8;
        }

        /* Tombol Pelanggan - Oranye */
        .btn-pelanggan {
            background-color: #d84315;
            color: #ffffff;
            box-shadow: 0 8px 24px rgba(216, 67, 21, 0.3);
        }

        .btn-pelanggan:hover {
            background-color: #ff5722;
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(255, 87, 34, 0.4);
        }

        /* Tombol Staff - Transparan Kaca */
        .btn-staff {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .btn-staff:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-3px);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* --- FOOTER --- */
        footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 40px;
            font-size: 0.85rem;
            color: #b0b0b0;
        }

        @media (max-width: 768px) {
            h1 { font-size: 2.8rem; }
            main { padding: 0 20px; margin-top: 20px; }
            header, footer { padding: 20px; }
            .cta-container { flex-direction: column; gap: 15px; }
            .btn { width: 100%; align-items: center; text-align: center; }
        }
    </style>
</head>
<body>

    <header>
        <div class="logo-container">
            <img src="logo.jpeg" alt="Logo" style="height: 40px; width: auto; object-fit: contain;">
            <span class="logo-text">Marina Food Court</span>
        </div>
    </header>

    <main>
        <p class="welcome-tag">Selamat Datang Di</p>
        <h1>Marina Food Court</h1>
        <p class="description">
            Nikmati ragam masakan terbaik dalam satu tempat. Pesan online, 
            reservasi meja, atau bawa pulang — <span class="highlight">semua jadi lebih mudah lewat satu aplikasi.</span>
        </p>
        
        <div class="cta-container">
    <button class="btn btn-pelanggan" onclick="location.href='login.php';">
        <span class="btn-subtext">Masuk Sebagai</span>
        Pelanggan
    </button>
    
    <button class="btn btn-staff" onclick="location.href='login_staff.php';">
        <span class="btn-subtext">Masuk Sebagai</span>
        Staff
    </button>
</div>
    </main>

    <footer>
        <p>&copy; 2026 Marina Food Court</p>
    </footer>

</body>
</html>