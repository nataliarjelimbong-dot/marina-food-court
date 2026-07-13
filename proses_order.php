<?php
// Hubungkan ke database & Session Anda
include 'koneksi.php';
session_start();

// Deteksi nama dari session login pelanggan Anda
$nama_pelanggan = "Nataliarje limbong"; // Default jika session kosong
if (isset($_SESSION['nama_pelanggan'])) {
    $nama_pelanggan = $_SESSION['nama_pelanggan'];
} elseif (isset($_SESSION['nama_lengkap'])) {
    $nama_pelanggan = $_SESSION['nama_lengkap'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Generate ID Transaksi Otomatis
    $id_penjualan = "TRX-" . date('Ymd') . "-" . rand(1000, 9999);
    $tanggal_penjualan = date('Y-m-d H:i:s');
    
    // Tangkap data dari form halaman pilihan Anda
    $sumber = "Website"; 
    $total_harga = 50000; // Contoh nominal dummy awal
    $status = "Proses";  
    $metode_pembayaran = "Tunai";

    // QUERY UTAMA: Pastikan nama kolom (id_penjualan, tanggal_penjualan, dst) SAMA PERSIS dengan di phpMyAdmin
    $query_simpan = "INSERT INTO penjualan (id_penjualan, tanggal_penjualan, nama_pelanggan, sumber, total_harga, status, metode_pembayaran) 
                     VALUES ('$id_penjualan', '$tanggal_penjualan', '$nama_pelanggan', '$sumber', '$total_harga', '$status', '$metode_pembayaran')";

    if ($conn->query($query_simpan)) {
        // Jika berhasil, muncul notifikasi sukses
        echo "<script>
                alert('Berhasil! Orderan masuk ke database. Silakan cek halaman Penjualan Admin.');
                window.location.href='pilihan.php';
              </script>";
        exit();
    } else {
        // JIKA GAGAL, script ini akan memunculkan letak error kolom databasenya
        echo "<h3>Gagal menyimpan ke database! Error detail:</h3>";
        echo $conn->error;
        echo "<br><br><a href='pilihan.php'>Kembali</a>";
    }
} else {
    echo "Akses langsung dilarang. Silakan lakukan order dari halaman pilihan.";
}
?>