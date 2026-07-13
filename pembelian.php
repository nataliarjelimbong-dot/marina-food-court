<?php
// 1. Tampilkan semua error agar jika ada masalah langsung terlihat di layar
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 2. Hubungkan ke database
include 'koneksi.php';

if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}

// --- PROSES A: AKSI TAMBAH DATA (SIMPAN NOTA) ---
if (isset($_POST['aksi_tambah'])) {
    $total       = isset($_POST['total']) ? intval($_POST['total']) : 0;
    $id_supplier = isset($_POST['id_supplier']) ? mysqli_real_escape_string($koneksi, $_POST['id_supplier']) : '';
    $id_bahan    = isset($_POST['id_bahan']) ? mysqli_real_escape_string($koneksi, $_POST['id_bahan']) : '';
    $jumlah      = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 1;

    $formatID = date('ym'); 
    
    $res_urut = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pembelian_bahan WHERE id_pembelian LIKE 'PB$formatID%'");
    $nomorUrut = "01";
    if ($res_urut) {
        $row_urut = mysqli_fetch_assoc($res_urut);
        $nomorUrut = str_pad(($row_urut['total'] + 1), 2, "0", STR_PAD_LEFT);
    }
    
    $no_pembelian = "PB" . $formatID . $nomorUrut;

    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=0");

    $query_insert = "INSERT INTO pembelian_bahan (id_pembelian, id_supplier, id_bahan, jumlah, total_biaya, tanggal_pembelian) 
                     VALUES ('$no_pembelian', '$id_supplier', '$id_bahan', '$jumlah', '$total', NOW())";
    
    $simpan = mysqli_query($koneksi, $query_insert);
    $pesan_error = mysqli_error($koneksi);

    mysqli_query($koneksi, "SET FOREIGN_KEY_CHECKS=1");
    
    if ($simpan) {
        header("Location: pembelian.php?pesan=berhasil");
        exit();
    } else {
        echo "<script>
            alert('DATABASE GAGAL MENYIMPAN!\\n\\nError: " . addslashes($pesan_error) . "');
            window.location.href='pembelian.php';
        </script>";
        exit();
    }
}

// --- PROSES B: HITUNG STATISTIK ---
$total_transaksi = 0;
$res_count = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pembelian_bahan");
if ($res_count) {
    $row_count = mysqli_fetch_assoc($res_count);
    $total_transaksi = $row_count['total'] ?? 0;
}

$total_pengeluaran = 0;
$res_pengeluaran = mysqli_query($koneksi, "SELECT SUM(total_biaya) as total_rp FROM pembelian_bahan");
if ($res_pengeluaran) {
    $row_pengeluaran = mysqli_fetch_assoc($res_pengeluaran);
    $total_pengeluaran = $row_pengeluaran['total_rp'] ?? 0;
}

// Ambil semua data supplier ke dalam Array (Mencegah crash di dalam form HTML)
$array_supplier = [];
$get_supp = mysqli_query($koneksi, "SELECT * FROM supplier ORDER BY id_supplier ASC");
if ($get_supp) {
    while($row = mysqli_fetch_assoc($get_supp)) {
        $array_supplier[] = $row;
    }
}

// Ambil semua data bahan baku ke dalam Array
$array_bahan = [];
$get_bahan = mysqli_query($koneksi, "SELECT * FROM bahan_baku");
if ($get_bahan) {
    while($row = mysqli_fetch_assoc($get_bahan)) {
        $array_bahan[] = $row;
    }
}

