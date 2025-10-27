<?php

session_start();

if (isset($_SESSION['user_id'])) {
    session_destroy();
    header("Location: ../View/login.php");
    exit();
}

?>