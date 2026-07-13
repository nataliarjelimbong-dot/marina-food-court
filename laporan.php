<?php
// 1. Koneksi Database
include 'koneksi.php';
if (!isset($conn) && isset($koneksi)) { $conn = $koneksi; }

// Ambang batas stok kritis (tabel bahan_baku tidak punya kolom stok_minimum,
// jadi kita pakai angka tetap di sini. Ubah sesuai kebutuhan.)
$batas_stok_kritis = 5;

// --- PROSES AMBIL DATA ---

// Total Penjualan (dari tabel orders, kolom total_bayar)
$total_penjualan = 0;
$q_jual = $conn->query("SELECT SUM(total_bayar) as total FROM orders");
if ($q_jual) { $total_penjualan = $q_jual->fetch_assoc()['total'] ?? 0; }

// Total Pembelian Bahan
$total_pembelian = 0;
$q_beli = $conn->query("SELECT SUM(total_biaya) as total FROM pembelian_bahan");
if ($q_beli) { $total_pembelian = $q_beli->fetch_assoc()['total'] ?? 0; }

// Jumlah jenis bahan baku
$stok_bahan = 0;
$q_stok_count = $conn->query("SELECT COUNT(*) as total FROM bahan_baku");
if ($q_stok_count) { $stok_bahan = $q_stok_count->fetch_assoc()['total'] ?? 0; }

$laba_bersih = $total_penjualan - $total_pembelian;

