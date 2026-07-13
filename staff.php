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
            --staff-blue: #1e40af; 
            --staff-blue-hover: #1d4ed8;
            --dark-bg: #121212;
            --card-bg: #1a1a1a;
            --border-color: #2a2a2a;
            --text-light: #ffffff;
            --text-muted: #b3b3b3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--dark-bg);
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        /* Wrapper Box Belah Dua */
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

        /* Sisi Kiri: Murni Gambar Restoran Full */
        .login-banner {
            background: url('baground.jpeg') no-repeat center center/cover;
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
            text-shadow: 3px 3px 15px rgba(0, 0, 0, 0.8), -3px -3px 15px rgba(0, 0, 0, 0.8);
            color: #ffffff;
        }

        .login-banner p {
            margin-top: 20px;
            font-size: 1.1rem;
            font-weight: 400;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
            color: #ffffff;
            max-width: 420px;
        }

        /* Tag khusus penanda Internal */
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
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.4);
        }

        /* Sisi Kanan: Form Login */
        .login-form-container {
            background-color: #1a1a1a;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px 12%;
        }

        .login-header {
            margin-bottom: 35px;
        }

        .login-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Kotak Input */
        .input-box {
            position: relative;
            margin-bottom: 22px;
        }

        .input-box input {
            width: 100%;
            padding: 16px 24px 16px 50px;
            background: #242424;
            border: 1px solid var(--border-color);
            border-radius: 30px;
            color: white;
            font-size: 0.95rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-box input:focus {
            border-color: var(--staff-blue);
            background: #2a2a2a;
            box-shadow: 0 0 10px rgba(30, 64, 175, 0.15);
        }

        .input-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            transition: 0.3s;
        }

        .input-box input:focus + i {
            color: var(--staff-blue);
        }

        /* Dropdown Pilihan Jabatan */
        .select-box {
            position: relative;
            margin-bottom: 25px;
        }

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
            transition: 0.3s;
        }

        .select-box select:focus {
            border-color: var(--staff-blue);
            color: white;
        }

        .select-box i:first-child {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
        }

        .select-box .fa-chevron-down {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            font-size: 0.8rem;
            pointer-events: none;
        }

        /* Tombol Masuk */
        .btn-login-staff {
            width: 100%;
            padding: 16px;
            background: var(--staff-blue);
            border: none;
            border-radius: 30px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(30, 64, 175, 0.25);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }

        .btn-login-staff:hover {
            background: var(--staff-blue-hover);
            box-shadow: 0 8px 25px rgba(30, 64, 175, 0.4);
            transform: translateY(-2px);
        }

        /* Link Kembali */
        .back-to-main {
            text-align: center;
            margin-top: 35px;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .back-to-main a {
            color: #e05326; /* Diarahkan kembali ke warna oranye khas pelanggan */
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .back-to-main a:hover {
            text-decoration: underline;
        }

        @media (max-width: 850px) {
            .login-wrapper { grid-template-columns: 1fr; max-width: 500px; }
            .login-banner { display: none; }
            .login-form-container { padding: 50px 8%; }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-banner">
            <div class="staff-badge"></div>
            <h2>Sistem Internal<br>Marina Food Court</h2>
            <p>Akses khusus untuk mengelola operasional, kasir, pelayanan waiters, dan laporan owner.</p>
        </div>

        <div class="login-form-container">
            <div class="login-header">
                <h3>Masuk Sistem</h3>
                <p>Gunakan ID internal Anda untuk mengakses dashboard kerja.</p>
            </div>

            <form onsubmit="event.preventDefault(); window.location.href='dashboard.html';">
                
                <div class="input-box">
                    <input type="text" placeholder="ID Pengguna / Username" required>
                    <i class="fa-solid fa-id-badge"></i>
                </div>

                <div class="input-box">
                    <input type="password" placeholder="Password Sistem" required>
                    <i class="fa-solid fa-key"></i>
                </div>
                
                <div class="select-box">
                    <select required>
                        <option value="" disabled selected>Pilih Otoritas Akses</option>
                        <option value="owner">Owner / Pemilik</option>
                        <option value="admin">Admin Sistem</option>
                        <option value="kasir">Kasir (Cashier)</option>
                        <option value="waiters">Waiters / Pelayanan</option>
                    </select>
                    <i class="fa-solid fa-user-shield"></i>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>

                <button type="submit" class="btn-login-staff">Masuk Dashboard</button>
                
                <div class="back-to-main">
                    Ingin Memesan Makanan? <a href="login_pelanggan.html">Masuk Sebagai Pelanggan</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>