// --- PROSES C: AMBIL DATA UNTUK TABEL ---
$tampil_pembelian = mysqli_query($koneksi, "SELECT * FROM pembelian_bahan ORDER BY id_pembelian DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembelian - Marina Food Court</title>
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
        .profile-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255, 255, 255, 0.1); padding-bottom: 25px; }
        .profile-header h1 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 700; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .stat-card { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 20px; display: flex; align-items: center; gap: 20px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .stat-info p { font-size: 0.85rem; color: rgba(255, 255, 255, 0.5); margin-bottom: 4px; }
        .stat-info h3 { font-size: 1.5rem; font-weight: 700; }
        
        .form-container { background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 183, 77, 0.3); border-radius: 20px; padding: 24px; }
        .form-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; align-items: flex-end; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 0.85rem; color: rgba(255,255,255,0.8); font-weight: 500; }
        .form-group input, .form-group select { width: 100%; padding: 12px; background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; outline: none; font-size: 0.9rem; }
        .form-group select option { background: #1e1e1e; color: #fff; }
        .btn-submit { background: #d84315; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: 0.3s; width: 100%; height: 46px; }
        .btn-submit:hover { background: #bf360c; }

        .data-container { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 20px; padding: 24px; }
        .search-box { position: relative; margin-bottom: 20px; max-width: 400px; }
        .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: rgba(255, 255, 255, 0.4); }
        .search-box input { width: 100%; padding: 12px 15px 12px 45px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; color: white; }
        
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        th { color: rgba(255, 255, 255, 0.5); font-weight: 500; padding: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        td { padding: 16px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); color: rgba(255, 255, 255, 0.85); }
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background: rgba(76, 175, 80, 0.15); color: #81c784; }

        @media (max-width: 1024px) {
            body { flex-direction: column; }
            aside { width: 100%; height: auto; position: relative; padding: 24px; border-right: none; }
            main { margin-left: 0; padding: 24px; width: 100%; }
            .form-grid { grid-template-columns: 1fr; }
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
            <li><a href="stok_bahan.php"><i class="fa-solid fa-boxes-stacked"></i> Stok Bahan Baku</a></li>
            <li class="active"><a href="pembelian.php"><i class="fa-solid fa-cart-shopping"></i> Pembelian</a></li>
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
                <h1>Pembelian</h1>
                <p>Kelola pembelian bahan baku dari pemasok secara langsung.</p>
            </div>
            <?php if(isset($_GET['pesan']) && $_GET['pesan']=='berhasil'): ?>
                <div style="background: rgba(76, 175, 80, 0.2); border: 1px solid #4caf50; padding: 10px 20px; border-radius: 10px; color: #81c784; font-weight: 600;">
                     ✓ Nota Berhasil Disimpan!
                </div>
            <?php endif; ?>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(3, 169, 244, 0.1); color: #64b5f6;"><i class="fa-solid fa-cart-shopping"></i></div>
                <div class="stat-info">
                    <p>Total Pembelian</p>
                    <h3><?= $total_transaksi; ?> Transaksi</h3>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(76, 175, 80, 0.1); color: #81c784;"><i class="fa-solid fa-money-bill-wave"></i></div>
                <div class="stat-info">
                    <p>Total Pengeluaran</p>
                    <h3>Rp <?= number_format($total_pengeluaran, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>

        <div class="form-container">
            <h3 style="color: #ffb74d; margin-bottom: 15px; font-weight: 600; font-size: 1.1rem;"><i class="fa-solid fa-plus"></i> Input Nota Pembelian Baru</h3>
            <form action="pembelian.php" method="POST" class="form-grid">
                
                <div class="form-group">
                    <label>Pilih Supplier</label>
                    <select name="id_supplier" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php if (!empty($array_supplier)): ?>
                            <?php foreach ($array_supplier as $supp): ?>
                                <option value="<?= $supp['id_supplier']; ?>">ID: <?= $supp['id_supplier']; ?> - <?= $supp['nama_supplier']; ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih Bahan Baku</label>
                    <select name="id_bahan" required>
                        <option value="">-- Pilih Bahan Baku --</option>
                        <?php if (!empty($array_bahan)): ?>
                            <?php foreach ($array_bahan as $bahan): ?>
                                <option value="<?= $bahan['id_bahan']; ?>">ID: <?= $bahan['id_bahan']; ?> - <?= $bahan['nama_bahan']; ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Jumlah & Total Harga (Rp)</label>
                    <div style="display: flex; gap: 5px;">
                        <input type="number" name="jumlah" value="1" min="1" style="width: 35%;" required>
                        <input type="number" name="total" placeholder="Total Rp" style="width: 65%;" required>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" name="aksi_tambah" class="btn-submit"><i class="fa-solid fa-floppy-disk"></i> Simpan Nota</button>
                </div>

            </form>
        </div>

        <div class="data-container">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="inputCari" onkeyup="fungsiCari()" placeholder="Cari nomor pembelian...">
            </div>

            <div style="overflow-x: auto;">
                <table id="tabelPembelian">
                    <thead>
                        <tr>
                            <th>No. Pembelian</th>
                            <th>Tanggal</th>
                            <th>Supplier ID</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tampil_pembelian && mysqli_num_rows($tampil_pembelian) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($tampil_pembelian)): ?>
                            <tr>
                                <td><b><?= $row['id_pembelian']; ?></b></td>
                                <td><?= $row['tanggal_pembelian']; ?></td>
                                <td>ID: <?= htmlspecialchars($row['id_supplier']); ?></td>
                                <td>Rp <?= number_format($row['total_biaya'], 0, ',', '.'); ?></td>
                                <td><span class="badge">Selesai</span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: rgba(255,255,255,0.4);">Belum ada data transaksi pembelian.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function fungsiCari() {
            let input = document.getElementById("inputCari").value.toUpperCase();
            let table = document.getElementById("tabelPembelian");
            let tr = table.getElementsByTagName("tr");
            for (let i = 1; i < tr.length; i++) {
                let tdNo = tr[i].getElementsByTagName("td")[0];
                if (tdNo) {
                    let txtNo = tdNo.textContent || tdNo.innerText;
                    tr[i].style.display = (txtNo.toUpperCase().indexOf(input) > -1) ? "" : "none";
                }
            }
        }
    </script>
</body>
</html>