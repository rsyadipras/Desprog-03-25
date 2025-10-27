<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pendaftaran Beasiswa</title>
    <link rel="stylesheet" href="styleForm.css">
</head>
<body>
    <div class="container">
        <h1>Form Pendaftaran Beasiswa</h1>
        <form action="../Process/process_pendaftaran.php" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="input-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
            </div>
            <div class="input-group">
                <label for="sekolah_universitas">Sekolah/Universitas</label>
                <input type="text" id="sekolah_universitas" name="sekolah_universitas" required>
            </div>
            <div class="input-group">
                <label for="jurusan">Jurusan</label>
                <input type="text" id="jurusan" name="jurusan">
            </div>
            <div class="input-group">
                <label for="nilai_rata2">Nilai Rata-rata/IPK</label>
                <input type="number" step="0.01" id="nilai_rata2" name="nilai_rata2" required>
            </div>
            <div class="input-group">
                <label for="penghasilan_orang_tua">Penghasilan Orang Tua</label>
                <input type="number" id="penghasilan_orang_tua" name="penghasilan_orang_tua" required>
            </div>
            <div class="input-group">
                <label for="scan_sertifikat">Surat Rekomendasi</label>
                <input type="file" id="surat_rekomendasi" name="surat_rekomendasi" accept="image/*" required>
            </div>
            <div class="input-group">
                <label for="scan_sertifikat">Upload Satu Sertifikat Terbaikmu(JPG/PNG)</label>
                <input type="file" id="scan_sertifikat" name="scan_sertifikat" accept="image/*" required>
            </div>
            <button type="submit" class="btn">Daftar</button>
        </form>
    </div>
</body>
</html>
