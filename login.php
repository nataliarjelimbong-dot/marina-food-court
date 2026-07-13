<?php
// Letakkan ini di baris paling atas file login.php Anda
if (isset($_GET['role']) && $_GET['role'] == 'staff') {
    header("Location: login_staff.php");
    exit();
}

// ... KODE LOGIN PELANGGAN ANDA YANG SUDAH ADA SEBELUMNYA ...
// 1. KONEKSI KE DATABASE XAMPP
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_marina_food_court";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("<script>alert('Koneksi Database Gagal: " . mysqli_connect_error() . "');</script>");
}

session_start();

$pesan_error = "";
$pesan_sukses = "";

// 2. PROSES LOGIKA MASUK (LOGIN) PELANGGAN
if (isset($_POST['submit_masuk'])) {
    $userInput = mysqli_real_escape_string($koneksi, $_POST['loginUser']);
    $passInput = mysqli_real_escape_string($koneksi, $_POST['loginPass']);

    // Mencari di tabel tb_pelanggan berdasarkan email ATAU username
    $query = "SELECT * FROM tb_pelanggan WHERE (email='$userInput' OR username='$userInput') AND password='$passInput' LIMIT 1";
    $hasil = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($hasil) > 0) {
        $userDitemukan = mysqli_fetch_assoc($hasil);
        
        // --- PERBAIKAN DI SINI: Menyimpan Session Utama yang Konsisten ---
        $_SESSION['active_user']    = $userDitemukan;
        $_SESSION['role']           = 'pelanggan';
        
        // Kita buatkan alias id_user & nama_lengkap agar klop dengan file profil.php & tentang_kami.php
        // Catatan: Jika di tabel Anda nama kolom id-nya adalah 'id_pelanggan', ubah $userDitemukan['id_user'] menjadi $userDitemukan['id_pelanggan']
        $_SESSION['id_user']        = isset($userDitemukan['id_user']) ? $userDitemukan['id_user'] : $userDitemukan['id_pelanggan']; 
        $_SESSION['nama_lengkap']   = $userDitemukan['nama_lengkap'];
        
        // Simpan ke localStorage cadangan melalui JS bawaan Anda
        echo "<script>
                localStorage.setItem('namaUser', '" . $userDitemukan['nama_lengkap'] . "');
                alert('Login Berhasil! Selamat Datang Pelanggan, " . $userDitemukan['nama_lengkap'] . "');
                window.location.href = 'pilihan.php';
              </script>";
        exit();
    } else {
        $pesan_error = "Username/Email atau Password Pelanggan Salah!";
    }
}

