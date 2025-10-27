<?php
if (isset($_FILES['file'])) {
    $errors = array();
    $extensions = array("jpg", "jpeg", "png", "gif");
    $fileSizeLimit = 2 * 1024 * 1024; // 2 MB
    $targetdir = "C:/laragon/www/dasarWeb/Pertemuan9/documents/";

    // Pastikan folder tujuan ada
    if (!file_exists($targetdir)) {
        mkdir($targetdir, 0777, true);
    }

    if (!empty($_FILES['file']['name'][0])) {
        $totalFiles = count($_FILES['file']['name']);

        for ($i = 0; $i < $totalFiles; $i++) {
            $file_name = basename($_FILES['file']['name'][$i]);
            $file_tmp = $_FILES['file']['tmp_name'][$i];
            $file_size = $_FILES['file']['size'][$i];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if(in_array($file_ext, $extensions) === false) {
                    $errors[] = "Ekstensi file yang diizinkan adalah JPG, JPEG, PNG, atau GIF.";
                }

                if($file_size > $fileSizeLimit) {
                    $errors[] = 'Ukuran file tidak boleh lebih dari 2 MB';
                }

                if(empty($errors) == true) {
                    move_uploaded_file($file_tmp, "documents/" . $file_name);
                    echo " <br>" . $file_name . " File berhasil diunggah.";
                } else {
                    echo implode(", ", $errors);
                }
            }
        } else {
            echo "Tidak ada file yang diunggah.";
        }
    }
?>