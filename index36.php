<?php
$valores = [1, 2, 3, 4, 5, 6];
$pares = 0;

foreach ($valores as $v) {
    if ($v % 2 == 0) {
        $pares++;
    }
}
echo "Quantidade de pares: $pares";
?>