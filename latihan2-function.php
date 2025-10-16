<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Membuat funtion menghitung nilai akhir dan beri status lulus(nilai akhir >= 70) atau tidak
*/

function hitungNilaiAkhir($tugas, $uts, $uas){
    $nilaiAkhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);
    $status = '';
    if($nilaiAkhir >= 70){
        $status = 'Lulus';
    } else {
        $status = 'Tidak Lulus';
    }
    echo "Nilai Akhir: $nilaiAkhir <br>";
    echo "Status: $status <br>"; 
}
hitungNilaiAkhir(70, 80, 40);
?>