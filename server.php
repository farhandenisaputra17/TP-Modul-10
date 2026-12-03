<?php
// Cek apakah request yang masuk adalah metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Tangkap data 'nama' dari AJAX
    // Menggunakan trim() untuk menghapus spasi di awal/akhir
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    
    // Validasi input: pastikan tidak kosong
    if (empty($nama)) {
        echo "Input nama tidak boleh kosong!";
    } else {
        // Kembalikan response format teks sesuai permintaan
        echo "Halo, " . htmlspecialchars($nama) . "! Selamat datang di AJAX!";
    }
    
} else {
    // Jika bukan POST, beri pesan error
    echo "Akses ditolak.";
}
?>