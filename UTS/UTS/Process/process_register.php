<?php
    include "koneksi.php";

    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $level = 1;

    $sqlCheck = "SELECT COUNT(*) FROM users WHERE username = :username";
    $stmtCheck = $conn->prepare($sqlCheck);
    $stmtCheck->bindParam(':username', $username);
    $stmtCheck->execute();
    $jmlUser = $stmtCheck->fetchColumn();

    if ($jmlUser == 0) {
        $sqlInsert = "INSERT INTO users (email, username, password, level) VALUES (:email, :username, :password, :level)";
        $stmtInsert = $conn->prepare($sqlInsert);
        $stmtInsert->bindParam(':email', $email);
        $stmtInsert->bindParam(':username', $username);
        $stmtInsert->bindParam(':password', $password);
        $stmtInsert->bindParam(':level', $level);
            
        $stmtInsert->execute();

        echo '
            <div class="notif-berhasil">
                Pendaftaran berhasil, silahkan login
                <a href="../View/login.php">disini</a>
            </div>
            <style>
                .notif-berhasil {
                    background-color: #525CEB;
                    color: white;
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 5px;
                    font-family: Arial, sans-serif;
                    text-align: center;
                }
            </style>
        ';
    } else {
        echo '
            <div class="notif-gagal">
                Username sudah terdaftar, silahkan login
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