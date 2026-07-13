<?php
// ==========================================
// 1. KONFIGURASI DATABASE XAMPP (MySQL)
// ==========================================
$db_host = "localhost";
$db_user = "root";     
$db_pass = "";         
$db_name = "db_marina_food_court"; // Sesuai nama database di phpMyAdmin Anda

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// ==========================================
// 2. PROSES SIMPAN DATA SAAT TOMBOL DIKLIK (AJAX POST)
// ==========================================
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $metode_pembayaran = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);
    $catatan           = mysqli_real_escape_string($koneksi, $_POST['catatan_pesanan']);
    $subtotal          = intval($_POST['subtotal_nilai']);
    $pajak             = intval($_POST['pajak_nilai']);
    $total_bayar       = intval($_POST['total_nilai']);
    $detail_item       = mysqli_real_escape_string($koneksi, $_POST['detail_item_json']); 
    $tanggal_transaksi = date("Y-m-d H:i:s");

    // Pastikan nama tabel Anda adalah 'orders' (sesuai tampilan phpMyAdmin Anda)
    $query = "INSERT INTO orders (tanggal, metode_pembayaran, catatan, subtotal, pajak, biaya_layanan, total_bayar, detail_pesanan) 
              VALUES ('$tanggal_transaksi', '$metode_pembayaran', '$catatan', $subtotal, $pajak, 2000, $total_bayar, '$detail_item')";

    if (mysqli_query($koneksi, $query)) {
        echo "SUKSES";
        exit;
    } else {
        echo "GAGAL: " . mysqli_error($koneksi);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Marina Food Court</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- UTAMA & BASE LAYOUT --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: #0b0c10; color: #ffffff; display: flex; min-height: 100vh; }

        /* --- SIDEBAR NAVIGASI --- */
        .sidebar {
            width: 260px; background: rgba(255, 255, 255, 0.03); border-right: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px); padding: 30px 20px; display: flex; flex-direction: column; position: fixed; height: 100vh;
        }
        .user-profile { text-align: center; padding-bottom: 25px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); margin-bottom: 30px; }
        .user-profile i { font-size: 2.5rem; color: #ffb74d; margin-bottom: 10px; }
        .user-profile h3 { font-size: 1.1rem; font-weight: 600; }
        .user-profile p { font-size: 0.8rem; color: rgba(255, 255, 255, 0.5); margin-top: 2px; }
        
        .nav-menu { display: flex; flex-direction: column; gap: 10px; flex-grow: 1; }
        .nav-item {
            display: flex; align-items: center; gap: 15px; padding: 14px 18px;
            color: rgba(255, 255, 255, 0.7); text-decoration: none; border-radius: 12px; font-size: 0.95rem; font-weight: 500; transition: all 0.3s;
        }
        .nav-item:hover, .nav-item.active { background: rgba(216, 67, 21, 0.15); color: #ffb74d; }
        .nav-item.logout { color: #ef5350; margin-top: auto; }
        .nav-item.logout:hover { background: rgba(239, 83, 80, 0.1); color: #f44336; }

        /* --- AREA KONTEN UTAMA --- */
        .main-content { margin-left: 260px; flex-grow: 1; padding: 40px; display: flex; flex-direction: column; }
        .top-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
        .btn-back { 
        color: #ffb74d !important; /* Mengubah warna default tanda panah menjadi orange cerah */
        font-size: 1.5rem; 
        text-decoration: none; 
    transition: all 0.3s ease; 
}
.btn-back:hover { 
    color: #ff8a65 !important; /* Warna orange akan sedikit lebih terang/muda saat kursor mendekat (Hover) */
    transform: translateX(-3px); /* Efek interaktif tambahan: panah sedikit bergeser ke kiri saat di-hover */
}
        .top-categories { display: flex; gap: 15px; }
        .btn-top-cat { padding: 8px 22px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.6); border-radius: 20px; font-size: 0.9rem; text-decoration: none; }

        /* --- LAYOUT PEMBAYARAN --- */
        .checkout-container { display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; width: 100%; max-width: 1000px; margin: 0 auto; }
        .billing-panel, .summary-panel { background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 24px; padding: 30px; backdrop-filter: blur(12px); }
        h2 { font-family: 'Playfair Display', serif; font-size: 1.6rem; margin-bottom: 25px; color: #ffffff; display: flex; align-items: center; gap: 10px; }
        h2 i { color: #ffb74d; font-size: 1.3rem; }

        .payment-methods { display: flex; flex-direction: column; gap: 15px; margin-bottom: 30px; }
        .method-card { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 14px; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; cursor: pointer; transition: all 0.3s ease; }
        .method-card:hover { background: rgba(255, 255, 255, 0.05); border-color: rgba(255, 183, 77, 0.5); }
        .method-card.selected { border-color: #d84315; background: rgba(216, 67, 21, 0.1); }
        .method-info { display: flex; align-items: center; gap: 15px; }
        .method-info i { font-size: 1.5rem; color: #ffb74d; width: 30px; text-align: center; }
        .method-details span { display: block; font-weight: 500; font-size: 0.95rem; }
        .method-details small { color: rgba(255, 255, 255, 0.4); font-size: 0.8rem; }
        
        .radio-dot { width: 18px; height: 18px; border: 2px solid rgba(255, 255, 255, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s; }
        .method-card.selected .radio-dot { border-color: #d84315; }
        .method-card.selected .radio-dot::after { content: ''; width: 10px; height: 10px; background-color: #d84315; border-radius: 50%; }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 0.85rem; color: rgba(255, 255, 255, 0.6); margin-bottom: 8px; }
        .input-group input { width: 100%; padding: 12px 16px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 10px; color: white; font-size: 0.95rem; }
        .input-group input:focus { outline: none; border-color: #d84315; }

        .order-items { display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px; max-height: 180px; overflow-y: auto; padding-right: 5px; }
        .item-row { display: flex; justify-content: space-between; font-size: 0.9rem; color: rgba(255, 255, 255, 0.8); }
        .item-left { display: flex; gap: 10px; }
        .item-qty { color: #ffb74d; font-weight: 600; }
        
        .divider { border-top: 1px solid rgba(255, 255, 255, 0.1); margin: 20px 0; }
        .price-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 0.9rem; color: rgba(255, 255, 255, 0.6); }
        .price-row.total { font-size: 1.2rem; color: white; font-weight: 700; margin-top: 15px; }
        .price-row.total .total-price { color: #ffb74d; }

        .btn-pay { width: 100%; padding: 15px; background-color: #d84315; color: white; border: none; border-radius: 14px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 6px 20px rgba(216, 67, 21, 0.3); margin-top: 15px; }
        .btn-pay:hover { background-color: #ff5722; transform: translateY(-2px); }

        /* ==========================================
           MODAL NOTIFIKASI MODERN (NEW CSS)
           ========================================== */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); backdrop-filter: blur(8px);
            display: flex; justify-content: center; align-items: center;
            z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.3s ease-in-out;
        }
        .modal-overlay.show { opacity: 1; visibility: visible; }

        .modal-box {
            background: #15161e; border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px; padding: 35px 30px; text-align: center;
            max-width: 420px; width: 90%; box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            transform: scale(0.8); transition: all 0.3s ease-in-out;
        }
        .modal-overlay.show .modal-box { transform: scale(1); }

        .modal-icon-container {
            width: 80px; height: 80px; background: rgba(255, 183, 77, 0.1);
            border: 2px dashed #ffb74d; border-radius: 50%; display: flex;
            align-items: center; justify-content: center; margin: 0 auto 20px;
        }
        .modal-icon-container i { font-size: 2.5rem; color: #ffb74d; animation: pulse 2s infinite; }

        .modal-box h4 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: #ffffff; margin-bottom: 12px; }
        .modal-box p { font-size: 0.95rem; color: rgba(255, 255, 255, 0.6); line-height: 1.5; margin-bottom: 25px; }
        
        .modal-btn {
            background: #d84315; color: white; border: none; padding: 12px 30px;
            border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(216, 67, 21, 0.3); width: 100%;
        }
        .modal-btn:hover { background: #ff5722; }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="user-profile">
            <i class="fa-solid fa-circle-user"></i>
            <h3>Hi, Selamat Datang!</h3>
            <p>Pelanggan Setia Marina</p>
        </div>
        <div class="nav-menu">
            <a href="menu.php" class="nav-item active"><i class="fa-solid fa-utensils"></i> Order Online</a>
            <a href='profil.php' class="nav-item"><i class="fa-regular fa-user"></i> Profile</a>
            <a href='tentang_kami.php' class="nav-item"><i class="fa-regular fa-circle-question"></i> Tentang Kami</a>
            <a href="index.php" class="nav-item logout"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="top-header">
            <a href="menu.php" class="btn-back"><i class="fa-solid fa-arrow-left-long"></i></a>
            <div class="top-categories">
                <span class="btn-top-cat">Kasir & Pembayaran</span>
            </div>
        </div>

        <div class="checkout-container">
            <div class="billing-panel">
                <h2><i class="fa-solid fa-credit-card"></i> metode Pembayaran</h2>
                <div class="payment-methods">
                    <div class="method-card selected" data-method="QRIS / E-Wallet" onclick="selectPayment(this)">
                        <div class="method-info">
                            <i class="fa-solid fa-qrcode"></i>
                            <div class="method-details">
                                <span>QRIS / E-Wallet</span>
                                <small>Gopay, OVO, Dana, LinkAja</small>
                            </div>
                        </div>
                        <div class="radio-dot"></div>
                    </div>

                    <div class="method-card" data-method="Transfer Bank (VA)" onclick="selectPayment(this)">
                        <div class="method-info">
                            <i class="fa-solid fa-bank"></i>
                            <div class="method-details">
                                <span>Transfer Bank (VA)</span>
                                <small>BCA, Mandiri, BNI, BRI</small>
                            </div>
                        </div>
                        <div class="radio-dot"></div>
                    </div>

                    <div class="method-card" data-method="Bayar Tunai di Kasir" onclick="selectPayment(this)">
                        <div class="method-info">
                            <i class="fa-solid fa-shop"></i>
                            <div class="method-details">
                                <span>Bayar Tunai di Kasir</span>
                                <small>Sebutkan nomor meja / ID pesanan</small>
                            </div>
                        </div>
                        <div class="radio-dot"></div>
                    </div>
                </div>

                <div class="input-group">
                    <label><i class="fa-regular fa-comment-dots"></i> Catatan Pesanan (Opsional)</label>
                    <input type="text" id="catatanInput" placeholder="Contoh: Sambal dipisah, es batu sedikit...">
                </div>
            </div>

            <div class="summary-panel">
                <h2><i class="fa-solid fa-receipt"></i> Ringkasan Pesanan</h2>
                <div class="order-items" id="orderItemsContainer"></div>

                <div class="divider"></div>

                <div class="price-row">
                    <span>Subtotal Makanan</span>
                    <span id="subtotalPrice">Rp 0</span>
                </div>
                <div class="price-row">
                    <span>Pajak Resto (10%)</span>
                    <span id="taxPrice">Rp 0</span>
                </div>
                <div class="price-row">
                    <span>Biaya Layanan</span>
                    <span id="servicePrice">Rp 2.000</span>
                </div>

                <div class="divider"></div>

                <div class="price-row total">
                    <span>Total Bayar</span>
                    <span class="total-price" id="totalPrice">Rp 0</span>
                </div>

                <button class="btn-pay" id="btnPay" onclick="processPayment()">Selesaikan Pembayaran</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="customAlertModal">
        <div class="modal-box">
            <div class="modal-icon-container">
                <i class="fa-solid fa-store"></i>
            </div>
            <h4>Pesanan Diterima!</h4>
            <p>Silakan lakukan dan selesaikan pembayaran Anda di Kasir Marina Food Court dengan menyebutkan nama akun atau ID Anda.</p>
            <button class="modal-btn" onclick="tutupDanRedirect()">Oke, Mengerti</button>
        </div>
    </div>

<script>
    let nilaiSubtotal = 0; let nilaiPajak = 0; let nilaiTotal = 0; let dataKeranjangRaw = [];

    function selectPayment(element) {
        const activeMethod = document.querySelector('.method-card.selected');
        if (activeMethod) activeMethod.classList.remove('selected');
        element.classList.add('selected');
    }

    function formatRupiah(angka) {
        return 'Rp ' + angka.toLocaleString('id-ID');
    }

    function hitungDanTampilkanPesanan() {
        let dataLokal = localStorage.getItem('mfc_cart');
        if (!dataLokal || dataLokal === '[]') {
            const dataPancingan = [{ nama: "Ikan Bakar Paket A", harga: 45000, qty: 1 }];
            localStorage.setItem('mfc_cart', JSON.stringify(dataPancingan));
            dataLokal = localStorage.getItem('mfc_cart');
        }

        dataKeranjangRaw = JSON.parse(dataLokal);
        const container = document.getElementById('orderItemsContainer');
        nilaiSubtotal = 0; let htmlKonten = '';

        dataKeranjangRaw.forEach(item => {
            const totalHargaPerMenu = item.harga * item.qty;
            nilaiSubtotal += totalHargaPerMenu;
            htmlKonten += `
                <div class="item-row">
                    <div class="item-left"><span class="item-qty">${item.qty}x</span><span>${item.nama}</span></div>
                    <span>${formatRupiah(totalHargaPerMenu)}</span>
                </div>`;
        });

        if(container) container.innerHTML = htmlKonten;
        nilaiPajak = Math.round(nilaiSubtotal * 0.10);
        nilaiTotal = nilaiSubtotal + nilaiPajak + 2000;

        document.getElementById('subtotalPrice').innerText = formatRupiah(nilaiSubtotal);
        document.getElementById('taxPrice').innerText = formatRupiah(nilaiPajak);
        document.getElementById('totalPrice').innerText = formatRupiah(nilaiTotal);
    }

    // --- FUNGSI PROSES PEMBAYARAN YANG DIUBAH ALURNYA ---
    function processPayment() {
        const metodeTerpilih = document.querySelector('.method-card.selected').getAttribute('data-method');
        const catatanTekstual = document.getElementById('catatanInput').value;
        const buttonPay = document.getElementById('btnPay');

        buttonPay.disabled = true;
        buttonPay.innerText = "Memproses...";

        const dataForm = new FormData();
        dataForm.append('metode_pembayaran', metodeTerpilih);
        dataForm.append('catatan_pesanan', catatanTekstual);
        dataForm.append('subtotal_nilai', nilaiSubtotal);
        dataForm.append('pajak_nilai', nilaiPajak);
        dataForm.append('total_nilai', nilaiTotal);
        dataForm.append('detail_item_json', JSON.stringify(dataKeranjangRaw));

        // 1. Kirim data ke database di background menggunakan fetch AJAX
        fetch('pembayaran.php', { method: 'POST', body: dataForm })
        .then(response => response.text())
        .then(hasil => {
            if (hasil.trim() === "SUKSES") {
                // Bersihkan data keranjang belanja lokal
                localStorage.removeItem('mfc_cart'); 
                
                // 2. LANGSUNG MUNCIULKAN MODAL NOTIFIKASI KASIR
                document.getElementById('customAlertModal').classList.add('show');
            } else {
                alert("Gagal menyimpan ke database: " + hasil);
                buttonPay.disabled = false; 
                buttonPay.innerText = "Selesaikan Pembayaran";
            }
        })
        .catch(err => {
            alert("Gagal terhubung ke server.");
            buttonPay.disabled = false; 
            buttonPay.innerText = "Selesaikan Pembayaran";
        });
    }

    // Fungsi pengalihan setelah menekan tombol di Pop-up menuju ke menu.php
    function tutupDanRedirect() {
        document.getElementById('customAlertModal').classList.remove('show');
        window.location.href = 'menu.php'; // Diarahkan kembali ke file menu utama PHP Anda
    }

    document.addEventListener('DOMContentLoaded', hitungDanTampilkanPesanan);
</script>
</body>
</html>