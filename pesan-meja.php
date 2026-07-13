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
$nama_user = $user_aktif['nama_lengkap'] ?? ($user_aktif['nama'] ?? $user_aktif['username']);
$role_user = $user_aktif['role'] ?? 'Pelanggan';

// 4. (OPSIONAL) Jika Anda ingin menyimpan nomor meja di session saat konfirmasi diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nomor_meja'])) {
    $_SESSION['selected_table'] = $_POST['nomor_meja'];
    header("Location: menu.php"); // Pindah ke menu.php dengan membawa data meja di session
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservasi Meja - Marina Food Court</title>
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

        /* --- SIDEBAR NAVIGASI (Rata Tengah Sesuai Permintaan) --- */
        .sidebar {
            width: 260px;
            background: rgba(255, 255, 255, 0.03);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }
        .user-profile {
            text-align: center; /* Teks Rata Tengah */
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }
        .user-profile i { 
            font-size: 2.5rem; 
            color: #ffb74d; 
            margin-bottom: 10px; 
            display: inline-block; /* Ikon Ikut ke Tengah */
        }
        .user-profile h3 { font-size: 1.1rem; font-weight: 600; }
        .user-profile p { font-size: 0.8rem; color: rgba(255, 255, 255, 0.5); margin-top: 2px; }
        
        .nav-menu { display: flex; flex-direction: column; gap: 10px; flex-grow: 1; }
        .nav-item {
            display: flex; align-items: center; gap: 15px; padding: 14px 18px;
            color: rgba(255, 255, 255, 0.7); text-decoration: none; border-radius: 12px;
            font-size: 0.95rem; font-weight: 500; transition: all 0.3s;
        }
        .nav-item:hover, .nav-item.active { background: rgba(216, 67, 21, 0.15); color: #ffb74d; }
        
        /* --- STYLING TOMBOL LOGOUT (ORANJE) --- */
        .sidebar-logout-group {
            margin-top: auto;
        }
        .logout-btn { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            padding: 14px 18px;
            color: #d84315; 
            text-decoration: none; 
            font-size: 0.95rem; 
            font-weight: 500; 
            transition: all 0.3s;
        }
        .logout-btn:hover { 
            background: rgba(216, 67, 21, 0.15); 
            color: #ffb74d; 
            border-radius: 12px;
        }

        /* --- AREA KONTEN UTAMA --- */
        .main-content {
            margin-left: 260px;
            flex-grow: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
        }

        /* Header Atas */
        .top-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            height: 30px;
        }
        .btn-back {
            color: #ffb74d;
            font-size: 1.3rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        .btn-back:hover { color: #ff9100; }

        /* --- WADAH UTAMA DENAH MEJA --- */
        .table-booking-container {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 30px;
            backdrop-filter: blur(12px);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .table-booking-container h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
            color: #ffffff;
        }

        /* Petunjuk Status Warna Meja */
        .table-legend {
            display: flex;
            gap: 25px;
            margin-bottom: 35px;
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.6);
        }
        .legend-item { display: flex; align-items: center; gap: 8px; }
        .legend-dot { width: 12px; height: 12px; border-radius: 4px; }
        .dot-available { background-color: #00e676; box-shadow: 0 0 8px #00e676; }
        .dot-selected { background-color: #d84315; box-shadow: 0 0 8px #d84315; }
        .dot-occupied { background-color: rgba(255, 255, 255, 0.15); }

        /* Grid Tata Letak Meja */
        .grid-layout {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 20px;
            width: 100%;
            max-width: 800px;
            margin-bottom: 40px;
        }

        /* Desain Kotak Tempat Duduk/Meja */
        .table-box {
            background: rgba(255, 255, 255, 0.04);
            border: 2px solid #00e676;
            border-radius: 12px;
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: inset 0 0 10px rgba(0, 230, 118, 0.1), 0 4px 10px rgba(0,0,0,0.3);
        }
        .table-box i { font-size: 1.4rem; color: #00e676; transition: all 0.3s; }
        .table-box span { font-size: 0.85rem; font-weight: 600; color: #ffffff; }

        .table-box:hover {
            transform: scale(1.05);
            box-shadow: 0 0 15px rgba(0, 230, 118, 0.4);
        }

        /* Gaya Saat Meja Terpilih */
        .table-box.selected {
            border-color: #d84315;
            background: rgba(216, 67, 21, 0.15);
            box-shadow: 0 0 15px rgba(216, 67, 21, 0.4);
        }
        .table-box.selected i { color: #ffb74d; }

        /* Gaya Saat Meja Sudah Terisi */
        .table-box.occupied {
            border-color: rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.02);
            box-shadow: none;
            cursor: not-allowed;
        }
        .table-box.occupied i { color: rgba(255, 255, 255, 0.2); }
        .table-box.occupied span { color: rgba(255, 255, 255, 0.3); }
        .table-box.occupied:hover { transform: none; }

        /* Tombol Konfirmasi */
        .btn-confirm {
            padding: 14px 50px;
            background-color: #d84315;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(216, 67, 21, 0.3);
        }
        .btn-confirm:hover { background-color: #ff5722; transform: translateY(-2px); }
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
            <a href="pilihan.php" class="nav-item active"><i class="fa-solid fa-utensils"></i> Order Online</a>
            <a href='profil.php' class="nav-item"><i class="fa-regular fa-user"></i> Profile</a>
            <a href='tentang_kami.php' class="nav-item"><i class="fa-regular fa-circle-question"></i> Tentang Kami</a>
        </div> 

        <div class="sidebar-logout-group">
            <a href="logout.php" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>      
        </div>
    </div>

    <div class="main-content">
        
        <div class="top-header">
            <a href="pilihan.php" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
        </div>

        <div class="table-booking-container">
            <h2>Pilih Posisi Meja Anda</h2>
            
            <div class="table-legend">
                <div class="legend-item"><div class="legend-dot dot-available"></div> Tersedia</div>
                <div class="legend-item"><div class="legend-dot dot-selected"></div> Pilihan Anda</div>
                <div class="legend-item"><div class="legend-dot dot-occupied"></div> Sudah Terisi</div>
            </div>

            <form id="formReservasi" method="POST" action="">
                <input type="hidden" name="nomor_meja" id="inputMeja" value="">
                
                <div class="grid-layout">
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-01</span>
                    </div>
                    <div class="table-box occupied">
                        <i class="fa-solid fa-table"></i><span>M-02</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-03</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-04</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-05</span>
                    </div>
                    <div class="table-box occupied">
                        <i class="fa-solid fa-table"></i><span>M-06</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-07</span>
                    </div>

                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-08</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-09</span>
                    </div>
                    <div class="table-box occupied">
                        <i class="fa-solid fa-table"></i><span>M-10</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-11</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-12</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-13</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-14</span>
                    </div>

                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-15</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-16</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-17</span>
                    </div>
                    <div class="table-box occupied">
                        <i class="fa-solid fa-table"></i><span>M-18</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-19</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-20</span>
                    </div>
                    <div class="table-box" onclick="selectTable(this)">
                        <i class="fa-solid fa-table"></i><span>M-21</span>
                    </div>
                </div>

                <div style="text-align: center;">
                    <button type="button" class="btn-confirm" onclick="confirmBooking()">Konfirmasi & Pilih Menu</button>
                </div>
            </form>
        </div>

    </div>

    <script>
        let selectedTableId = null;

        // Fungsi memilih meja saat diklik
        function selectTable(element) {
            // Abaikan jika meja berstatus terisi (occupied)
            if (element.classList.contains('occupied')) return;

            // Hapus status pilihan dari meja yang sebelumnya dipilih
            const currentlySelected = document.querySelector('.table-box.selected');
            if (currentlySelected && currentlySelected !== element) {
                currentlySelected.classList.remove('selected');
            }

            // Ganti status meja yang diklik sekarang (bisa pilih/batal)
            element.classList.toggle('selected');
            
            if (element.classList.contains('selected')) {
                selectedTableId = element.querySelector('span').innerText;
                document.getElementById('inputMeja').value = selectedTableId;
            } else {
                selectedTableId = null;
                document.getElementById('inputMeja').value = "";
            }
        }

        // Fungsi konfirmasi form sebelum dilempar ke database & menu.php
        function confirmBooking() {
            if (selectedTableId) {
                // Submit form ke PHP untuk merekam nomor meja ke session/database
                document.getElementById('formReservasi').submit();
            } else {
                alert("Silakan pilih salah satu meja yang tersedia terlebih dahulu!");
            }
        }
    </script>
</body>
</html>