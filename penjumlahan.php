<?php
// penjualan 3 produk x 4 minggu
$A = [[10,15,8,15], [5,7,8,9], [20,18,21,25]];
$B = [[8,9,14,10], [6,4,6,5], [15,20,25,19]];
$C = [];

for ($b = 0; $b < 3; $b++) {
    for ($k = 0; $k < 4; $k++) {
        $C[$b][$k] = $A[$b][$k] + $B[$b][$k];
    }
}

foreach ($C as $baris) {
    echo implode("\t", $baris) . "\n";
}
