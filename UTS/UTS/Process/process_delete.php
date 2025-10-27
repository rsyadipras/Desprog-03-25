<?php
    session_start();

    include "koneksi.php";

    $user_id = $_SESSION['user_id'];

    $sql = "DELETE FROM pendaftar_beasiswa WHERE user_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);  
    $stmt->execute();

    header("Location: ../View/riwayatPengajuan.php");
?>