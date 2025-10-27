<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="Assets/logo_beasiswa.png">
    <title>Beasiswa Masyarakat Cerdas 2024</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">
            <img src="Assets/logo_beasiswa.png" alt="Logo">
        </div>
        <nav>
            <ul>
                <li><a href="landingPage.php">Beranda</a></li>
                <li><a href="<?php echo isset($_SESSION['username']) ? 'riwayatPengajuan.php' : 'login.php'; ?> ">Pengajuan</a></li>
            </ul>
        </nav>
        <div class="auth-links">
            <a href="../Process/logout.php" class="login">Logout</a>
        </div>
    </header>

    <!-- Main Banner -->
    <section class="banner">
        <div class="banner-content">
            <h1>Apa Itu Beasiswa Masyarakat Cerdas?</h1>
            <p>Beasiswa Masyarakat Cerdas adalah program pemberian bantuan pendidikan yang bertujuan untuk mendukung siswa dan mahasiswa berprestasi yang berasal dari keluarga dengan keterbatasan ekonomi, agar dapat melanjutkan pendidikan dengan lebih baik dan meraih masa depan yang cerah.</p>
        </div>
        <div class="banner-image">
            <img src="Assets/mhs.png" alt="Beasiswa">
        </div>
    </section>

    <!-- Tujuan -->
    <section class="goals">
        <h2>Tujuan dari Beasiswa Masyarakat Cerdas</h2>
        <img src="Assets/sosialisasi.jpeg" style="width: 30vw;">
        <ul>
            <li>Meningkatkan akses pendidikan bagi anak-anak bangsa yang berprestasi namun terkendala secara finansial.</li>
            <li>Mendorong lahirnya generasi cerdas yang mampu berkontribusi pada pembangunan masyarakat dan bangsa.</li>
            <li>Membantu mengurangi angka putus sekolah dan mendorong keberlanjutan studi hingga perguruan tinggi.</li>
            <li>Memotivasi siswa dan mahasiswa untuk terus berprestasi di bidang akademik dan non-akademik.</li>
        </ul>
    </section>

    <!-- Daftar Beasiswa -->
    <section class="scholarships">
        <h2>Daftar Beasiswa</h2>
        <div class="scholarship-list">
            <div class="scholarship-item">
                <img src="Assets/sd.jpg" height="170px">
                <h3>Beasiswa SD/SMP</h3>
                <p>Memberikan bantuan kepada siswa sekolah dasar dan menengah pertama untuk mendukung kebutuhan dasar pendidikan, seperti buku, seragam, dan alat penunjang pendidikan lainnya.</p>
                <a href="syaratBeasiswa.php" class="cta-button">Syarat Pendaftaran</a>
            </div>
            <div class="scholarship-item">
                <img src="Assets/sma.jpg" height="170px">
                <h3>Beasiswa SMA/SMK</h3>
                <p>Diperuntukkan bagi siswa SMA/SMK (kelas 10–12) untuk membantu pembiayaan pendidikan, termasuk persiapan menghadapi ujian nasional dan seleksi masuk perguruan tinggi.</p>
                <a href="syaratBeasiswa.php" class="cta-button">Syarat Pendaftaran</a>
            </div>
            <div class="scholarship-item">
                <img src="Assets/pt.jpg" height="170px">
                <h3>Beasiswa Kuliah</h3>
                <p>Beasiswa ini memberikan bantuan finansial kepada mahasiswa di tingkat perguruan tinggi (S1) untuk membantu biaya kuliah, buku, dan kebutuhan akademik lainnya.</p>
                <a href="syaratBeasiswa.php" class="cta-button">Syarat Pendaftaran</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Beasiswa Masyarakat Cerdas</p>
    </footer>

    <script>
        $(document).ready(function() {
            $('header *').hide().fadeIn(1000);

            $('.banner-content').hide().slideDown(1000);

            $('.scholarship-item').hover(
                function() {
                    $(this).animate({ marginTop: '-10px' }, 200);
                },
                function() {
                    $(this).animate({ marginTop: '0px' }, 200);
                }
            );
        });
    </script>
</body>
</html>
