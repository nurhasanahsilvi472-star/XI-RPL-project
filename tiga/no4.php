<?php

$angka = [
    [21, 22, 23, 24, 25],
    [31, 32, 33, 34, 35],
    [41, 42, 43, 44, 45]
];

$index1 = $angka[0];
$index2 = $angka[2];


for ($i = 0; $i < count($angka); $i++){
    echo "<br>";

     for ($x = 0; $x < count($angka[$i]); $x++) {
        if($x == 0 || $x == count($angka[$i])-4){
            echo $angka[$i][$i]. " " ;
        }
}
echo "<br>";
}