// 3. PROSES LOGIKA DAFTAR (REGISTER) PELANGGAN
if (isset($_POST['submit_daftar'])) {
    $nama  = mysqli_real_escape_string($koneksi, $_POST['regNama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['regEmail']);
    $pass  = mysqli_real_escape_string($koneksi, $_POST['registerPass']);
    
    // Potong email untuk username otomatis
    $username_otomatis = explode('@', $email)[0];

    // Cek apakah email sudah terdaftar di tb_pelanggan
    $cek_email = mysqli_query($koneksi, "SELECT email FROM tb_pelanggan WHERE email='$email' LIMIT 1");
    
    if (mysqli_num_rows($cek_email) > 0) {
        $pesan_error = "Email ini sudah terdaftar sebagai pelanggan!";
    } else {
        // Masukkan data ke tb_pelanggan menggunakan struktur baru
        $query_insert = "INSERT INTO tb_pelanggan (username, password, nama_lengkap, email) VALUES ('$username_otomatis', '$pass', '$nama', '$email')";
        if (mysqli_query($koneksi, $query_insert)) {
            $user_baru = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan WHERE email='$email' LIMIT 1");
            $data_user_baru = mysqli_fetch_assoc($user_baru);
            
            // --- PERBAIKAN DI SINI JUGA (Untuk Registrasi Langsung Login) ---
            $_SESSION['active_user']    = $data_user_baru;
            $_SESSION['role']           = 'pelanggan';
            $_SESSION['id_user']        = isset($data_user_baru['id_user']) ? $data_user_baru['id_user'] : $data_user_baru['id_pelanggan'];
            $_SESSION['nama_lengkap']   = $data_user_baru['nama_lengkap'];
            
            echo "<script>
                    localStorage.setItem('namaUser', '" . $nama . "');
                    alert('Pendaftaran Berhasil! Selamat Datang, " . $nama . "');
                    window.location.href = 'pilihan.php';
                  </script>";
            exit();
        } else {
            $pesan_error = "Gagal mendaftarkan akun: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marina Food Court - Portal Pelanggan</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary-orange: #e05326; --dark-bg: #121212; --border-color: #2a2a2a; --text-light: #ffffff; --text-muted: #b3b3b3; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--dark-bg); color: var(--text-light); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-wrapper { display: grid; grid-template-columns: 1.1fr 0.9fr; width: 100%; max-width: 1200px; min-height: 650px; margin: 20px; background-color: #161616; border-radius: 30px; overflow: hidden; border: 1px solid var(--border-color); box-shadow: 0 20px 50px rgba(0,0,0,0.5); }
        .login-banner { background: url('baground.jpeg') no-repeat center center/cover; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 50px; text-align: center; }
        .login-banner h2 { font-family: 'Playfair Display', serif; font-size: 3.2rem; line-height: 1.2; text-transform: uppercase; }
        .login-banner p { margin-top: 20px; font-size: 1.1rem; color: rgba(255,255,255,0.8); max-width: 400px; }
        .login-form-container { background-color: #1a1a1a; display: flex; flex-direction: column; justify-content: center; padding: 50px 12%; }
        #registerForm { display: none; }
        .login-header { margin-bottom: 35px; }
        .login-header h3 { font-family: 'Playfair Display', serif; font-size: 2.2rem; margin-bottom: 8px; }
        .login-header p { font-size: 0.9rem; color: var(--text-muted); }
        .input-box { position: relative; margin-bottom: 22px; }
        .input-box input { width: 100%; padding: 16px 50px; background: #242424; border: 1px solid var(--border-color); border-radius: 30px; color: white; outline: none; transition: 0.3s; }
        .input-box input:focus { border-color: var(--primary-orange); }
        .input-box .icon-left, .input-box .toggle-password { position: absolute; top: 50%; transform: translateY(-50%); color: #555; }
        .input-box .icon-left { left: 20px; }
        .input-box .toggle-password { right: 20px; cursor: pointer; }
        .alert { padding: 12px; border-radius: 20px; font-size: 0.9rem; margin-bottom: 20px; text-align: center; }
        .alert-danger { background: rgba(224, 83, 38, 0.2); border: 1px solid var(--primary-orange); color: #ff8a65; }
        .btn-login { width: 100%; padding: 16px; background: var(--primary-orange); border: none; border-radius: 30px; color: white; font-weight: 600; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; }
        .footer-link { text-align: center; margin-top: 30px; font-size: 0.9rem; color: var(--text-muted); }
        .footer-link a { color: var(--primary-orange); text-decoration: none; font-weight: 500; }
        .portal-switch { text-align: center; margin-top: 15px; font-size: 0.85rem; }
        .portal-switch a { color: #81c784; text-decoration: none; font-weight: bold; }
        @media (max-width: 850px) { .login-wrapper { grid-template-columns: 1fr; max-width: 500px; } .login-banner { display: none; } }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-banner">
            <h2>SELAMAT DATANG<br>MARINA FOOD COURT</h2>
            <p>Nikmati kemudahan memesan menu kuliner terfavorit secara instan.</p>
        </div>

        <div class="login-form-container">
            <?php if(!empty($pesan_error)): ?>
                <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
            <?php endif; ?>

            <div id="loginForm">
                <div class="login-header">
                    <h3>Masuk Pelanggan</h3>
                    <p>Silakan masuk untuk memulai pesanan Anda.</p>
                </div>
                <form action="" method="POST">
                    <div class="input-box">
                        <input type="text" name="loginUser" placeholder="Username atau Email Pelanggan" required>
                        <i class="fa-solid fa-user icon-left"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" id="loginPass" name="loginPass" placeholder="Password" required>
                        <i class="fa-solid fa-lock icon-left"></i>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePasswordVisibility('loginPass', this)"></i>
                    </div>
                    <button type="submit" name="submit_masuk" class="btn-login">Masuk</button>
                    <div class="footer-link">
                        Belum punya akun? <a href="javascript:void(0)" onclick="tukarForm('register')">Daftar Akun</a>
                    </div>
                    <div class="portal-switch">
                        Anda Staff Karyawan? <a href="login-staff.php">Klik Masuk Portal Staff</a>
                    </div>
                </form>
            </div>

            <div id="registerForm">
                <div class="login-header">
                    <h3>Daftar Pelanggan</h3>
                    <p>Buat akun pelanggan baru Anda di sini.</p>
                </div>
                <form action="" method="POST">
                    <div class="input-box">
                        <input type="text" name="regNama" placeholder="Nama Lengkap Anda" required>
                        <i class="fa-solid fa-id-card icon-left"></i>
                    </div>
                    <div class="input-box">
                        <input type="email" name="regEmail" placeholder="Alamat Email" required>
                        <i class="fa-solid fa-envelope icon-left"></i>
                    </div>
                    <div class="input-box">
                        <input type="password" id="registerPass" name="registerPass" placeholder="Buat Password" required>
                        <i class="fa-solid fa-lock icon-left"></i>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePasswordVisibility('registerPass', this)"></i>
                    </div>
                    <button type="submit" name="submit_daftar" class="btn-login">Daftar Sekarang</button>
                    <div class="footer-link">
                        Sudah punya akun? <a href="javascript:void(0)" onclick="tukarForm('login')">Masuk di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function tukarForm(tipe) {
            document.getElementById('loginForm').style.display = (tipe === 'register') ? 'none' : 'block';
            document.getElementById('registerForm').style.display = (tipe === 'register') ? 'block' : 'none';
        }
        function togglePasswordVisibility(inputId, eyeIcon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                eyeIcon.className = "fa-solid fa-eye-slash toggle-password";
            } else {
                input.type = "password";
                eyeIcon.className = "fa-solid fa-eye toggle-password";
            }
        }
    </script>
</body>
</html>