<?php
    // Memulai sesi
    session_start();
    
    include "koneksi.php";

    // Mengambil data dari form
    $nama_lengkap = $_POST['nama_lengkap'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $sekolah_universitas = $_POST['sekolah_universitas'];
    $jurusan = $_POST['jurusan'];
    $nilai_rata2 = $_POST['nilai_rata2'];
    $penghasilan_orang_tua = $_POST['penghasilan_orang_tua'];
    
    // Pastikan user_id ada di session
    if (!isset($_SESSION['user_id'])) {
        die('User ID tidak ditemukan di session.');
    }
    $user_id = $_SESSION['user_id'];

    // Cek dan upload surat rekomendasi
    if (isset($_FILES['surat_rekomendasi']) && $_FILES['surat_rekomendasi']['error'] == 0) {
        $surat_rekomendasi_name = basename($_FILES['surat_rekomendasi']['name']);
        $surat_rekomendasi_path = 'uploads/' . $surat_rekomendasi_name;

        // Pindahkan file ke folder uploads
        if (!move_uploaded_file($_FILES['surat_rekomendasi']['tmp_name'], $surat_rekomendasi_path)) {
            die('Gagal mengupload surat rekomendasi.');
        }
    } else {
        die('Gagal mengupload surat rekomendasi. Error: ' . $_FILES['surat_rekomendasi']['error']);
    }

    // Cek dan upload scan sertifikat
    if (isset($_FILES['scan_sertifikat']) && $_FILES['scan_sertifikat']['error'] == 0) {
        $scan_sertifikat_name = basename($_FILES['scan_sertifikat']['name']);
        $scan_sertifikat_path = 'uploads/' . $scan_sertifikat_name;

        // Pindahkan file ke folder uploads
        if (!move_uploaded_file($_FILES['scan_sertifikat']['tmp_name'], $scan_sertifikat_path)) {
            die('Gagal mengupload sertifikat.');
        }
    } else {
        die('Gagal mengupload sertifikat. Error: ' . $_FILES['scan_sertifikat']['error']);
    }

    // Query untuk memasukkan data ke dalam database
    $sql = "UPDATE pendaftar_beasiswa 
            SET nama_lengkap = :nama_lengkap, 
                tanggal_lahir = :tanggal_lahir, 
                sekolah_universitas = :sekolah_universitas, 
                jurusan = :jurusan, 
                nilai_rata2 = :nilai_rata2, 
                penghasilan_orang_tua = :penghasilan_orang_tua, 
                surat_rekomendasi = :surat_rekomendasi, 
                scan_sertifikat = :scan_sertifikat
            WHERE user_id = :user_id"; // Menentukan baris yang akan diupdate berdasarkan user_id


    $stmt = $conn->prepare($sql);

    // Mengikat parameter ke query
    $stmt->bindParam(':user_id', $user_id);
    $stmt->bindParam(':nama_lengkap', $nama_lengkap);
    $stmt->bindParam(':tanggal_lahir', $tanggal_lahir);
    $stmt->bindParam(':sekolah_universitas', $sekolah_universitas);
    $stmt->bindParam(':jurusan', $jurusan);
    $stmt->bindParam(':nilai_rata2', $nilai_rata2);
    $stmt->bindParam(':penghasilan_orang_tua', $penghasilan_orang_tua);
    $stmt->bindParam(':surat_rekomendasi', $surat_rekomendasi_path); // Perbaiki ini
    $stmt->bindParam(':scan_sertifikat', $scan_sertifikat_path); // Perbaiki ini

    // Menjalankan query
    if ($stmt->execute()) {
        header("Location: ../View/riwayatPengajuan.php");
    } else {
        echo "Terjadi kesalahan saat mendaftar: " . implode(", ", $stmt->errorInfo());
    }
?>
