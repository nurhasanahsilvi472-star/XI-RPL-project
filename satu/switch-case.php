<?php

$nilai = 85; 

switch (true) {
    case (!is_int($nilai) || $nilai < 0 || $nilai > 100):
        break;

    case ($nilai >= 91):
        echo "Nilai: " . $nilai . "<br>";
        echo "Grade: A";
        break;

    case ($nilai >= 81):
        echo "Nilai: " . $nilai . "<br>";
        echo "Grade: B";
        break;

    case ($nilai >= 71):
        echo "Nilai: " . $nilai . "<br>";
        echo "Grade: C";
        break;

    case ($nilai >= 61):
        echo "Nilai: " . $nilai . "<br>";
        echo "Grade: D";
        break;

    default:
        echo "Nilai: " . $nilai . "<br>";
        echo "Grade: E";
        break;
}