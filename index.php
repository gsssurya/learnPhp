<?php

/*Variabel dan tipe data
$nama = 'Surya';    //String
$umur = 19;         //Integer
$tinggi = 1.75;     //Float
$mahasiswa = true;  //Boolean
$hoby = ['main gitar', 'olahraga']; //Array
$mhs1 = new Mahasiswa("Surya", "230102001"); //Object

echo "Halo, nama saya $nama, umur saya $hoby[0] tahun." . "<br>";

if ($umur > 0) {
    echo "GusSurya";
} elseif ($umur < 10) {
    echo "Bikuren";
}*/

/*$nama = 'Ida Bagus Putu Surya Negara';
$ipk = 4.00;
$umur = 19;
$array = ['Jose', 'Krisna', 'GusSurya'];

echo $nama . "<br>";
echo "Nama mahasiswa : $nama" . "<br>";
echo "IPK : $ipk" . "<br>";
//var_dump($umur);


for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}

echo "<br>";

$j = 1;
while ($j <= 5) {
    echo "Benar";
    $j++;
}

echo "<br>";

$k = 1;
do {
    echo "Do";
    $k++;
} while ($k <= 5);

echo "<br>";

foreach ($array as $nama){
    echo $nama . "<br>";
}*/

//Function
function hello($nama){
    echo "hello $nama, selamat datang di dunia!";
}
//hello('Gussurya');

function hitungluasPersegi($sisi){
    $luas = $sisi * $sisi;
    return $luas;
}
//echo "Luas sisi persegi dengan sisi 4 adalah " . hitungluasPersegi(4);

function salam($nama = "Pengunjung") { //Nilai default nama adalah pengunjung
    echo "Halo, $nama!<br>";
}
//salam();

function hitungKeliling($panjang, $lebar) {
    return 2 * ($panjang + $lebar);
}
function tampilHasil($panjang, $lebar) {
    $keliling = hitungKeliling($panjang, $lebar);
    echo "Keliling persegi panjang adalah: $keliling";
}
tampilHasil(10, 2);
?>