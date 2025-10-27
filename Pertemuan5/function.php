<?php
    function perkenalan($nama, $salam = "Assalamualaikum") {
        echo $salam . ", ";
        echo "Perkenalan, nama saya " . $nama . "<br>";
        echo "Senang berkenalan dengan Anda<br>";
    }

    // Memanggil fungsi yang sudah dibuat
    perkenalan("Hamdana", "Assalamualaikum");

    echo "<hr>";

    $saya = "Adi";
    $ucapanSalam = "Selamat pagi";

    // memanggil lagi tanpa mengisi parameter salam
    perkenalan($saya);
?>