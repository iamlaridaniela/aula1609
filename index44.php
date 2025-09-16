<?php
function fatorial($n) {
    $fat = 1;
    for ($i = $n; $i > 1; $i--) {
        $fat *= $i;
    }
    return $fat;
}
echo fatorial(5);
?>