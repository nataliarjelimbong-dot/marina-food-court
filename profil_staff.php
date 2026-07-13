<?php
// 1. Hubungkan ke database (menggunakan koneksi.php sesuai folder project Anda)
include 'koneksi.php';

// 2. Mulai session untuk membaca staff yang sedang login
session_start();

// Mengambil ID staff dari session login secara otomatis. Default set ke 1 jika belum login.
$user_id = $_SESSION['user_id'] ?? 1; 

$pesan_sukses = "";
$pesan_error = "";

// 3. PROSES KETIKA TOMBOL "SIMPAN PERUBAHAN" DIKLIK (POST METHOD)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $posisi = mysqli_real_escape_string($conn, $_POST['posisi']);
    $nama_foto_baru = "";

    // Logika Proses Upload Foto Profil Staff
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $target_dir = "uploads/";
        
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES["foto_profil"]["name"], PATHINFO_EXTENSION);
        $nama_foto_baru = "staff_" . $user_id . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $nama_foto_baru;
        $allow_types = array('jpg', 'png', 'jpeg', 'gif');

        if (in_array(strtolower($file_extension), $allow_types)) {
            if (move_uploaded_file($_FILES["foto_profil"]["tmp_name"], $target_file)) {
                // UPDATE data menggunakan nama kolom tb_staff Anda yang asli
                $sql_update = "UPDATE tb_staff SET nama_lengkap='$nama', posisi_staff='$posisi', foto='$nama_foto_baru' WHERE id_staff='$user_id'";
            } else {
                $pesan_error = "Gagal mengunggah foto ke folder penyimpanan.";
            }
        } else {
            $pesan_error = "Format file salah! Hanya diperbolehkan format JPG, JPEG, PNG, dan GIF.";
        }
    } else {
        // UPDATE data tanpa mengganti foto
        $sql_update = "UPDATE tb_staff SET nama_lengkap='$nama', posisi_staff='$posisi' WHERE id_staff='$user_id'";
    }

    // Jalankan perintah update ke database
    if (empty($pesan_error)) {
        if ($conn->query($sql_update)) {
            $pesan_sukses = "Profil staff berhasil diperbarui!";
        } else {
            $pesan_error = "Gagal menyimpan perubahan ke database: " . $conn->error;
        }
    }
}

// 4. AMBIL DATA STAFF DARI DATABASE BERDASARKAN ID_STAFF
$query_user = $conn->query("SELECT * FROM tb_staff WHERE id_staff = '$user_id'");
$data_user = $query_user->fetch_assoc();

