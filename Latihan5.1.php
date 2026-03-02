<?php

$nilai = 10;

if ($nilai < 0 || $nilai > 100) {
    echo "Maaf nilai yang diinputkan tidak sesuai";
} elseif ($nilai >= 60) {
    echo "Lulus";
} else {
    echo "Tidak Lulus";
}

?>