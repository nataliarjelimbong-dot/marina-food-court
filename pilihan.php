<?php
// 1. MEMULAI SESSION UTK MENANGKAP DATA LOGIN
session_start();

// 2. CEK APAKAH USER SUDAH LOGIN, JIKA BELUM DIALIHKAN KE LOGIN
if (!isset($_SESSION['active_user'])) {
    header("Location: login.php");
    exit();
}

// 3. MENGAMBIL DATA USER DARI SESSION DATABASE
$user_aktif = $_SESSION['active_user'];

/**
 * PENTING: Menyesuaikan dengan nama kolom di database Anda (Gambar 10).
 * Di database Anda, kolomnya bernama 'nama_lengkap', bukan 'nama'.
 * Kita gunakan null coalescing (??) agar aman jika salah satu kolom kosong.
 */
$nama_user = $user_aktif['nama_lengkap'] ?? ($user_aktif['nama'] ?? $user_aktif['username']);
$role_user = $user_aktif['role'] ?? 'Pelanggan';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilihan Layanan - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- UTAMA & BASE LAYOUT --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), 
                        url('baground.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            padding-bottom: 100px; /* Tambahan space agar menu bawah tidak tertutup keranjang */
        }

        /* --- SIDEBAR NAVIGASI --- */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.02);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 10;
        }
        .user-profile {
            text-align: center;
            padding-left: 10px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            margin-bottom: 30px;
        }
        .user-profile i { 
            font-size: 2.8rem; 
            color: #ffb74d; 
            margin-bottom: 15px; 
            display: block;
        }
        .user-profile h3 { 
            font-size: 1.2rem; 
            font-weight: 600; 
            color: #ffffff;
        }
        .user-profile p { 
            font-size: 0.85rem; 
            color: rgba(255, 255, 255, 0.4); 
            margin-top: 4px; 
            text-transform: capitalize;
        }
        
        .nav-menu { display: flex; flex-direction: column; gap: 8px; flex-grow: 1; }
        .nav-item {
            display: flex; 
            align-items: center; 
            gap: 15px; 
            padding: 14px 16px;
            color: rgba(255, 255, 255, 0.6); 
            text-decoration: none; 
            border-radius: 12px;
            font-size: 0.95rem; 
            font-weight: 500; 
            transition: all 0.3s ease;
        }
        .nav-item:hover {
            color: #ffb74d;
            background: rgba(255, 255, 255, 0.03);
        }
        .nav-item.active { 
            background: rgba(216, 67, 21, 0.1); 
            color: #ff9100; 
            font-weight: 600;
        }
        .nav-item.logout { 
            color: #ef5350; 
            margin-top: auto; 
        }
        .nav-item.logout:hover { 
            background: rgba(239, 83, 80, 0.08); 
            color: #f44336; 
        }

        /* --- AREA KONTEN UTAMA --- */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Wadah Pilihan */
        .option-container {
            text-align: center;
            max-width: 900px;
            width: 100%;
        }

        .option-container h1 {
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
            color: #ffffff;
        }

        .option-container p.subtitle {
            color: rgba(255, 255, 255, 0.4);
            font-size: 1.05rem;
            margin-bottom: 50px;
        }

        /* Grid Kotak Pilihan */
        .grid-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            width: 100%;
        }

        /* Desain Kartu Menu Pilihan (Sesuai Gambar 11) */
        .option-card {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 28px;
            padding: 50px 40px;
            cursor: pointer;
            backdrop-filter: blur(12px);
            transition: transform 0.4s cubic-bezier(0.165, 0.84, 0.44, 1), 
                        border-color 0.4s ease, 
                        box-shadow 0.4s ease, 
                        background 0.4s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 20px;
        }

        .option-card i {
            font-size: 3.8rem;
            color: #ff9100;
            transition: all 0.4s ease;
        }

        .option-card h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ffffff;
            margin-top: 5px;
        }

        .option-card p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.45);
            line-height: 1.6;
            padding: 0 10px;
        }

        /* Efek Hover Sorot Emas/Orange Lembut */
        .option-card:hover {
            transform: translateY(-8px);
            border-color: #ff9100;
            background: rgba(255, 145, 0, 0.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 30px rgba(255, 145, 0, 0.05);
        }
        
        .option-card:hover i {
            transform: scale(1.08);
            color: #ffb74d;
        }

        /* Tombol Back Panah Kiri */
        .back-btn {
            position: absolute; 
            left: 300px; 
            top: 40px; 
            color: #ff9100;; 
            font-size: 1.4rem; 
            text-decoration: none;
            transition: color 0.3s;
        }
        .back-btn:hover {
            color: #ff9100;
        }

        /* Responsive untuk Layar Kecil/Tablet */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; padding: 20px; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.05); }
            .main-content { margin-left: 0; padding: 40px 20px; }
            .grid-options { grid-template-columns: 1fr; }
            .back-btn { left: 20px; top: 120px; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="user-profile">
            <i class="fa-solid fa-circle-user"></i>
            <h3>Hi, <?php echo htmlspecialchars($nama_user); ?>!</h3>
            <p><?php echo htmlspecialchars($role_user); ?> Setia Marina</p>
        </div>
        
        <div class="nav-menu">
            <a href="#" class="nav-item active"><i class="fa-solid fa-utensils"></i> Order Online</a>
            <a href="profil.php" class="nav-item"><i class="fa-regular fa-user"></i> Profile</a>
            <a href="tentang_kami.php" class="nav-item"><i class="fa-regular fa-circle-question"></i> Tentang Kami</a>
            <a href="logout.php" class="nav-item logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <a href="login.php" class="back-btn">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        
        <div class="option-container">
            <h1>Bagaimana Anda Ingin Menikmati Hidangan?</h1>
            <p class="subtitle">Pilih metode layanan hidangan terbaik dari Marina Food Court</p>
            
            <div class="grid-options">
                
                <div class="option-card" onclick="location.href='pesan-meja.php'">
                    <i class="fa-solid fa-chair"></i>
                    <h2>Pesan Meja</h2>
                    <p>Pilih dan pesan posisi meja favorit Anda di area premium sebelum melakukan pesanan hidangan makanan.</p>
                </div>

                <div class="option-card" onclick="location.href='menu.php'">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <h2>Take Away</h2>
                    <p>Lewati pemesanan meja. Klik di sini untuk langsung memilih hidangan lezat dan bawa pulang ke rumah Anda.</p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>