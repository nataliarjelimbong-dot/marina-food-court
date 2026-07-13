<?php
// 1. Tampilkan semua error agar mudah dilacak
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Hubungkan ke database
include 'koneksi.php';

if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

// --- PROSES HITUNG STATISTIK BAHAN BAKU ---
$total_bahan = 0;
$stok_menipis = 0;
$stok_aman = 0;

// Ambil semua data bahan baku
$tampil_bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku");

if ($tampil_bahan) {
    $total_bahan = mysqli_num_rows($tampil_bahan);
    
    // Iterasi ulang internal untuk menghitung jumlah kategori stok
    while ($row_stat = mysqli_fetch_assoc($tampil_bahan)) {
        $cek_stok = $row_stat['stok'] ?? 0;
        if ($cek_stok <= 5) {
            $stok_menipis++;
        } else {
            $stok_aman++;
        }
    }
    // Reset pointer agar data bisa dipakai lagi pada tabel di bawah
    mysqli_data_seek($tampil_bahan, 0);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Bahan Baku - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), url('baground.jpeg') no-repeat center center fixed;
            background-size: cover; color: #ffffff; min-height: 100vh; display: flex;
        }
        aside {
            width: 280px; background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); border-right: 1px solid rgba(255, 255, 255, 0.1); 
            display: flex; flex-direction: column; padding: 40px 24px; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100;
        }
        .brand-logo { margin-bottom: 40px; padding-bottom: 25px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); text-align: center; }
        .brand-logo p { font-size: 0.85rem; color: #ffb74d; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px; }
        .brand-logo h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; line-height: 1.2; }
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 16px; padding: 14px 18px; color: rgba(255, 255, 255, 0.65); text-decoration: none; border-radius: 12px; font-weight: 500; font-size: 0.95rem; }
        .sidebar-menu li.active a { color: #ffffff; background: #d84315; box-shadow: 0 4px 15px rgba(216, 67, 21, 0.3); }
        
        main { margin-left: 280px; flex: 1; padding: 40px; display: flex; flex-direction: column; gap: 30px; width: calc(100% - 280px); }
        .profile-header { display: flex; justify-content: space-between;  border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 25px; }
        .profile-header h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; }
        
        /* CSS 3 Kotak Statistik Baru */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
        .stat-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 20px; display: flex; flex-direction: column; gap: 5px; }
        .stat-card p { font-size: 0.85rem; color: rgba(255, 255, 255, 0.5); font-weight: 500; }
        .stat-card h3 { font-size: 1.8rem; font-weight: 700; }
        
        .table-container { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; padding: 24px; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        th { color: rgba(255, 255, 255, 0.5); font-weight: 500; padding: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        td { padding: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 0.85); }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-badge.low { background: rgba(244, 67, 54, 0.15); color: #ef5350; }
        .status-badge.good { background: rgba(76, 175, 80, 0.15); color: #81c784; }
        
        .btn-delete { color: #ef5350; cursor: pointer; background: none; border: none; font-size: 1.1rem; }
        .btn-delete:hover { color: #d32f2f; }

        @media (max-width: 1024px) {
            body { flex-direction: column; }
            aside { width: 100%; height: auto; position: relative; padding: 24px; border-right: none; }
            main { margin-left: 0; padding: 24px; width: 100%; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside>
        <div class="brand-logo">
            <p>Sistem Internal</p>
            <h3>MARINA FOOD COURT</h3>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard_admin.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li class="active"><a href="stok_bahan.php"><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</a></li>
            <li><a href="pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
            <li><a href="penjualan.php"><i class="fa-solid fa-cash-register"></i> Penjualan</a></li>
            <li><a href="laporan_usaha.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Usaha</a></li>
            <li><a href="feedback.php"><i class="fa-solid fa-comments"></i> Feedback</a></li>
            <li><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <li><a href="login.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <main>
        <div class="profile-header">
            <div>
                <h1>Stok Bahan Baku</h1>
                <p>Pantau dan kelola ketersediaan stok bahan makanan di dapur utama.</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <p>Total Bahan</p>
                <h3 style="color: #ffffff;"><?= $total_bahan; ?></h3>
            </div>
            <div class="stat-card">
                <p>Stok Menipis</p>
                <h3 style="color: #ef5350;"><?= $stok_menipis; ?></h3>
            </div>
            <div class="stat-card">
                <p>Stok Aman</p>
                <h3 style="color: #81c784;"><?= $stok_aman; ?></h3>
            </div>
        </div>

        <div class="table-container">
            <table id="tabelBahan">
                <thead>
                    <tr>
                        <th style="width: 80px; text-align: center;">No</th>
                        <th>Nama Bahan</th>
                        <th>Status Stok</th>
                        <th>Satuan</th>
                        <th>Terakhir Diperbarui</th>
                        <th style="width: 80px; text-align: center;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if ($tampil_bahan && mysqli_num_rows($tampil_bahan) > 0): 
                        while($row = mysqli_fetch_assoc($tampil_bahan)): 
                            $nilai_kolom = array_values($row);
                            $id_otomatis = $nilai_kolom[0];
                            
                            $stok = $row['stok'] ?? 0;
                            $badge_class = ($stok <= 5) ? 'low' : 'good';
                            $badge_status = ($stok <= 5) ? 'Menipis' : 'Aman';
                    ?>
                        <tr>
                            <td style="text-align: center;"><?= $no++; ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_bahan'] ?? 'Tidak Diketahui'); ?></strong></td>
                            <td><span class="status-badge <?= $badge_class; ?>"><?= $badge_status; ?> (<?= $stok; ?>)</span></td>
                            <td><?= htmlspecialchars($row['satuan'] ?? '-'); ?></td>
                            <td><?= htmlspecialchars($row['terakhir_diperbarui'] ?? '-'); ?></td>
                            <td style="text-align: center;">
                                <a href="stok_bahan.php?hapus=<?= $id_otomatis; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus bahan ini?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                </a>
                            </td>
                        </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: rgba(255,255,255,0.4);">Belum ada data stok bahan baku.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>