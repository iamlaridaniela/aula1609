<?php
$a = 10;
$b = 5;
$op = '+';

switch ($op) {
    case '+':
        echo $a + $b;
        break;
    case '-':
        echo $a - $b;
        break;
    case '*':
        echo $a * $b;
        break;
    case '/':
        echo $b != 0 ? $a / $b : "Divisão por zero!";
        break;
    default:
        echo "Operação inválida";
}
echo "\n";
?>