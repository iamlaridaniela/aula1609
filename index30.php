<?php
$numero = 28;
echo "Divisores de $numero: ";
for ($i = 1; $i <= $numero; $i++) {
    if ($numero % $i == 0) {
        echo "$i ";
    }
}
?>