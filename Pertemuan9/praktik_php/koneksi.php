<?php
// Konfigurasi koneksi ke database
$host = "localhost";     // server database (biasanya localhost)
$user = "root";          // username MySQL (default: root)
$pass = "admin123";              // password MySQL (kosong di Laragon/XAMPP)
$db   = "prakwebdb"; // nama database kamu

// Membuat koneksi ke MySQL
$connect = mysqli_connect($host, $user, $pass, $db);

// Mengecek apakah koneksi berhasil
if (!$connect) {
    die("Koneksi gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil!"; // Aktifkan ini untuk debugging
}
?>
