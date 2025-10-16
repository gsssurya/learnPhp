<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Menentukan grade nilai mahasiswa.
*/

$nilai = 70;
if($nilai >= 90) {
    echo "Nilai : $nilai, Grade : A" . "<br>";
} elseif($nilai <= 89 && $nilai >= 80){
    echo "Nilai : $nilai, Grade : B" . "<br>";
} elseif($nilai <= 79 && $nilai >= 70){
    echo "Nilai : $nilai, Grade : C" . "<br>";
} elseif($nilai <= 69 && $nilai >= 60){
    echo "Nilai : $nilai, Grade : D" . "<br>";
} elseif($nilai < 60) {
    echo "Nilai : $nilai, Grade : E" . "<br>";
}
?>