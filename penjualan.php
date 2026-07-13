<?php
// ==========================================
// 1. KONEKSI DATABASE
// ==========================================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marina_food_court";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// ==========================================
// 2. LOGIKA DATA RINGKASAN PARAMETER (HARI INI)
// ==========================================
$hari_ini = date('Y-m-d');

// Parameter 1: Total Pesanan Hari Ini
$q_total_pesanan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders WHERE DATE(tanggal) = '$hari_ini'");
$r_pesanan = mysqli_fetch_assoc($q_total_pesanan);
$total_pesanan = $r_pesanan['total'] ?? 0;

// Parameter 2: Total Penjualan Hari Ini
$q_total_bayar = mysqli_query($koneksi, "SELECT SUM(total_bayar) as total FROM orders WHERE DATE(tanggal) = '$hari_ini'");
$r_bayar = mysqli_fetch_assoc($q_total_bayar);
$total_penjualan = $r_bayar['total'] ?? 0;

// Parameter 3: Self-Order (Website) Hari Ini
$q_self_order = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders WHERE DATE(tanggal) = '$hari_ini' AND tipe_pesanan = 'self-order'");
$r_self_order = mysqli_fetch_assoc($q_self_order);
$total_self_order = $r_self_order['total'] ?? 0;

// Parameter 4: Dari Kasir Hari Ini
$q_kasir = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM orders WHERE DATE(tanggal) = '$hari_ini' AND tipe_pesanan = 'kasir'");
$r_kasir = mysqli_fetch_assoc($q_kasir);
$total_kasir = $r_kasir['total'] ?? 0;

// ==========================================
// 3. QUERY DATA UTAMA TABEL & FILTER DROPDOWN
// ==========================================
$query_tabel = "SELECT * FROM orders ORDER BY tanggal DESC";
$result_tabel = mysqli_query($koneksi, $query_tabel);

