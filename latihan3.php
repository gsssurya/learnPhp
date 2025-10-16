<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Menampilkan semua nama dan beri nomor urut.
*/

$nama = ['GusSurya', 'Dayu Peri', 'Jose', 'Krisna', 'Bikuren', 'Dirga', 'Fauzi'];
$no = 1;
foreach ($nama as $namaMhs){
    echo "$no. $namaMhs" . "<br>";
    $no++; 
}
?>