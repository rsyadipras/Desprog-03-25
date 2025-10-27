<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pendaftaran Beasiswa</title>
    <link rel="stylesheet" href="styleForm.css">
</head>
<body>
    <div class="container">
        <h1>Informasi Pendaftaran Beasiswa</h1>

        <form action="#" method="" enctype="multipart/form-data">
            <?php
            include "../Process/koneksi.php";

            $user_id = $_SESSION['user_id'];

            $sql = "SELECT * FROM pendaftar_beasiswa WHERE user_id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);  // Bind ID sebagai integer
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo '
                <input type="hidden" id="id" name="id" value="' . $result['user_id'] . '">
                <div class="input-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="' . $result['nama_lengkap'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="' . $result['tanggal_lahir'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="sekolah_universitas">Sekolah/Universitas</label>
                    <input type="text" id="sekolah_universitas" name="sekolah_universitas" value="' . $result['sekolah_universitas'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" value="' . $result['jurusan'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="nilai_rata2">Nilai Rata-rata/IPK</label>
                    <input type="number" step="0.01" id="nilai_rata2" name="nilai_rata2" value="' . $result['nilai_rata2'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="penghasilan_orang_tua">Penghasilan Orang Tua</label>
                    <input type="number" id="penghasilan_orang_tua" name="penghasilan_orang_tua" value="' . $result['penghasilan_orang_tua'] . '" disabled>
                </div>
                <div class="input-group">
                    <label for="surat_rekomendasi">Surat Rekomendasi</label>
                    <img src="../Process/' . $result['surat_rekomendasi'] . '" alt="Surat Rekomendasi" style="width: 30%;">
                </div>
                <div class="input-group">
                    <label for="scan_sertifikat">Scan Sertifikat</label>
                    <img src="../Process/' . $result['scan_sertifikat'] . '" alt="Scan Sertifikat" style="width: 30%;">
                </div>
                <a href="riwayatPengajuan.php" class="btn" style="
                    text-decoration: none;
                    width: 100%;
                    padding: 12px;
                    background-color: #4a90e2;
                    color: white;
                    border: none;
                    border-radius: 6px;
                    font-size: 18px;
                    cursor: pointer;
                    transition: background-color 0.3s ease;: 10px;">Kembali</a>

            '
            ?>
        </form>
    </div>
</body>
</html>
