<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasar-Dasar PHP</title>
</head>
<body>
<?php

    echo "<h2>Belajar Pemograman PHP</h2>";
//Variable
    $namaSaya = "Nabila Amanada";
    $Nama2 = "Nabila Amanda";
    $alamat  = "Griya Puri Sukatani Taman Akasia";
    $kota = "Tangerang";
    $jurusan = "TKJ";
    $umur = 20;
    $nilai = 100;

    echo "Nama saya adalah : $namaSaya<br>";
    //echo "Nama saya adalah : ".$namaSaya."<br>";
    //echo "Nama saya adalah : ",$namaSaya."<br>";

    echo "Alamat : $alamat<br>";
    echo "Kota : $kota<br>";
    echo "Jurusan : $jurusan<br>";
    echo "Umur : $umur<br>";

 //Percabangan
 if ($umur >= 25) {
    echo "Anda sudah Dewasa<br>";
 }else if ($umur >=15) {
    echo "Anda sudah remaja<br>";
 }else{
    echo "Anda masih Anak-anak<br>";
 }

 //studi kasus 
 if ($nilai >=90 && $nilai<=100){
    echo "Grade A<br>";
 }elseif ($nilai >=80 && $nilai<90) {
    echo "Grade B<br>";
 }

?>
</body>
</html>