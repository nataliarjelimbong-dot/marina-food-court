<?php
// 1. MEMULAI SESSION & PROTEKSI HALAMAN
session_start();

// Jika belum login atau yang login bukan 'admin', tendang kembali ke halaman login_staff.php
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_staff.php");
    exit();
}

// 2. MENGAMBIL DATA STAFF AKTIF DARI SESSION
$staff = $_SESSION['active_staff'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), 
                        url('baground.jpeg') no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
        }

        /* --- SIDEBAR (SISI KIRI) --- */
        aside {
            width: 280px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            padding: 40px 24px;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 100;
        }

        .brand-logo {
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;

        }

        .brand-logo p {
            font-size: 0.85rem;
            color: #ffb74d;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
            text-align: center;

        }

        .brand-logo h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: 0.5px;
            text-align: center;

        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 14px 18px;
            color: rgba(255, 255, 255, 0.65);
            text-decoration: none;
            border-radius: 12px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .sidebar-menu li.active a, .sidebar-menu a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-menu li.active a {
            background: #d84315; /* Mengubah aksen warna ke Biru Staff agar serasi */
            box-shadow: 0 4px 15px rgba(30, 64, 175, 0.3);
        }

        .sidebar-menu a.logout-btn {
            margin-top: 30px;
            color: #ef5350;
        }
        
        .sidebar-menu a.logout-btn:hover {
            background: rgba(239, 83, 80, 0.1);
        }

main { margin-left: 280px; flex: 1; padding: 40px; display: flex; flex-direction: column; gap: 30px; width: calc(100% - 280px); }
        .profile-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 25px; }
        .profile-header h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 25px;
        }

        .welcome-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
        }

        .welcome-text p {
            color: rgba(255, 255, 255, 0.6);
            margin-top: 5px;
            font-size: 0.95rem;
        }

        /* Box Profil Kanan Atas Dinamis */
        .header-profile-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px 24px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(10px);
        }

        .header-profile-box i {
            color: #ffb74d;
            font-size: 1.2rem;
        }

        .header-profile-box span {
            font-weight: 600;
            font-size: 0.95rem;
        }

        .dashboard-content-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .main-banner-frame {
            width: 100%;
            max-width: 650px;
            height: 280px;
            background: linear-gradient(135deg, rgba(30, 64, 175, 0.2), rgba(255, 183, 77, 0.1)),
                        url('baground.jpeg') no-repeat center center;
            background-size: cover;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: inset 0 0 40px rgba(0,0,0,0.5);
        }

        .description-block {
            max-width: 600px;
        }

        .description-block p {
            font-size: 1.1rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.85);
            margin-bottom: 12px;
        }

        .description-block .highlight {
            color: #ffb74d;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside {
                width: 100%; height: auto; position: relative; padding: 24px;
                border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .brand-logo { margin-bottom: 20px; padding-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar-menu a { padding: 10px 14px; font-size: 0.85rem; }
            .sidebar-menu a.logout-btn { margin-top: 0; }
            main { margin-left: 0; padding: 24px; gap: 20px; }
            .dashboard-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .header-profile-box { width: 100%; justify-content: center; }
            .main-banner-frame { height: 180px; }
            .dashboard-content-card { padding: 20px; }
        }
    </style>
</head>
<body>

    <!-- --- SIDEBAR SISI KIRI --- -->
    <aside>
        <div class="brand-logo">
            <p>Sistem Internal</p>
            <h3>MARINA FOOD COURT</h3>
        </div>
        <ul class="sidebar-menu">
            <!-- Seluruh href dialihkan ke format ekstensi .php -->
            <li class="active"><a href="dashboard_admin.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="stok_bahan.php"><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</a></li>
            <li><a href="pembelian.php"><i class="fa-solid fa-basket-shopping"></i> Pembelian</a></li>
            <li><a href="penjualan.php"><i class="fa-solid fa-cash-register"></i> Penjualan</a></li>
            <li><a href="laporan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Usaha</a></li>
            <li><a href="feedback.php"><i class="fa-regular fa-comment-dots"></i> Feedback</a></li>
            <li><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <!-- Tombol Keluar diarahkan ke logout.php untuk menghapus memori login -->
            <li><a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <!-- --- AREA KONTEN UTAMA --- -->
    <main>
        <div class="dashboard-header">
            <div class="welcome-text">
                <h1>SELAMAT DATANG!</h1>
                <!-- Mengambil data nama_lengkap langsung dari database XAMPP secara otomatis -->
                <p>Halo <strong><?php echo htmlspecialchars($staff['nama_lengkap']); ?></strong>, siap mengelola operasional kuliner hari ini?</p>
            </div>
            
            <!-- Identitas Otoritas Tambahan di Kanan Atas -->
            <div class="header-profile-box">
                <i class="fa-solid fa-user-shield"></i>
                <span>Akses: <?php echo strtoupper($_SESSION['role']); ?></span>
            </div>
        </div>

        <div class="dashboard-content-card">
            <div class="main-banner-frame"></div>
            
            <div class="description-block">
                <p>Selamat datang di panel kendali utama <span class="highlight">Marina Food Court</span>.</p>
                <p>Melalui halaman ini, Anda dapat memantau pergerakan logistik bahan makanan, memproses transaksi penjualan kasir, hingga mengevaluasi grafik perkembangan usaha secara real-time.</p>
                <p style="font-size: 0.9rem; color: rgba(255,255,255,0.5); margin-top: 15px;">Gunakan bilah navigasi di sebelah kiri untuk berpindah menu kerja.</p>
            </div>
        </div>
    </main>

</body>
</html>