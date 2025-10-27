<?php
    // Lokasi menyimpan file yang diunggah
    $targetDirectory = "C:/laragon/www/dasarWeb/Pertemuan9/documents/";
    $allowedExtensions = array("jpg", "jpeg", "png", "gif");
    // Periksa apakah direktori penyimpanan ada, jika tidak maka buat
    if(!file_exists($targetDirectory)) {
        mkdir($targetDirectory, 0777, true);
    }

    if($_FILES['files']['name'][0]) {
        $totalFiles = count($_FILES['files']['name']);
    
        // Loop melalui semua file yang diunggah
        for($i = 0; $i < $totalFiles; $i++) {
            $fileName = $_FILES['files']['name'][$i];
            $targetFilePath = $targetDirectory . $fileName;
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);

            // Validasi 1: Cek apakah file adalah gambar
            if(!in_array($fileExtension, $allowedExtensions)) {
                echo "File '$fileName' bukan gambar. Format yang diperbolehkan: jpg, jpeg, png, gif.<br>";
                break;
            }
            //Pindahkan file yang diunggah ke direktori penyimpanan
            if(move_uploaded_file($_FILES['files']['tmp_name'][$i], $targetFilePath)) {
                echo "File '$fileName' berhasil diunggah.<br>";
            } else {
                echo "Gagal mengunggah file '$fileName'.<br>";
            }
        }
    } else {
        echo "Tidak ada file yang diunggah.";
    }
?>