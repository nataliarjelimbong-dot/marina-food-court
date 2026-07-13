<?php
include 'koneksi.php';

// 1. Hitung Statistik Feedback secara Dinamis dari Database
$total_q    = $conn->query("SELECT COUNT(*) as total, AVG(rating) as rata_rata FROM feedback");
$total_data = $total_q->fetch_assoc();
$total_feedback = $total_data['total'] ?? 0;
$rating_rata_rata = round($total_data['rata_rata'] ?? 0, 1);

$positif_q  = $conn->query("SELECT COUNT(*) as jml FROM feedback WHERE rating >= 4");
$jml_positif = $positif_q->fetch_assoc()['jml'] ?? 0;

$netral_q   = $conn->query("SELECT COUNT(*) as jml FROM feedback WHERE rating = 3");
$jml_netral = $netral_q->fetch_assoc()['jml'] ?? 0;

$negatif_q  = $conn->query("SELECT COUNT(*) as jml FROM feedback WHERE rating <= 2");
$jml_negatif = $negatif_q->fetch_assoc()['jml'] ?? 0;

// 2. Logika Filter Rating
$filter = isset($_GET['rating_filter']) ? $_GET['rating_filter'] : 'all';
if ($filter == 'positif') {
    $sql_list = "SELECT * FROM feedback WHERE rating >= 4 ORDER BY tanggal DESC";
} elseif ($filter == 'negatif') {
    $sql_list = "SELECT * FROM feedback WHERE rating <= 3 ORDER BY tanggal DESC";
} else {
    $sql_list = "SELECT * FROM feedback ORDER BY tanggal DESC";
}
$list_feedback = $conn->query($sql_list);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Pelanggan - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700&family=Playfair+Display:wght=600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), url('baground.jpeg') no-repeat center center fixed;
            background-size: cover; color: #ffffff; min-height: 100vh; display: flex;
        }

        /* --- SIDEBAR --- */
        aside {
            width: 280px; background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1); display: flex; flex-direction: column; padding: 40px 24px; position: fixed; height: 100vh; left: 0; top: 0; z-index: 100;
        }
        .brand-logo { margin-bottom: 40px; padding-bottom: 25px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);            text-align: center;
 }
        .brand-logo p { font-size: 0.85rem; color: #ffb74d; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px;             text-align: center;
}
        .brand-logo h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; line-height: 1.2; letter-spacing: 0.5px;             text-align: center;
}
        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 16px; padding: 14px 18px; color: rgba(255, 255, 255, 0.65); text-decoration: none; border-radius: 12px; font-weight: 500; font-size: 0.95rem; transition: all 0.3s ease; }
        .sidebar-menu li.active a, .sidebar-menu a:hover { color: #ffffff; background: rgba(255, 255, 255, 0.08); }
        .sidebar-menu li.active a { background: #d84315; box-shadow: 0 4px 15px rgba(216, 67, 21, 0.3); }
        .sidebar-menu a.logout-btn { margin-top: 30px; color: #ef5350; }
        .sidebar-menu a.logout-btn:hover { background: rgba(239, 83, 80, 0.1); }

        /* --- KONTEN UTAMA --- */
        main { margin-left: 280px; flex: 1; padding: 40px; display: flex; flex-direction: column; gap: 30px; }
        .profile-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 25px; }
        .profile-header h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; }
        .header-profile-box { background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); padding: 12px 24px; border-radius: 14px; display: flex; align-items: center; gap: 12px; backdrop-filter: blur(10px); }
        .header-profile-box i { color: #ffb74d; font-size: 1.2rem; }

        /* --- GRID STATISTIK FEEDBACK --- */
        .feedback-stats-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 15px; }
        .stat-box { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 20px 15px; text-align: center; backdrop-filter: blur(10px); }
        .stat-box p { font-size: 0.8rem; color: rgba(255, 255, 255, 0.5); margin-bottom: 6px; font-weight: 500; }
        .stat-box h3 { font-size: 1.8rem; font-weight: 700; }
        .rating-star { color: #ffb74d; font-size: 0.9rem; margin-top: 4px; }

        /* --- FILTER CONTROLS --- */
        .filter-row { display: flex; justify-content: center; align-items: center; margin: 10px 0; }
        select.filter-select {
            padding: 12px 24px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; color: white; outline: none; cursor: pointer; font-weight: 500; min-width: 250px; text-align: center; text-align-last: center;
        }
        select.filter-select option { background: #1a1a1a; color: white; }

        /* --- LIST KOMENTAR/FEEDBACK --- */
        .feedback-list { display: flex; flex-direction: column; gap: 15px; }
        .feedback-card {
            background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 24px; display: flex; justify-content: space-between; align-items: flex-start; backdrop-filter: blur(10px); transition: 0.3s;
        }
        .feedback-card:hover { border-color: rgba(255, 183, 77, 0.3); }
        .client-info { display: flex; gap: 16px; align-items: center; }
        .avatar-initial {
            width: 48px; height: 48px; border-radius: 50%; background: #d84315; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; color: white;
        }
        .client-meta h4 { font-size: 1rem; margin-bottom: 4px; }
        .client-meta p { font-size: 0.85rem; color: rgba(255,255,255,0.4); }
        .rating-display { color: #ffb74d; margin-bottom: 8px; font-size: 0.9rem; }
        .comment-text { font-size: 0.95rem; color: rgba(255,255,255,0.8); line-height: 1.5; max-width: 600px; }
        .source-tag { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside { width: 100%; height: auto; position: relative; padding: 24px; border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
            .brand-logo { margin-bottom: 20px; padding-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar-menu a { padding: 10px 14px; font-size: 0.85rem; }
            main { margin-left: 0; padding: 24px; }
            .feedback-stats-grid { grid-template-columns: repeat(2, 1fr); }
            .feedback-card { flex-direction: column; gap: 15px; }
            select.filter-select { width: 100%; }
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
            <li><a href="dashboard.php"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="stok_bahan.php"><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</a></li>
            <li><a href="pembelian.php"><i class="fa-solid fa-basket-shopping"></i> Pembelian</a></li>
            <li><a href="penjualan.php"><i class="fa-solid fa-cash-register"></i> Penjualan</a></li>
            <li><a href="laporan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Usaha</a></li>
            <li class="active"><a href="feedback.php"><i class="fa-regular fa-comment-dots"></i> Feedback</a></li>
            <li><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <li><a href="login.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <main>
        <div class="profile-header">
            <h1>FEEDBACK PELANGGAN</h1>
            <div class="header-profile-box">
                <i class="fa-solid fa-user-gear"></i>
                <span id="header-role-text">STAFF OPERASIONAL</span>
            </div>
        </div>

        <div class="feedback-stats-grid">
            <div class="stat-box">
                <p>Rata-rata Rating</p>
                <h3><?= $rating_rata_rata ?> <span style="font-size: 1rem; color: rgba(255,255,255,0.4)">/5</span></h3>
                <div class="rating-star">
                    <?php
                    $full_stars = floor($rating_rata_rata);
                    $has_half = ($rating_rata_rata - $full_stars) >= 0.5;
                    for($i=1; $i<=5; $i++) {
                        if($i <= $full_stars) echo '<i class="fa-solid fa-star"></i>';
                        elseif($i == $full_stars+1 && $has_half) echo '<i class="fa-solid fa-star-half-stroke"></i>';
                        else echo '<i class="fa-regular fa-star"></i>';
                    }
                    ?>
                </div>
            </div>
            <div class="stat-box">
                <p>Total Feedback</p>
                <h3><?= $total_feedback ?></h3>
            </div>
            <div class="stat-box" style="border-color: rgba(76, 175, 80, 0.2)">
                <p style="color: #81c784;">Feedback Positif</p>
                <h3 style="color: #81c784;"><?= $jml_positif ?></h3>
            </div>
            <div class="stat-box" style="border-color: rgba(255, 183, 77, 0.2)">
                <p style="color: #ffb74d;">Feedback Netral</p>
                <h3 style="color: #ffb74d;"><?= $jml_netral ?></h3>
            </div>
            <div class="stat-box" style="border-color: rgba(239, 83, 80, 0.2)">
                <p style="color: #ef5350;">Feedback Negatif</p>
                <h3 style="color: #ef5350;"><?= $jml_negatif ?></h3>
            </div>
        </div>

        <div class="filter-row">
            <form method="GET" action="feedback.php" id="filterForm">
                <select class="filter-select" name="rating_filter" onchange="document.getElementById('filterForm').submit();">
                    <option value="all" <?= $filter == 'all' ? 'selected' : '' ?>>Semua Rating</option>
                    <option value="positif" <?= $filter == 'positif' ? 'selected' : '' ?>>Rating Positif (Bintang 4-5)</option>
                    <option value="negatif" <?= $filter == 'negatif' ? 'selected' : '' ?>>Rating Negatif (Bintang 1-3)</option>
                </select>
            </form>
        </div>

        <div class="feedback-list">
            <?php
            if ($list_feedback->num_rows > 0) {
                while($row = $list_feedback->fetch_assoc()) {
                    // Ambil inisial nama untuk avatar
                    $inisial = strtoupper(substr($row['nama_pelanggan'], 0, 2));
                    
                    // Logika warna acak untuk avatar biar estetik
                    $colors = ['#0288d1', '#388e3c', '#d84315', '#7b1fa2', '#f57c00'];
                    $random_color = $colors[array_rand($colors)];
                    ?>
                    <div class="feedback-card">
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <div class="client-info">
                                <div class="avatar-initial" style="background-color: <?= $random_color ?>;"><?= $inisial ?></div>
                                <div class="client-meta">
                                    <h4><?= htmlspecialchars($row['nama_pelanggan']) ?></h4>
                                    <p><?= $row['no_transaksi'] ?> • <?= date('d M Y H:i', strtotime($row['tanggal'])) ?></p>
                                </div>
                            </div>
                            <div class="rating-display">
                                <?php
                                for($i=1; $i<=5; $i++) {
                                    echo ($i <= $row['rating']) ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>';
                                }
                                ?>
                            </div>
                            <p class="comment-text">"<?= htmlspecialchars($row['komentar']) ?>"</p>
                        </div>
                        <span class="source-tag" style="background: rgba(3, 169, 244, 0.15); color: #64b5f6;"><?= htmlspecialchars($row['sumber']) ?></span>
                    </div>
                    <?php 
                }
            } else {
                echo "<p style='text-align:center; color:rgba(255,255,255,0.4); margin-top:20px;'>Belum ada data feedback untuk filter ini.</p>";
            }
            ?>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const dataSession = localStorage.getItem('active_user');
            if (dataSession) {
                const user = JSON.parse(dataSession);
                const headerText = document.getElementById("header-role-text");
                if (headerText) {
                    headerText.innerText = (user.posisi || "Staff Operasional").toUpperCase();
                }
            }
        });

        document.querySelector(".logout-btn").addEventListener("click", function() {
            localStorage.removeItem('active_user');
        });
    </script>
</body>
</html>