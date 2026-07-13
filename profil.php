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

if (!$koneksi) {
    die("<script>alert('Koneksi Database Gagal: " . mysqli_connect_error() . "');</script>");
}

// Mencegah error MySQL server has gone away
mysqli_query($koneksi, "SET GLOBAL max_allowed_packet=16777216;");
mysqli_query($koneksi, "SET wait_timeout=28800;");

// 2. DETEKSI AKUN LOGIN SECARA DINAMIS
$username_aktif = "";
if (isset($_SESSION['active_user'])) {
    $userSession = $_SESSION['active_user'];
    $username_aktif = isset($userSession['username']) ? $userSession['username'] : "";
} elseif (isset($_SESSION['username'])) {
    $username_aktif = $_SESSION['username'];
}

// 3. AMBIL DATA DARI DATABASE (FALLBACK JIKA BELUM LOGIN)
if (!empty($username_aktif)) {
    $query = "SELECT * FROM tb_pelanggan WHERE username = '$username_aktif' OR id_pelanggan = '$username_aktif' LIMIT 1";
    $hasil = mysqli_query($koneksi, $query);
    if ($hasil && mysqli_num_rows($hasil) > 0) {
        $db_user = mysqli_fetch_assoc($hasil);
        $nama_tampil = $db_user['nama_lengkap'];
        $email_tampil = $db_user['email'];
        $telp_tampil = isset($db_user['no_telp']) ? $db_user['no_telp'] : "0857-1234-5678";
    } else {
        $nama_tampil = $username_aktif;
        $email_tampil = "pelanggan@marinafood.com";
        $telp_tampil = "0857-1234-5678";
    }
} else {
    $nama_tampil = "Nataliarje limbong";
    $email_tampil = "nataliarjelimbong@gmail.com";
    $telp_tampil = "0857-1234-5678";
}

// 4. PROSES SIMPAN RATING & ULASAN VIA POST (Koneksi ke kolom nama_pelanggan)
if (isset($_POST['kirim_ulasan'])) {
    if (!mysqli_ping($koneksi)) {
        $koneksi = mysqli_connect($host, $user, $pass, $db);
    }

    $nama_pengirim = mysqli_real_escape_string($koneksi, $nama_tampil);
    $rating = intval($_POST['rating']);
    $ulasan = mysqli_real_escape_string($koneksi, $_POST['pesan_ulasan']);
    $tanggal = date('Y-m-d H:i:s');
    $sumber = "Pelanggan";

    if ($rating > 0 && !empty($ulasan)) {
        $query_insert = "INSERT INTO feedback (nama_pelanggan, no_transaksi, rating, komentar, sumber, tanggal) 
                         VALUES ('$nama_pengirim', '-', '$rating', '$ulasan', '$sumber', '$tanggal')";
        
        if (mysqli_query($koneksi, $query_insert)) {
            echo "<script>alert('Terima kasih! Ulasan berhasil dikirim.'); window.location.href='profil.php';</script>";
            exit();
        } else {
            echo "<script>alert('Gagal mengirim ulasan: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Silakan pilih bintang rating dan isi ulasan Anda.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Marina Food Court</title>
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

        /* --- SIDEBAR NAVIGASI FLEXBOX (KONSISTEN KE BAWAH) --- */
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

        /* Kartu Profil Utama */
        .profile-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 40px;
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .avatar-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 14px;
        }

        .avatar-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: url('https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=500') center center;
            background-size: cover;
            border: 3px solid #ffb74d;
        }

        .btn-photo {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.15);
            color: rgba(255,255,255,0.7);
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-photo:hover {
            background: rgba(255,255,255,0.15);
        }

        .details-box {
            display: flex;
            flex-direction: column;
            gap: 20px;
            font-size: 1.15rem;
            flex: 1;
        }

        .data-row {
            display: flex;
            align-items: center;
        }

        .data-label {
            width: 120px;
            color: rgba(255, 255, 255, 0.4);
        }

        .data-value {
            color: #ffffff;
            font-weight: 600;
        }

        /* Peta Lokasi */
        .map-frame-box {
            width: 100%;
            height: 240px;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,0.08);
        }

        /* Kartu Rating */
        .rating-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .rating-card h4 {
            font-size: 1.3rem;
            color: #ffb74d;
            font-weight: 600;
        }

        .stars-input {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 10px;
        }

        .stars-input input {
            display: none;
        }

        .stars-input label {
            font-size: 2rem;
            color: rgba(255, 255, 255, 0.2);
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .stars-input input:checked ~ label,
        .stars-input label:hover,
        .stars-input label:hover ~ label {
            color: #ffb74d;
        }

        .textarea-ulasan {
            width: 100%;
            height: 100px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: #fff;
            padding: 15px;
            font-size: 0.95rem;
            outline: none;
            resize: none;
        }

        .btn-kirim-ulasan {
            background: #d84315;
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            align-self: flex-start;
            box-shadow: 0 4px 15px rgba(216, 67, 21, 0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-kirim-ulasan:hover {
            background: #e64a19;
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
            <li class="active"><a href="profil.php"><i class="fa-regular fa-user"></i> Profile</a></li>
            <li><a href="tentang_kami.php"><i class="fa-solid fa-circle-info"></i> Tentang Kami</a></li>
        </ul>
        <div class="sidebar-logout-group">
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </aside>

    <main>
        <div class="header-banner">
            <h2>Profil Saya</h2>
        </div>

        <div class="profile-card">
            <div class="avatar-box">
                <div class="avatar-img"></div>
                <button class="btn-photo">Ubah Foto</button>
            </div>
            <div class="details-box">
                <div class="data-row">
                    <div class="data-label">Nama :</div>
                    <div class="data-value"><?php echo htmlspecialchars($nama_tampil); ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">Email :</div>
                    <div class="data-value"><?php echo htmlspecialchars($email_tampil); ?></div>
                </div>
                <div class="data-row">
                    <div class="data-label">No. Telp :</div>
                    <div class="data-value"><?php echo htmlspecialchars($telp_tampil); ?></div>
                </div>
            </div>
        </div>

        <div class="map-frame-box">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3967.037477382458!2d106.78772967583687!3d-6.125651960060931!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6a1d95454b5185%3A0xc34eb89e6eb1cfd!2sMarina%20Coast%20Ruko!5e0!3m2!1sid!2sid!4v1710000000000!5m2!1sid!2sid" 
                    width="100%" height="240" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <form action="" method="POST" class="rating-card">
            <h4>Berikan Rating & Ulasan Layanan Staff</h4>
            <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6); margin-top: -10px;">
                Penilaian Anda akan langsung terkirim ke sistem Laporan & Feedback Staff Internal.
            </p>
            
            <div class="stars-input">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5" class="fa-solid fa-star"></label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4" class="fa-solid fa-star"></label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3" class="fa-solid fa-star"></label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2" class="fa-solid fa-star"></label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1" class="fa-solid fa-star"></label>
            </div>

            <textarea name="pesan_ulasan" class="textarea-ulasan" placeholder="Tulis kritik, saran, atau ulasan Anda mengenai pelayanan staff food court kami di sini..." required></textarea>
            
            <button type="submit" name="kirim_ulasan" class="btn-kirim-ulasan">
                <i class="fa-regular fa-paper-plane"></i> Kirim Ulasan
            </button>
        </form>
    </main>

</body>
</html>