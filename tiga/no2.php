<?php

$angka = [
    [21, 22, 23, 24, 25],
    [31, 32, 33, 34, 35],
    [41, 42, 43, 44, 45]
];

for ($i = 0; $i < count($angka); $i++) {
    for ($j = 0; $j < count($angka[$i]); $j++) {
        if ($j == 0 || $j == count($angka[$i]) - 1) {
            echo $angka[$i][$j];
            if ($j == 0) echo " ";
        }
    }
    
    if ($i == 0) {
        echo ", ";
    } elseif ($i == 1) {
        echo " dan ";
    }
}

?>