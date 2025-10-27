<!-- <?php
// $nilai = [85, 92, 78, 64, 90, 75, 88, 79, 70, 96];

// sort($nilai);

// array_shift($nilai); 
// array_shift($nilai); 

// array_pop($nilai); 
// array_pop($nilai);

// $total_nilai = array_sum($nilai);

// echo "Nilai: " . implode(", ", $nilai) . "<br>";
// echo "Total nilai setelah mengabaikan dua nilai tertinggi dan terendah: " . $total_nilai;
?> -->
<?php
$nilai = [80, 90, 75, 85, 95, 70, 60, 100];
sort($nilai); // urutkan dari kecil ke besar

$total = 0;
$jumlahElemen = count($nilai);

for ($i = 0; $i < $jumlahElemen; $i++) {
    if ($i >= 2 && $i < $jumlahElemen - 2) {
        $total += $nilai[$i];
    }
}

echo "Total nilai setelah membuang 2 nilai tertinggi & 2 nilai terendah: $total";
?>
