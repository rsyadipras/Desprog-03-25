<?php
    $Siswa = [
        ['Alice', 85],
        ['Bob', 92],
        ['Charlie', 78],
        ['David', 64],
        ['Eva', 90]
    ];

    $totalNilai = 0;
    // cari total nilai
    foreach ($Siswa as $nilai) {
        $totalNilai += $nilai[1];
    }

    $avgNilai = $totalNilai / count($Siswa);
    echo "Nilai rata-rata siswa adalah $avgNilai <br>";

    foreach ($Siswa as $nilai) {
        if ($nilai[1] > $avgNilai) {
            echo "Nama: $nilai[0], Nilai: $nilai[1] <br>";
        }
    }
?>