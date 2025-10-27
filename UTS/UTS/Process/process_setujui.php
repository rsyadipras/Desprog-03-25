<?php
    include "koneksi.php";
    $user_id = isset($_GET['id']) ? $_GET['id'] : null;

    $sql = "UPDATE pendaftar_beasiswa SET status_seleksi = 'Disetujui' WHERE user_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $user_id);  
    $stmt->execute();

    header("Location: ../View/admin.php");
?>