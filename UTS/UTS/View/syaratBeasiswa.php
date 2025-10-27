<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat Pendaftaran Beasiswa</title>
    <link rel="stylesheet" href="styleSyarat.css">
</head>
<body>
    <div class="container">
        <h1>Syarat Pendaftaran Beasiswa Masyarakat Cerdas</h1>
        <img src="Assets/syarat.jpg" alt="" srcset="">
        <h3>Persyaratan Umum</h3>
        <ul class="general-requirements">
            <li>Warga Negara Indonesia (dibuktikan dengan KTP atau Kartu Pelajar).</li>
            <li>Pelajar atau mahasiswa aktif di perguruan tinggi.</li>
            <li>Memiliki prestasi akademik yang baik (nilai rata-rata minimal 8,0 atau IPK minimal 3,5).</li>
            <li>Berpartisipasi dalam kegiatan sosial atau organisasi (dibuktikan dengan sertifikat atau surat rekomendasi).</li>
            <li>Menyertakan formulir pendaftaran yang telah diisi dengan lengkap dan benar.</li>
        </ul>

        <h3>Persyaratan Khusus</h3>
        <ul class="specific-requirements">
            <li><strong>Prestasi Akademik:</strong>
                <ul>
                    <li>Nilai rata-rata minimal 8,0 untuk siswa SMP/SMA atau IPK minimal 3,5 untuk mahasiswa.</li>
                    <li>Menyertakan fotokopi rapor atau transkrip nilai terbaru.</li>
                </ul>
            </li>
            <li><strong>Penghasilan Orang Tua:</strong>
                <ul>
                    <li>Pendapatan gabungan orang tua/wali maksimal Rp 5.000.000,- per bulan.</li>
                    <li>Menyertakan surat keterangan penghasilan orang tua atau slip gaji.</li>
                </ul>
            </li>
            <li><strong>Surat Rekomendasi:</strong>
                <ul>
                    <li>Surat rekomendasi dari guru, dosen, atau kepala sekolah/rektor yang menjelaskan keaktifan siswa/mahasiswa.</li>
                </ul>
            </li>
            <li><strong>Surat Pernyataan:</strong>
                <ul>
                    <li>Menyertakan surat pernyataan tidak sedang menerima beasiswa dari pihak lain, ditandatangani di atas materai Rp 10.000,-.</li>
                </ul>
            </li>
            <li><strong>Proses Seleksi:</strong>
                <ul>
                    <li>Lulus seleksi administratif dan wawancara.</li>
                    <li>Wawancara dilakukan secara daring atau tatap muka (jika memungkinkan).</li>
                </ul>
            </li>
        </ul>

        <a class="btn" href="<?php echo isset($_SESSION['username']) ? 'riwayatPengajuan.php' : 'login.php'; ?> ">Daftar Sekarang</a>
    </div>
</body>
</html>
