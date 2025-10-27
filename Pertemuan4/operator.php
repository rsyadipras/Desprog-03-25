<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b;

echo "Hasil penjumlahan " . $a . " dengan " . $b . " adalah " . $hasilTambah . "<br>";
echo "Hasil pengurangan " . $a . " dengan " . $b . " adalah " . $hasilKurang . "<br>";
echo "Hasil perkalian " . $a . " dengan " . $b . " adalah " . $hasilKali . "<br>";
echo "Hasil pembagian " . $a . " dengan " . $b . " adalah " . $hasilBagi . "<br>";
echo "Hasil sisa bagi " . $a . " dengan " . $b . " adalah " . $sisaBagi . "<br>";
echo "Hasil pangkat " . $a . " dengan " . $b . " adalah " . $pangkat . "<br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "<br>Hasil perbandingan apakah " . $a . " sama dengan " . $b . " ? " . var_export($hasilSama, true) . "<br>";
echo "Hasil perbandingan apakah " . $a . " tidak sama dengan " . $b . " ? " . var_export($hasilTidakSama, true) . "<br>";
echo "Hasil perbandingan apakah " . $a . " lebih kecil dari " . $b . " ? " . var_export($hasilLebihKecil, true) . "<br>";
echo "Hasil perbandingan apakah " . $a . " lebih besar dari " . $b . " ? " . var_export($hasilLebihBesar, true) . "<br>";
echo "Hasil perbandingan apakah " . $a . " lebih kecil atau sama dengan " . $b . " ? " . var_export($hasilLebihKecilSama, true) . "<br>";
echo "Hasil perbandingan apakah " . $a . " lebih besar atau sama dengan " . $b . " ? " . var_export($hasilLebihBesarSama, true) . "<br>";

$hasilAnd = $a && $b;
$hasilOr = $a || $b;
$hasilNotA = !$a;
$hasilNotB = !$b;

echo "<br>Hasil AND antara " . $a . " dan " . $b . " adalah " . var_export($hasilAnd, true) . "<br>";
echo "Hasil OR antara " . $a . " dan " . $b . " adalah " . var_export($hasilOr, true) . "<br>";
echo "Hasil NOT untuk " . $a . " adalah " . var_export($hasilNotA, true) . "<br>";
echo "Hasil NOT untuk " . $b . " adalah " . var_export($hasilNotB, true) . "<br>";


$a += $b;
$a = $b;
$a *= $b;
$a /= $b;
$a %= $b;

echo "<br>Hasil setelah a += b adalah " . $a . "<br>";
echo "Hasil setelah a = b adalah " . $a . "<br>";
echo "Hasil setelah a *= b adalah " . $a . "<br>";
echo "Hasil setelah a /= b adalah " . $a . "<br>";
echo "Hasil setelah a %= b adalah " . $a . "<br>";

$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "Hasil identik antara a dan b adalah " . var_export($hasilIdentik, true) . "<br>";
echo "Hasil tidak identik antara a dan b adalah " . var_export($hasilTidakIdentik, true) . "<br>";

?>