// Rata-rata rating feedback
$rata_rating = 0;
$q_rating = $conn->query("SELECT AVG(rating) as rata FROM feedback");
if ($q_rating) { $rata_rating = round($q_rating->fetch_assoc()['rata'] ?? 0, 1); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Usaha - Marina Food Court</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background: linear-gradient(rgba(18, 18, 20, 0.85), rgba(18, 18, 20, 0.85)), url('baground.jpeg') no-repeat center center fixed;
            background-size: cover; color: #ffffff; min-height: 100vh; display: flex;
        }

        /* SIDEBAR */
        aside {
            width: 260px; background: rgba(24, 24, 28, 0.6); backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.05); padding: 40px 20px;
            position: fixed; height: 100vh;
        }

        /* LOGO TENGAH */
        .brand-logo { margin-bottom: 40px; text-align: center; }
        .brand-logo p { font-size: 0.7rem; color: #ffb74d; text-transform: uppercase; letter-spacing: 2px; }
        .brand-logo h3 { font-family: 'Playfair Display', serif; font-size: 1.4rem; margin-top: 5px; }

        .sidebar-menu { list-style: none; display: flex; flex-direction: column; gap: 10px; }
        .sidebar-menu a { display: flex; align-items: center; gap: 15px; padding: 12px 15px; color: #aaa; text-decoration: none; border-radius: 10px; font-weight: 600; transition: 0.3s; }
        .sidebar-menu li.active a { background: #e34a19; color: #fff; }
        .sidebar-menu a:hover { background: rgba(255,255,255,0.05); color: #fff; }

        /* MAIN CONTENT - AGAR KE TENGAH */
        main {
            margin-left: 260px; padding: 40px; flex: 1;
            max-width: calc(100% - 260px);
            box-sizing: border-box;
        }

        .page-title { margin-bottom: 30px; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); padding: 20px; border-radius: 15px; border: 1px solid rgba(255,255,255,0.05); }

        .table-box {
            background: rgba(24, 24, 28, 0.65); backdrop-filter: blur(10px); border-radius: 15px;
            overflow-x: auto; margin-bottom: 30px; padding: 10px;
        }
        .report-table { width: 100%; border-collapse: collapse; }
        .report-table th { color: #888; font-size: 0.8rem; padding: 15px; text-align: left; }
        .report-table td { padding: 15px; border-top: 1px solid rgba(255,255,255,0.05); }
        .empty-row td { color: #666; text-align: center; padding: 25px; font-style: italic; }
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
            <li><a href="stok_bahan.php"><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</a></li>
            <li><a href="pembelian.php"><i class="fa-solid fa-basket-shopping"></i> Pembelian</a></li>
            <li><a href="penjualan.php"><i class="fa-solid fa-cash-register"></i> Penjualan</a></li>
            <li class="active"><a href="laporan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Usaha</a></li>
            <li><a href="feedback.php"><i class="fa-regular fa-comment-dots"></i> Feedback</a></li>
            <li><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <li><a href="login.php"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <main>
        <div class="page-title">
            <h2>Laporan Usaha</h2>
            <p style="color: #888;">Rekap aktivitas usaha Marina Food Court</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <p><i class="fa-solid fa-arrow-up" style="color:#4caf50;"></i> Penjualan</p>
                <h2>Rp <?= number_format($total_penjualan, 0, ',', '.') ?></h2>
            </div>
            <div class="stat-card">
                <p><i class="fa-solid fa-arrow-down" style="color:#f44336;"></i> Pembelian</p>
                <h2>Rp <?= number_format($total_pembelian, 0, ',', '.') ?></h2>
            </div>
            <div class="stat-card">
                <p><i class="fa-solid fa-box" style="color:#ff9800;"></i> Stok</p>
                <h2><?= $stok_bahan ?> Jenis</h2>
            </div>
            <div class="stat-card">
                <p><i class="fa-solid fa-wallet" style="color:#2196f3;"></i> Laba</p>
                <h2>Rp <?= number_format($laba_bersih, 0, ',', '.') ?></h2>
            </div>
        </div>

        <div class="rekap-container" style="display: flex; flex-direction: column; gap: 30px; margin-top: 20px;">

            <!-- REKAP PENJUALAN (dari tabel orders) -->
            <div class="table-box">
                <div class="rekap-header" style="padding: 20px;">
                    <h3><i class="fa-solid fa-cash-register"></i> Rekap Penjualan Terakhir</h3>
                </div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>No. Order</th>
                            <th>Tipe / Meja</th>
                            <th>Total</th>
                            <th>Metode Bayar</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_jual = $conn->query("SELECT * FROM orders ORDER BY id_order DESC LIMIT 5");
                        if ($q_jual && $q_jual->num_rows > 0) {
                            while ($row = $q_jual->fetch_assoc()) {
                                $tipe = htmlspecialchars($row['tipe_pesanan'] ?? '-');
                                $meja = !empty($row['nomor_meja']) ? " (Meja " . htmlspecialchars($row['nomor_meja']) . ")" : "";
                                $status = strtolower($row['status_pembayaran'] ?? '');
                                $status_color = ($status === 'sudah bayar' || $status === 'lunas') ? '#4caf50' : '#f44336';
                                $tanggal = $row['tanggal_transaksi'] ?? $row['tanggal'] ?? '-';
                                echo "<tr>
                                        <td>#{$row['id_order']}</td>
                                        <td>{$tipe}{$meja}</td>
                                        <td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>
                                        <td>" . htmlspecialchars($row['Metode_pembayaran'] ?? '-') . "</td>
                                        <td><span style='color:{$status_color};'>" . htmlspecialchars($row['status_pembayaran'] ?? '-') . "</span></td>
                                        <td>{$tanggal}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr class='empty-row'><td colspan='6'>Belum ada data penjualan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- REKAP PEMBELIAN BAHAN (JOIN ke supplier) -->
            <div class="table-box">
                <div class="rekap-header" style="padding: 20px;">
                    <h3><i class="fa-solid fa-basket-shopping"></i> Rekap Pembelian Bahan</h3>
                </div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>ID Pembelian</th>
                            <th>Supplier</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_beli = $conn->query("
                            SELECT pb.id_pembelian, pb.total_biaya, s.nama_supplier
                            FROM pembelian_bahan pb
                            LEFT JOIN supplier s ON pb.id_supplier = s.id_supplier
                            ORDER BY pb.id_pembelian DESC LIMIT 5
                        ");
                        if ($q_beli && $q_beli->num_rows > 0) {
                            while ($row = $q_beli->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['id_pembelian']}</td>
                                        <td>" . htmlspecialchars($row['nama_supplier'] ?? '-') . "</td>
                                        <td>Rp " . number_format($row['total_biaya'], 0, ',', '.') . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr class='empty-row'><td colspan='3'>Belum ada data pembelian</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- STOK BAHAN BAKU -->
            <div class="table-box">
                <div class="rekap-header" style="padding: 20px;">
                    <h3><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</h3>
                </div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Nama Bahan</th>
                            <th>Stok Tersedia</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_stok = $conn->query("SELECT * FROM bahan_baku LIMIT 5");
                        if ($q_stok && $q_stok->num_rows > 0) {
                            while ($row = $q_stok->fetch_assoc()) {
                                $status = ($row['stok'] < $batas_stok_kritis)
                                    ? '<span style="color:#f44336;">Kritis</span>'
                                    : '<span style="color:#4caf50;">Aman</span>';
                                echo "<tr>
                                        <td>" . htmlspecialchars($row['nama_bahan']) . "</td>
                                        <td>{$row['stok']} " . htmlspecialchars($row['satuan'] ?? '') . "</td>
                                        <td>{$status}</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr class='empty-row'><td colspan='3'>Belum ada data stok bahan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- FEEDBACK PELANGGAN -->
            <div class="table-box">
                <div class="rekap-header" style="padding: 20px;">
                    <h3><i class="fa-solid fa-comment-dots"></i> Feedback Pelanggan</h3>
                </div>
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q_fb = $conn->query("SELECT * FROM feedback ORDER BY id DESC LIMIT 5");
                        if ($q_fb && $q_fb->num_rows > 0) {
                            while ($row = $q_fb->fetch_assoc()) {
                                echo "<tr>
                                        <td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>
                                        <td>" . str_repeat('⭐', (int)$row['rating']) . "</td>
                                        <td>" . htmlspecialchars($row['komentar']) . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr class='empty-row'><td colspan='3'>Belum ada feedback</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</body>
</html>