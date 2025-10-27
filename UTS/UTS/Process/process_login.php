<?php

include "koneksi.php";  

$username = $_POST['username'];
$password = $_POST['password'];

$sqlCheck = "SELECT COUNT(*) FROM users WHERE username = :username AND password = :password";
$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->bindParam(':username', $username);
$stmtCheck->bindParam(':password', $password);
$stmtCheck->execute();
$jmlUser = $stmtCheck->fetchColumn();

$sqlUser = "SELECT user_id FROM users WHERE username = :username";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bindParam(':username', $username);
$stmtUser->execute();
$userID = $stmtUser->fetchColumn();

if ($jmlUser == 1) {
    session_start();
    $_SESSION['user_id'] = $userID;
    $_SESSION['username'] = $username;
    $_SESSION['password'] = $password;
    $_SESSION['status'] = "login";
    header("Location: ../View/riwayatPengajuan.php"); // Redirect ke halaman home
    exit(); // Pastikan script berhenti setelah redirect
} else {
    echo '
        <div class="notif-gagal">
            Username atau password salah, silahkan coba lagi
            <a href="../View/login.php">disini</a>
        </div>
        <style>
            .notif-gagal {
                background-color: #D95F59;
                color: white;
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 5px;
                font-family: Arial, sans-serif;
                text-align: center;
            }
        </style>
    ';
}
?>