// Ambil list tanggal unik untuk isi opsi filter dropdown
$query_tanggal = mysqli_query($koneksi, "SELECT DISTINCT DATE(tanggal) as tgl FROM orders ORDER BY tgl DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penjualan - Marina Food Court</title>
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

        /* --- SIDEBAR --- */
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
            background: #d84315;
            box-shadow: 0 4px 15px rgba(216, 67, 21, 0.3);
        }

        .sidebar-menu a.logout-btn {
            margin-top: 30px;
            color: #ef5350;
        }
        
        .sidebar-menu a.logout-btn:hover {
            background: rgba(239, 83, 80, 0.1);
        }

        /* --- KONTEN UTAMA --- */
        main {
            margin-left: 280px;
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 25px;
        }

        .profile-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
        }

        .profile-header p {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.6);
            margin-top: 5px;
        }

        /* --- KOTAK PARAMETER STATISTIK --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 20px;
            backdrop-filter: blur(10px);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .stat-info p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 4px;
        }

        .stat-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .stat-info span {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.4);
            display: block;
            margin-top: 2px;
        }

        /* --- DATA TABLE CONTAINER --- */
        .data-container {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 24px;
            backdrop-filter: blur(10px);
        }

        /* Navigasi Sub-Tab */
        .table-header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .tabs-btn-group {
            display: flex;
            gap: 20px;
        }

        .tab-link {
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.95rem;
            font-weight: 500;
            padding-bottom: 15px;
            cursor: pointer;
            position: relative;
            outline: none;
        }

        .tab-link.active {
            color: #ffb74d;
        }

        .tab-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #ffb74d;
        }

        /* Bar Pencarian & Filter */
        .controls-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            gap: 15px;
        }

        .search-box {
            position: relative;
            flex: 1;
            max-width: 400px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            outline: none;
        }

        .filter-group {
            display: flex;
            gap: 10px;
        }

        .filter-select, .btn-refresh {
            padding: 12px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            outline: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .filter-select option { background: #1a1a1a; color: white; }

        .btn-refresh {
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-refresh:hover { background: rgba(255, 255, 255, 0.1); }

        /* Tabel Data Penjualan */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        td {
            padding: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.85);
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.01);
        }

        /* Label Sumber Data */
        .tag-source {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .tag-source.self { background: rgba(3, 169, 244, 0.15); color: #64b5f6; }
        .tag-source.kasir { background: rgba(76, 175, 80, 0.15); color: #81c784; }

        /* Badge Status */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge.baru { background: rgba(255, 183, 77, 0.15); color: #ffb74d; }
        .badge.proses { background: rgba(3, 169, 244, 0.15); color: #64b5f6; }
        .badge.selesai { background: rgba(76, 175, 80, 0.15); color: #81c784; }
        .badge.batal { background: rgba(239, 83, 80, 0.15); color: #ef5350; }

        /* Footer & Info Count */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.5);
        }

        /* --- RESPONSIVE MOBILE --- */
        @media (max-width: 1024px) {
            body { flex-direction: column; }
            aside {
                width: 100%; height: auto; position: relative; padding: 24px;
                border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .brand-logo { margin-bottom: 20px; padding-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar-menu a { padding: 10px 14px; font-size: 0.85rem; }
            main { margin-left: 0; padding: 24px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .controls-row { flex-direction: column; }
            .search-box { max-width: 100%; }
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
            <li class="active"><a href="penjualan.php"><i class="fa-solid fa-cash-register"></i> Penjualan</a></li>
            <li><a href="laporan.php"><i class="fa-solid fa-file-invoice-dollar"></i> Laporan Usaha</a></li>
            <li><a href="feedback.php"><i class="fa-regular fa-comment-dots"></i> Feedback</a></li>
            <li><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <li><a href="login.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <main>
        <div class="profile-header">
            <div>
                <h1>Penjualan</h1>
                <p>Kelola pesanan masuk dari pelanggan (self order & kasir).</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(3, 169, 244, 0.1); color: #64b5f6;"><i class="fa-solid fa-cart-shopping"></i></div>
                <div class="stat-info">
                    <p>Total Pesanan Hari Ini</p>
                    <h3><?php echo $total_pesanan; ?></h3>
                    <span>Pesanan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(76, 175, 80, 0.1); color: #81c784;"><i class="fa-solid fa-money-bill-wave"></i></div>
                <div class="stat-info">
                    <p>Total Penjualan Hari Ini</p>
                    <h3>Rp <?php echo number_format($total_penjualan, 0, ',', '.'); ?></h3>
                    <span>Pendapatan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(255, 183, 77, 0.1); color: #ffb74d;"><i class="fa-solid fa-bag-shopping"></i></div>
                <div class="stat-info">
                    <p>Self-Order</p>
                    <h3><?php echo $total_self_order; ?></h3>
                    <span>Pesanan</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(156, 39, 176, 0.1); color: #ba68c8;"><i class="fa-solid fa-cash-register"></i></div>
                <div class="stat-info">
                    <p>Dari Kasir</p>
                    <h3><?php echo $total_kasir; ?></h3>
                    <span>Pesanan</span>
                </div>
            </div>
        </div>

        <div class="data-container">
            <div class="table-header-actions">
                <div class="tabs-btn-group">
                    <button class="tab-link active" onclick="filterKategori('all', this)">Semua Pesanan</button>
                    <button class="tab-link" onclick="filterKategori('self-order', this)">Self-Order (Website)</button>
                    <button class="tab-link" onclick="filterKategori('kasir', this)">Dari Kasir</button>
                    <button class="tab-link" onclick="filterKategori('selesai', this)">Selesai</button>
                    <button class="tab-link" onclick="filterKategori('dibatalkan', this)">Dibatalkan</button>
                </div>
            </div>

            <div class="controls-row">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="searchInput" onkeyup="jalankanFilterUtama()" placeholder="Cari nomor pesanan / nama pelanggan...">
                </div>
                <div class="filter-group">
                    <select id="filterTanggal" class="filter-select" onchange="jalankanFilterUtama()">
                        <option value="all">Semua Tanggal</option>
                        <?php 
                        while($tgl_row = mysqli_fetch_assoc($query_tanggal)) {
                            echo "<option value='".$tgl_row['tgl']."'>".date('d M Y', strtotime($tgl_row['tgl']))."</option>";
                        }
                        ?>
                    </select>
                    <select id="filterStatus" class="filter-select" onchange="jalankanFilterUtama()">
                        <option value="all">Semua Status</option>
                        <option value="baru">Baru</option>
                        <option value="diproses">Diproses</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                    <button class="btn-refresh" onclick="location.reload();"><i class="fa-solid fa-arrows-rotate"></i> Refresh</button>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Sumber</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Metode Bayar</th>
                        </tr>
                    </thead>
                    <tbody id="tabelBody">
                        <?php
                        if (mysqli_num_rows($result_tabel) > 0) {
                            while ($row = mysqli_fetch_assoc($result_tabel)) {
                                $sumber_data = strtolower($row['tipe_pesanan']);
                                $sumber_class = ($sumber_data == 'self-order') ? 'self' : 'kasir';
                                
                                $status_pembayaran = strtolower($row['status_pembayaran']);
                                if ($status_pembayaran == 'selesai') {
                                    $status_class = 'selesai';
                                } elseif ($status_pembayaran == 'dibatalkan' || $status_pembayaran == 'batal') {
                                    $status_class = 'batal';
                                    $status_pembayaran = 'dibatalkan'; 
                                } elseif ($status_pembayaran == 'diproses') {
                                    $status_class = 'proses';
                                } else {
                                    $status_class = 'baru';
                                }
                                
                                echo "<tr class='data-row' 
                                          data-sumber='".$sumber_data."' 
                                          data-status='".$status_pembayaran."' 
                                          data-tanggal='".date('Y-m-d', strtotime($row['tanggal']))."'>";
                                echo "<td><b>PS-" . str_pad($row['id_order'], 3, "0", STR_PAD_LEFT) . "</b></td>";
                                echo "<td>" . date('d M Y H:i', strtotime($row['tanggal'])) . "</td>";
                                echo "<td>" . ($row['id_user'] ? $row['id_user'] : 'Pelanggan Kasir') . "</td>";
                                echo "<td><span class='tag-source " . $sumber_class . "'>" . ucfirst($row['tipe_pesanan']) . "</span></td>";
                                echo "<td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                                echo "<td><span class='badge " . $status_class . "'>" . ucfirst($status_pembayaran) . "</span></td>";
                                echo "<td>" . ($row['Metode_pembayaran'] ?? '-') . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr id='noDataRow'><td colspan='7' style='text-align:center; color:rgba(255,255,255,0.4); padding: 40px;'>Belum ada data transaksi penjualan di database.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <span id="countInfo">Menampilkan data riwayat transaksi penjualan.</span>
            </div>
        </div>
    </main>

    <script>
    let kategoriAktif = 'all';

    function filterKategori(kategori, elemenTab) {
        document.querySelectorAll('.tab-link').forEach(tab => tab.classList.remove('active'));
        elemenTab.classList.add('active');
        kategoriAktif = kategori;
        jalankanFilterUtama();
    }

    function jalankanFilterUtama() {
        let cariText = document.getElementById('searchInput').value.toLowerCase();
        let filterTgl = document.getElementById('filterTanggal').value;
        let filterStts = document.getElementById('filterStatus').value;
        let barisData = document.querySelectorAll('.data-row');
        let totalTampil = 0;

        barisData.forEach(row => {
            let sumberData = row.getAttribute('data-sumber');
            let statusData = row.getAttribute('data-status');
            let tanggalData = row.getAttribute('data-tanggal');
            let isiBarisTabel = row.textContent.toLowerCase();

            let cocokKategori = (kategoriAktif === 'all') || 
                              ((kategoriAktif === 'self-order' || kategoriAktif === 'kasir') && sumberData === kategoriAktif) || 
                              (statusData === kategoriAktif);

            let cocokTanggal = (filterTgl === 'all' || tanggalData === filterTgl);
            let cocokStatus = (filterStts === 'all' || statusData === filterStts);
            let cocokSearch = (isiBarisTabel.includes(cariText));

            if (cocokKategori && cocokTanggal && cocokStatus && cocokSearch) {
                row.style.display = '';
                totalTampil++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('countInfo').textContent = `Menampilkan ${totalTampil} data hasil filter transaksi.`;

        let noDataRow = document.getElementById('noDataRow');
        if (totalTampil === 0) {
            if (!noDataRow) {
                let tr = document.createElement('tr');
                tr.id = 'noDataRow';
                tr.innerHTML = `<td colspan='7' style='text-align:center; color:rgba(255,255,255,0.4); padding: 40px;'>Data tidak ditemukan atau tidak tersedia.</td>`;
                document.getElementById('tabelBody').appendChild(tr);
            } else {
                noDataRow.style.display = '';
            }
        } else if (noDataRow) {
            noDataRow.style.display = 'none';
        }
    }

    // Fungsi bawaan localStorage untuk integrasi data lokal Anda
    function transaksiSelesai() { 
        let databasePenjualan = JSON.parse(localStorage.getItem('database_penjualan')) || [];
        let totalInput = document.getElementById('total_penjualan').value; 
        
        databasePenjualan.push({
            tanggal: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }),
            total: parseFloat(totalInput)
        });
        
        localStorage.setItem('database_penjualan', JSON.stringify(databasePenjualan));
        alert("Data penjualan otomatis terkirim ke Laporan!");
    }

    document.addEventListener("DOMContentLoaded", function() {
        const dataSession = localStorage.getItem('active_user');
        if (dataSession) {
            const user = JSON.parse(dataSession);
            const headerText = document.getElementById("header-role-text");
            if (headerText) {
                headerText.innerText = (user.posisi || "Staff Operasional").toUpperCase();
            }
        }
        jalankanFilterUtama(); // Hitung record di awal load halaman
    });

    document.querySelector(".logout-btn").addEventListener("click", function() {
        localStorage.removeItem('active_user');
    });
    </script>
</body>
</html>