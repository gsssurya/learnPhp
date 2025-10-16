<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Membuat function untuk luas lingkaran
*/

function hitungLuasLingkaran($jari){
    $luas = 3.14 * $jari * $jari;
    return $luas;
}
echo "Luas lingkaran dengan jari-jari 7 adalah " . hitungLuasLingkaran(7);
?>