<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Program menampilkan hanya angka yang habis dibagi 3.
*/
$array = [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20];

foreach ($array as $each){
    if ($each%3 == 0){
        echo $each . "<br>";
        echo "<br>";
    }
}
?>