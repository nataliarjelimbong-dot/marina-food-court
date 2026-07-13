<?php
// 1. MEMULAI SESSION UTK MENANGKAP DATA LOGIN & MEJA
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Marina Food Court</title>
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
            padding-bottom: 100px; /* Tambahan space agar menu bawah tidak tertutup keranjang */
        }

        /* --- SIDEBAR (SISI KIRI) --- */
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

        .user-greeting {
            text-align: center; /* Setengah ke tengah mengikuti desain profil terbaru */
            margin-bottom: 50px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-greeting i {
            font-size: 2.5rem;
            color: #ffb74d;
            margin-bottom: 10px;
            display: inline-block;
        }

        .user-greeting p {
            font-size: 0.85rem;
            color: #ffb74d;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
        }

        .user-greeting h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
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

        /* --- MODIFIKASI TOMBOL LOGOUT KONSISTEN ORANJE --- */
        .sidebar-logout-group {
            margin-top: auto;
        }
        
    /* Styling tombol saat normal */
/* Styling tombol saat normal (Warna orange cerah, tanpa kotak border) */
.sidebar-menu li a.logout-btn, 
aside .sidebar-logout-group a.logout-btn {
    margin-top: 0;
    color: #ff5722 !important; /* Menggunakan warna orange yang lebih tegas/cerah */
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 18px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    border: none !important; /* Menghilangkan kotak border sepenuhnya */
    background: transparent !important; /* Memastikan background tetap transparan */
}
    
/* Styling tombol saat kursor di atasnya (Hover - Teks berubah warna atau sedikit bersinar) */
.sidebar-menu li a.logout-btn:hover, 
aside .sidebar-logout-group a.logout-btn:hover {
    background: transparent !important; /* Tetap tanpa background kotak saat hover */
    color: #ff8a65 !important; /* Warna orange menjadi sedikit lebih muda/terang saat didekati kursor */
    text-shadow: 0 0 8px rgba(255, 87, 34, 0.5); /* Efek glow halus yang elegan */
}

        /* --- AREA KONTEN UTAMA (SISI KANAN) --- */
        main {
            margin-left: 280px;
            flex: 1;
            padding: 40px;
        }

        /* Kategori Tab (Makanan / Minuman) */
        .category-tabs {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
            margin-bottom: 40px;
        }

        .tab-btn {
            padding: 12px 28px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.05);
            color: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .tab-btn.active, .tab-btn:hover {
            background: #ffffff;
            color: #111111;
            border-color: #ffffff;
        }

        /* Kontainer Konten Hidangan */
        .menu-section {
            display: none;
            animation: fadeIn 0.4s ease forwards;
        }

        .menu-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Grid Galeri Menu */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 30px;
        }

        /* Kartu Menu (Glassmorphism) */
        .menu-card {
            background-color: #121212;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Frame Gambar Makanan / Minuman */
        .food-image-placeholder {
            width: 100%;
            height: 160px;
            background-size: cover;
            background-position: center;
            border-radius: 14px;
            margin-bottom: 18px;
        }

        .menu-card h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .food-price {
            font-size: 0.95rem;
            color: #ffb74d;
            font-weight: 500;
            margin-bottom: 16px;
        }

        /* Kontrol Kuantitas Jumlah (+ / -) */
        .quantity-control {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 16px;
        }

        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            font-size: 1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }

        .qty-btn:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .qty-number {
            font-size: 1.1rem;
            font-weight: 600;
            min-width: 25px;
        }

        /* Tombol Pesan */
        .btn-order {
            width: 100%;
            padding: 12px;
            background: transparent;
            border: 1px solid #ffb74d;
            color: #ffb74d;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-order:hover {
            background: #ffb74d;
            color: #111111;
        }

        /* --- FITUR KERANJANG MELAYANG DI BAWAH --- */
        .floating-cart {
            position: fixed;
            bottom: -100px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 800px;
            background: rgba(216, 67, 21, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 999;
            transition: bottom 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .floating-cart.show {
            bottom: 25px;
        }

        .cart-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-icon-wrapper {
            position: relative;
            background: rgba(255, 255, 255, 0.2);
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .cart-badge {
            position: absolute;
            top: -6px;
            right: -6px;
            background: #ffffff;
            color: #d84315;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 50%;
        }

        .cart-text h5 {
            font-size: 1rem;
            font-weight: 600;
        }

        .cart-text p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .btn-checkout-cart {
            background: #ffffff;
            color: #d84315;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }

        .btn-checkout-cart:hover {
            transform: scale(1.03);
            background: #f5f5f5;
        }

        /* --- RESPONSIVE DESIGN (MOBILE) --- */
        @media (max-width: 900px) {
            body { flex-direction: column; }
            aside {
                width: 100%; height: auto; position: relative; padding: 24px;
                border-right: none; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .user-greeting { margin-bottom: 20px; padding-bottom: 15px; }
            .sidebar-menu { flex-direction: row; flex-wrap: wrap; gap: 8px; }
            .sidebar-menu a { padding: 10px 14px; font-size: 0.85rem; }
            .sidebar-menu a.logout-btn { margin-top: 0; }
            main { margin-left: 0; padding: 24px; }
            .floating-cart { width: 95%; padding: 12px 20px; }
        }
    </style>
</head>
<body>

    <aside>
        <div class="user-greeting">
            <i class="fa-solid fa-circle-user"></i>
            <p>Hi, <?php echo htmlspecialchars($role_user); ?></p>
            <h3><?php echo htmlspecialchars($nama_user); ?>!</h3>
        </div>
        <ul class="sidebar-menu">
            <li class="active"><a href="menu.php"><i class="fa-solid fa-utensils"></i> Order Online</a></li>
            <li><a href="profil.php"><i class="fa-regular fa-user"></i> Profile</a></li>
            <li><a href="tentang_kami.php"><i class="fa-solid fa-circle-info"></i> Tentang Kami</a></li>
            
        </ul>
        <div class="sidebar-logout-group">
                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Keluar
                </a>
            </div>
    </aside>

    <main>
        <div class="category-tabs" style="display: flex; justify-content: center; align-items: center; position: relative; width: 100%;">
            <a href="pesan-meja.php" style="position: absolute; top: 0px; left: 0; color: #ffb74d; text-decoration: none; font-weight: 600; font-size: 0.95rem; white-space: nowrap;">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <button class="tab-btn active" onclick="switchCategory('makanan', this)">Makanan</button>
            <button class="tab-btn" onclick="switchCategory('minuman', this)">Minuman</button>
        </div>

        <div id="makanan" class="menu-section active">
            <div class="menu-grid">
                <script>
                    for(let i=1; i<=6; i++) {
                        document.write(`
                            <div class="menu-card" data-nama="Ikan Bakar Paket ${String.fromCharCode(64 + i)}" data-harga="45000">
                                <div class="food-image-placeholder" style="background-image: url('https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?q=80&w=600');"></div>
                                <h4>Ikan Bakar Paket ${String.fromCharCode(64 + i)}</h4>
                                <p class="food-price">Rp 45.000</p>
                                <div class="quantity-control">
                                    <button class="qty-btn" onclick="changeQty(this, -1)"><i class="fa-solid fa-minus"></i></button>
                                    <span class="qty-number">0</span>
                                    <button class="qty-btn" onclick="changeQty(this, 1)"><i class="fa-solid fa-plus"></i></button>
                                </div>
                                <button class="btn-order" onclick="beliLangsung(this)">Pesan</button>
                            </div>
                        `);
                    }
                </script>
            </div>
        </div>

        <div id="minuman" class="menu-section">
            <div class="menu-grid">
                <script>
                    const drinks = [
                        { name: "Jus Jeruk", price: 15000, img: "https://images.unsplash.com/photo-1621506289937-a8e4df240d0b?q=80&w=600" },
                        { name: "Teh Manis", price: 8000, img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=600" },
                        { name: "Kopi Hitam", price: 12000, img: "https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=600" },
                        { name: "Kopi Susu", price: 15000, img: "https://images.unsplash.com/photo-1541167760496-1628856ab772?q=80&w=600" },
                        { name: "Matcha", price: 18000, img: "https://images.unsplash.com/photo-1536256263959-770b48d82b0a?q=80&w=600" },
                        { name: "Cokelat", price: 18000, img: "https://images.unsplash.com/photo-1544787219-7f47ccb76574?q=80&w=600" }
                    ];

                    drinks.forEach(drink => {
                        document.write(`
                            <div class="menu-card" data-nama="${drink.name}" data-harga="${drink.price}">
                                <div class="food-image-placeholder" style="background-image: url('${drink.img}');"></div>
                                <h4>${drink.name}</h4>
                                <p class="food-price">Rp ${drink.price.toLocaleString('id-ID')}</p>
                                <div class="quantity-control">
                                    <button class="qty-btn" onclick="changeQty(this, -1)"><i class="fa-solid fa-minus"></i></button>
                                    <span class="qty-number">0</span>
                                    <button class="qty-btn" onclick="changeQty(this, 1)"><i class="fa-solid fa-plus"></i></button>
                                </div>
                                <button class="btn-order" onclick="beliLangsung(this)">Pesan</button>
                            </div>
                        `);
                    });
                </script>
            </div>
        </div>
    </main>

    <div class="floating-cart" id="floatingCart">
        <div class="cart-info">
            <div class="cart-icon-wrapper">
                <i class="fa-solid fa-basket-shopping"></i>
                <span class="cart-badge" id="cartBadge">0</span>
            </div>
            <div class="cart-text">
                <h5 id="cartTotalItems">0 Item Terpilih</h5>
                <p id="cartTotalPrice">Subtotal: Rp 0</p>
            </div>
        </div>
        <button class="btn-checkout-cart" onclick="kirimSemuaKePembayaran()">
            Lihat Keranjang <i class="fa-solid fa-arrow-right"></i>
        </button>
    </div>

    <script>
        let keranjangBelanja = [];

        function changeQty(button, value) {
            const qtyContainer = button.parentElement.querySelector('.qty-number');
            let currentQty = parseInt(qtyContainer.innerText);
            currentQty += value;
            if (currentQty < 0) currentQty = 0;
            qtyContainer.innerText = currentQty;

            updateDataKeranjang();
        }

        function beliLangsung(button) {
            const card = button.closest('.menu-card');
            const qtyContainer = card.querySelector('.qty-number');
            let currentQty = parseInt(qtyContainer.innerText);
            
            if (currentQty === 0) {
                qtyContainer.innerText = 1;
            }
            
            updateDataKeranjang();
            kirimSemuaKePembayaran();
        }

        function updateDataKeranjang() {
            keranjangBelanja = [];
            let totalItem = 0;
            let subtotalHarga = 0;

            document.querySelectorAll('.menu-card').forEach(card => {
                const nama = card.getAttribute('data-nama');
                const harga = parseInt(card.getAttribute('data-harga'));
                const qty = parseInt(card.querySelector('.qty-number').innerText);

                if (qty > 0) {
                    totalItem += qty;
                    subtotalHarga += (harga * qty);
                    keranjangBelanja.push({ nama, harga, qty });
                }
            });

            const cartElement = document.getElementById('floatingCart');
            if (totalItem > 0) {
                cartElement.classList.add('show');
                document.getElementById('cartBadge').innerText = totalItem;
                document.getElementById('cartTotalItems').innerText = totalItem + " Item Terpilih";
                document.getElementById('cartTotalPrice').innerText = "Subtotal: Rp " + subtotalHarga.toLocaleString('id-ID');
            } else {
                cartElement.classList.remove('show');
            }
        }

        function kirimSemuaKePembayaran() {
            if (keranjangBelanja.length === 0) return;

            // Simpan data porsi piring ke localStorage browser
            localStorage.setItem('mfc_cart', JSON.stringify(keranjangBelanja));
            
            // Menghilangkan spasi liar agar dibaca sempurna oleh XAMPP Apache
            window.location.href = 'pembayaran.php'; 
        }

        // Fungsi Perpindahan Tab Kategori
        function switchCategory(categoryId, element) {
            document.querySelectorAll('.menu-section').forEach(section => {
                section.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            document.getElementById(categoryId).classList.add('active');
            element.classList.add('active');
        }
    </script>
</body>
</html>