<?php
// 1. MEMULAI SESSION & KONEKSI DATABASE
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marina_food_court";

$koneksi = mysqli_connect($host, $user, $pass, $db);

// 2. DETEKSI AKUN LOGIN SECARA DINAMIS UNTUK NAMA SIDEBAR
$username_aktif = "";
if (isset($_SESSION['active_user'])) {
    $userSession = $_SESSION['active_user'];
    $username_aktif = isset($userSession['username']) ? $userSession['username'] : "";
} elseif (isset($_SESSION['username'])) {
    $username_aktif = $_SESSION['username'];
}

if (!empty($username_aktif) && $koneksi) {
    $query = "SELECT * FROM tb_pelanggan WHERE username = '$username_aktif' OR id_pelanggan = '$username_aktif' LIMIT 1";
    $hasil = mysqli_query($koneksi, $query);
    if ($hasil && mysqli_num_rows($hasil) > 0) {
        $db_user = mysqli_fetch_assoc($hasil);
        $nama_tampil = $db_user['nama_lengkap'];
    } else {
        $nama_tampil = $username_aktif;
    }
} else {
    $nama_tampil = "Nataliarje limbong"; // Fallback nama sesuai profil Anda
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.95)), 
                        url('baground.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
        }

        /* --- SIDEBAR NAVIGASI FLEXBOX (KONSISTEN DENGAN PROFIL) --- */
        aside {
            width: 280px;
            background: rgba(18, 18, 18, 0.75);
            backdrop-filter: blur(15px);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            padding: 40px 24px;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .user-greeting {
            margin-bottom: 35px;
        }

        .user-greeting p {
            font-size: 0.75rem;
            color: #ffb74d;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .user-greeting h3 {
            font-size: 1.4rem;
            font-weight: 700;
            text-transform: uppercase;
            word-wrap: break-word;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 18px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .sidebar-menu li.active a, .sidebar-menu a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar-menu li.active a {
            background: #d84315;
            box-shadow: 0 4px 15px rgba(216, 67, 21, 0.4);
        }

        /* Grup Tombol Keluar Terkunci Otomatis ke Paling Bawah */
        .sidebar-logout-group {
            margin-top: auto;
            padding-top: 20px;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 18px;
            color: #ef5350;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .logout-btn:hover {
            color: #ff1744;
        }

        /* --- AREA UTAMA KONTEN --- */
        main {
            margin-left: 280px;
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 25px;
            max-width: 1200px;
        }

        /* Banner Atas */
        .header-banner {
            height: 120px;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.6)), url('baground.jpeg') center center;
            background-size: cover;
            display: flex;
            align-items: center;
            padding-left: 35px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .header-banner h2 {
            font-size: 2.2rem;
            font-weight: 700;
        }

        /* Kartu Tentang Kami */
        .about-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            line-height: 1.6;
        }

        .about-card h3 {
            font-size: 1.5rem;
            color: #ffb74d;
            margin-bottom: 5px;
        }

        .about-card p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 1.05rem;
            text-align: justify;
        }

        /* Grid Jam Operasional & Kontak */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .info-box {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 30px;
        }

        .info-box h4 {
            font-size: 1.2rem;
            color: #ffb74d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-box ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-box li {
            display: flex;
            justify-content: space-between;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
        }

        .info-box li span.day {
            color: rgba(255, 255, 255, 0.4);
        }

        .info-box li span.time {
            font-weight: 600;
        }
    </style>
</head>
<body>

    <aside>
        <div class="user-greeting">
            <p>Hi, Selamat Datang</p>
            <h3><?php echo htmlspecialchars($nama_tampil); ?>!</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="pilihan.php"><i class="fa-solid fa-utensils"></i> Order Online</a></li>
            <li><a href="profil.php"><i class="fa-regular fa-user"></i> Profile</a></li>
            <li class="active"><a href="tentang_kami.php"><i class="fa-solid fa-circle-info"></i> Tentang Kami</a></li>
        </ul>
        <div class="sidebar-logout-group">
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </aside>

    <main>
        <div class="header-banner">
            <h2>Tentang Kami</h2>
        </div>

        <div class="about-card">
            <h3>Marina Food Court</h3>
            <p>
                Selamat datang di Marina Food Court, destinasi kuliner terbaik yang menghadirkan berbagai variasi hidangan cita rasa nusantara dan internasional dalam satu tempat yang nyaman dan modern. Kami berkomitmen untuk menyajikan makanan berkualitas tinggi yang diolah secara higienis oleh merchant-merchant pilihan kami.
            </p>
            <p>
                Melalui sistem pemesanan online terintegrasi ini, kami berharap dapat memberikan pengalaman kuliner yang lebih mudah, efisien, dan memuaskan bagi seluruh pelanggan setia Marina baik untuk layanan makan di tempat (Pesan Meja) maupun bawa pulang (Take Away).
            </p>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <h4><i class="fa-regular fa-clock"></i> Jam Operasional</h4>
                <ul>
                    <li><span class="day">Senin - Kamis</span> <span class="time">10:00 - 22:00 WIB</span></li>
                    <li><span class="day">Jumat</span> <span class="time">13:00 - 23:00 WIB</span></li>
                    <li><span class="day">Sabtu - Minggu</span> <span class="time">09:00 - 23:00 WIB</span></li>
                </ul>
            </div>

            <div class="info-box">
                <h4><i class="fa-solid fa-location-dot"></i> Kontak & Lokasi</h4>
                <ul style="gap: 15px;">
                    <li style="justify-content: flex-start; gap: 15px;">
                        <i class="fa-solid fa-map-location-dot" style="color: rgba(255,255,255,0.4); margin-top: 4px;"></i>
                        <span>Marina Food Court Jl. Mappanyompa, kelurahan Salekoe, Kecamatan Wara Timur, Kota Palopo, Sulawesi Selatan
                            
                        </span>
                    </li>
                    <li style="justify-content: flex-start; gap: 15px;">
                        <i class="fa-solid fa-phone" style="color: rgba(255,255,255,0.4);"></i>
                        <span>(021) 555-1234 / 0857-1234-5678</span>
                    </li>
                </ul>
            </div>
        </div>
    </main>

</body>
</html>