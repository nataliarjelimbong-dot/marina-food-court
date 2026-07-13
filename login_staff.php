<?php
// 1. MEMULAI SESSION
session_start();

// 2. KONEKSI KE DATABASE XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marina_food_court";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("<script>alert('Koneksi Database XAMPP Gagal: " . mysqli_connect_error() . "');</script>");
}

$pesan_error = "";

// 3. LOGIKA VALIDASI LOGIN STAFF
if (isset($_POST['submit_masuk_staff'])) {
    $userInput = mysqli_real_escape_string($koneksi, $_POST['username']);
    $passInput = mysqli_real_escape_string($koneksi, $_POST['password']);
    $roleInput = mysqli_real_escape_string($koneksi, $_POST['otoritas']);

    // Query memeriksa kecocokan username/ID, password, dan jabatan (posisi_staff)
    // Pastikan kolom di tabel Anda bernama: username, password, posisi_staff
    $query = "SELECT * FROM tb_staff WHERE username='$userInput' AND password='$passInput' AND posisi_staff='$roleInput' LIMIT 1";
    $hasil = mysqli_query($koneksi, $query);

    if ($hasil && mysqli_num_rows($hasil) > 0) {
        $staffDitemukan = mysqli_fetch_assoc($hasil);
        
        // Menyimpan session login internal
        $_SESSION['staff_logged_in'] = true;
        $_SESSION['active_staff'] = $staffDitemukan;
        $_SESSION['role'] = $staffDitemukan['posisi_staff']; // owner, admin, kasir, atau waiters
        
        // Alihkan halaman berdasarkan jabatan masing-masing ke dashboard khusus
        echo "<script>
                alert('Login Berhasil! Selamat Datang " . $staffDitemukan['username'] . " [Otoritas: " . strtoupper($roleInput) . "]');
                window.location.href = 'dashboard_" . $roleInput . ".php';
              </script>";
        exit();
    } else {
        $pesan_error = "ID, Password, atau Otoritas Akses yang Anda pilih tidak cocok!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marina Food Court - Portal Staff & Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --staff-blue: #d84315; 
            --staff-blue-hover: #d84315;
            --dark-bg: #121212;
            --card-bg: #1a1a1a;
            --border-color: #2a2a2a;
            --text-light: #ffffff;
            --text-muted: #b3b3b3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            width: 100%;
            max-width: 1200px;
            min-height: 650px;
            margin: 20px;
            background-color: #161616;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
            border: 1px solid var(--border-color);
        }

        .login-banner {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.6)), url('baground.jpeg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            text-align: center;
            position: relative;
        }

        .login-banner h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.2rem;
            line-height: 1.2;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 600;
            text-shadow: 3px 3px 15px rgba(0, 0, 0, 0.8);
            color: #ffffff;
        }

        .login-banner p {
            margin-top: 20px;
            font-size: 1.1rem;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
            color: #ffffff;
            max-width: 420px;
        }

        .staff-badge {
            position: absolute;
            top: 30px;
            left: 30px;
            background-color: var(--staff-blue);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .login-form-container {
            background-color: #1a1a1a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 12%;
        }

        .login-header { margin-bottom: 35px; }
        .login-header h3 { font-family: 'Playfair Display', serif; font-size: 2.2rem; font-weight: 600; margin-bottom: 8px; }
        .login-header p { font-size: 0.9rem; color: var(--text-muted); }

        .input-box { position: relative; margin-bottom: 22px; }
        .input-box input {
            width: 100%;
            padding: 16px 50px 16px 50px;
            background: #242424;
            border: 1px solid var(--border-color);
            border-radius: 30px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-box input:focus { border-color: var(--staff-blue); background: #2a2a2a; }
        .input-box i.icon-left { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #555; }
        .input-box i.toggle-password { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #555; cursor: pointer; }

        .select-box { position: relative; margin-bottom: 25px; }
        .select-box select {
            width: 100%;
            padding: 16px 24px 16px 50px;
            background: #242424;
            border: 1px solid var(--border-color);
            border-radius: 30px;
            color: var(--text-muted);
            font-size: 0.95rem;
            outline: none;
            appearance: none; 
            cursor: pointer;
        }

        .select-box select:focus { border-color: var(--staff-blue); color: white; }
        .select-box i.icon-left { position: absolute; left: 20px; top: 50%; transform: translateY(-50%); color: #555; }
        .select-box .fa-chevron-down { position: absolute; right: 20px; top: 50%; transform: translateY(-50%); color: #555; pointer-events: none; }

        .alert { padding: 12px; border-radius: 20px; font-size: 0.9rem; margin-bottom: 20px; text-align: center; background: rgba(244, 67, 54, 0.2); border: 1px solid #f44336; color: #e57373; }

        .btn-login-staff {
            width: 100%; padding: 16px; background: var(--staff-blue); border: none; border-radius: 30px; color: white;
            font-size: 1rem; font-weight: 600; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; transition: 0.3s;
        }

        .btn-login-staff:hover { background: var(--staff-blue-hover); transform: translateY(-2px); }

        .back-to-main { text-align: center; margin-top: 35px; font-size: 0.9rem; color: var(--text-muted); }
        .back-to-main a { color: #d84315; text-decoration: none; font-weight: bold; }
        .back-to-main a:hover { text-decoration: underline; }

        @media (max-width: 850px) { .login-wrapper { grid-template-columns: 1fr; max-width: 500px; } .login-banner { display: none; } }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-banner">
            <div class="staff-badge">INTERNAL ONLY</div>
            <h2>Sistem Internal<br>Marina Food Court</h2>
            <p>Akses khusus untuk mengelola operasional, kasir, pelayanan waiters, dan laporan owner.</p>
        </div>

        <div class="login-form-container">
            <div class="login-header">
                <h3>Masuk Sistem</h3>
                <p>Gunakan ID internal Anda untuk mengakses dashboard kerja.</p>
            </div>

            <?php if(!empty($pesan_error)): ?>
                <div class="alert"><?php echo $pesan_error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div class="input-box">
                    <input type="text" name="username" placeholder="ID Pengguna / Username" required>
                    <i class="fa-solid fa-id-badge icon-left"></i>
                </div>

                <div class="input-box">
                    <input type="password" id="passInput" name="password" placeholder="Password Sistem" required>
                    <i class="fa-solid fa-key icon-left"></i>
                    <i class="fa-solid fa-eye toggle-password" onclick="togglePassword()"></i>
                </div>
                
                <div class="select-box">
                    <select name="otoritas" required>
                        <option value="" disabled selected>Pilih Otoritas Akses</option>
                        <option value="owner">Owner / Pemilik</option>
                        <option value="admin">Admin Sistem</option>
                        <option value="kasir">Kasir (Cashier)</option>
                        <option value="waiters">Waiters / Pelayanan</option>
                    </select>
                    <i class="fa-solid fa-user-shield icon-left"></i>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>

                <button type="submit" name="submit_masuk_staff" class="btn-login-staff">Masuk Dashboard</button>
                
                <div class="back-to-main">
                    Ingin Memesan Makanan? <a href="index.php">Kembali ke Halaman Utama</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passField = document.getElementById('passInput');
            const eyeIcon = document.querySelector('.toggle-password');
            if (passField.type === "password") {
                passField.type = "text";
                eyeIcon.className = "fa-solid fa-eye-slash toggle-password";
            } else {
                passField.type = "password";
                eyeIcon.className = "fa-solid fa-eye toggle-password";
            }
        }
    </script>
</body>
</html>