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

        <form action="../Process/process_update.php" method="POST" enctype="multipart/form-data">
            <?php
            include "../Process/koneksi.php";

            $user_id = $_SESSION['user_id'];

            $sql = "SELECT * FROM pendaftar_beasiswa WHERE user_id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);  // Bind ID sebagai integer
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            echo '
                <div class="input-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="' . $result['nama_lengkap'] . '">
                </div>
                <div class="input-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="' . $result['tanggal_lahir'] . '">
                </div>
                <div class="input-group">
                    <label for="sekolah_universitas">Sekolah/Universitas</label>
                    <input type="text" id="sekolah_universitas" name="sekolah_universitas" value="' . $result['sekolah_universitas'] . '">
                </div>
                <div class="input-group">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan" value="' . $result['jurusan'] . '">
                </div>
                <div class="input-group">
                    <label for="nilai_rata2">Nilai Rata-rata/IPK</label>
                    <input type="number" id="nilai_rata2" name="nilai_rata2" value="' . $result['nilai_rata2'] . '">
                </div>
                <div class="input-group">
                    <label for="penghasilan_orang_tua">Penghasilan Orang Tua</label>
                    <input type="number" id="penghasilan_orang_tua" name="penghasilan_orang_tua" value="' . $result['penghasilan_orang_tua'] . '">
                </div>
                <div class="input-group">
                <label for="scan_sertifikat">Surat Rekomendasi</label>
                <input type="file" id="surat_rekomendasi" name="surat_rekomendasi" accept="image/*" value="' . $result['scan_sertifikat'] . '" required>
                </div>
                <div class="input-group">
                    <label for="scan_sertifikat">Upload Satu Sertifikat Terbaikmu(JPG/PNG)</label>
                    <input type="file" id="scan_sertifikat" name="scan_sertifikat" accept="image/*" value="' . $result['scan_sertifikat'] . '" required>
                </div>
                <button type="submit" class="btn">Update</button>
            '
            ?>
        </form>
    </div>
</body>
</html>