// Cek ketersediaan foto profil staff
$foto_profil = "default_avatar.png"; 
if (!empty($data_user['foto']) && file_exists("uploads/" . $data_user['foto'])) {
    $foto_profil = "uploads/" . $data_user['foto'];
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
        .brand-logo { margin-bottom: 40px; padding-bottom: 25px; border-bottom: 1px solid rgba(255, 255, 255, 0.1);  text-align: center;
}
        .brand-logo p { font-size: 0.85rem; color: #ffb74d; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px;  text-align: center;
}
        .brand-logo h3 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 700; line-height: 1.2; letter-spacing: 0.5px;   text-align: center;}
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

        .profile-content-card {
            background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 24px;
            padding: 50px; display: flex; flex-direction: column; align-items: center; gap: 30px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); max-width: 800px; margin: 0 auto; width: 100%;
        }

        .avatar-section { display: flex; flex-direction: column; align-items: center; gap: 16px; }
        .avatar-circle {
            width: 130px; height: 130px; border-radius: 50%; background: rgba(255, 255, 255, 0.1); border: 2px dashed rgba(255, 255, 255, 0.3);
            display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden;
        }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-circle i { font-size: 4rem; color: rgba(255, 255, 255, 0.4); }

        .upload-btn {
            background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.15); padding: 8px 18px; border-radius: 20px;
            font-size: 0.85rem; font-weight: 500; color: rgba(255, 255, 255, 0.8); cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px;
        }
        .upload-btn:hover { background: rgba(255, 255, 255, 0.15); color: #ffffff; border-color: #ffb74d; }
        .upload-btn input[type="file"] { display: none; }

        .info-form { width: 100%; display: flex; flex-direction: column; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group label { font-size: 0.9rem; color: #ffb74d; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-group input {
            width: 100%; padding: 14px 18px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; color: #ffffff; font-size: 1rem; outline: none; transition: all 0.3s;
        }
        .form-group input:focus { border-color: #d84315; background: rgba(255, 255, 255, 0.08); box-shadow: 0 0 10px rgba(216, 67, 33, 0.1); }

        .btn-save {
            background: #d84315; border: none; color: #ffffff; padding: 14px; border-radius: 12px; font-weight: 600; font-size: 1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(216, 67, 21, 0.2); margin-top: 10px;
        }
        .btn-save:hover { background: #bf360c; transform: translateY(-2px); }

        .alert { padding: 12px 20px; border-radius: 10px; font-size: 0.95rem; width: 100%; text-align: center; font-weight: 500; }
        .alert-success { background: rgba(76, 175, 80, 0.2); border: 1px solid #4caf50; color: #81c784; }
        .alert-error { background: rgba(239, 83, 80, 0.2); border: 1px solid #ef5350; color: #ef5350; }

        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside { width: 100%; height: auto; position: relative; padding: 24px; border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
            .brand-logo { margin-bottom: 20px; padding-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar-menu a { padding: 10px 14px; font-size: 0.85rem; }
            main { margin-left: 0; padding: 24px; }
            .profile-header { flex-direction: column; align-items: flex-start; gap: 15px; }
            .profile-content-card { padding: 30px 20px; }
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
            <li><a href="feedback.php"><i class="fa-regular fa-comment-dots"></i> Feedback</a></li>
            <li class="active"><a href="profil_staff.php"><i class="fa-regular fa-user"></i> Profil</a></li>
            <li><a href="logout.php" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a></li>
        </ul>
    </aside>

    <main>
        <div class="profile-header">
            <h1>PROFIL SAYA</h1>
            <div class="header-profile-box">
                <i class="fa-solid fa-user-gear"></i>
                <span><?= strtoupper(htmlspecialchars($data_user['posisi_staff'] ?? 'STAFF')) ?></span>
            </div>
        </div>

        <div class="profile-content-card">
            
            <?php if(!empty($pesan_sukses)): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $pesan_sukses ?></div>
            <?php endif; ?>
            <?php if(!empty($pesan_error)): ?>
                <div class="alert alert-error"><i class="fa-solid fa-circle-xmark"></i> <?= $pesan_error ?></div>
            <?php endif; ?>

            <form action="profil_staff.php" method="POST" enctype="multipart/form-data" class="info-form">
                
                <div class="avatar-section">
                    <div class="avatar-circle">
                        <?php if($foto_profil != "default_avatar.png"): ?>
                            <img id="preview-foto" src="<?= $foto_profil ?>" alt="Foto Profil Staff">
                        <?php else: ?>
                            <i class="fa-solid fa-user" id="icon-avatar"></i>
                            <img id="preview-foto" src="" alt="Foto Profil Staff" style="display:none;">
                        <?php endif; ?>
                    </div>
                    <label class="upload-btn">
                        <i class="fa-solid fa-camera"></i> Ubah Foto
                        <input type="file" name="foto_profil" accept="image/*" onchange="previewImage(this);">
                    </label>
                </div>
                
                <div class="form-group">
                    <label for="admin-name">Nama Staff :</label>
                    <input type="text" name="nama" id="admin-name" value="<?= htmlspecialchars($data_user['nama_lengkap'] ?? '') ?>" placeholder="Masukkan nama lengkap Anda" required>
                </div>
                
                <div class="form-group">
                    <label for="admin-role">Posisi / Jabatan :</label>
                    <input type="text" name="posisi" id="admin-role" value="<?= htmlspecialchars($data_user['posisi_staff'] ?? '') ?>" placeholder="Masukkan posisi kerja Anda" required>
                </div>

                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </form>

        </div>
    </main>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    var img = document.getElementById('preview-foto');
                    var icon = document.getElementById('icon-avatar');
                    
                    if(icon) icon.style.display = 'none';
                    img.src = e.target.result;
                    img.style.display = 'block';
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>