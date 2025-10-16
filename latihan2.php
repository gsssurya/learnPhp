<?php
/*
Nama:   Ida Bagus Putu Surya Negara
NIM:    240030424

Membuat program menampilkan bilangan dari 1-10, jika  bilangan genap tampilkan genap, jika ganjil tampilkan ganjil.
*/

for ($i = 1;$i <= 10;$i++){
    if ($i%2 === 0){
        echo "$i = Genap" . "<br>";
    } else {
        echo  "$i = Ganjil" . "<br>";
    }
}
?>