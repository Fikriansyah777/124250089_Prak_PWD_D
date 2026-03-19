<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $kategori = $_POST['kategori'];
    $sesi = (int)$_POST['sesi'];

    // Data Biaya (Array) 
    $biaya_kategori = [
        "Paket Bawahan" => 100000,
        "Paket Karyawan" => 150000,
        "Paket Atasan" => 200000
    ];

    // Hitung Total (Operator & Percabangan) 
    $harga_per_sesi = $biaya_kategori[$kategori];
    $subtotal = $harga_per_sesi * $sesi;
    
    // Diskon jika ambil lebih dari 2 sesi
    $diskon = ($sesi > 2) ? (0.1 * $subtotal) : 0;
    $total_akhir = $subtotal - $diskon;

    // Redirect ke halaman sukses dengan membawa data (Halaman Sukses Registrasi) [cite: 11]
    header("Location: sukses.php?nama=$nama&kategori=$kategori&total=$total_akhir&sesi=$sesi");
    exit();
}
?>