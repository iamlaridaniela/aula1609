<?php
function somaDiagonalPrincipal($matriz) {
    $soma = 0;
    for ($i = 0; $i < 3; $i++) {
        $soma += $matriz[$i][$i];
    }
    return $soma;
}

// Exemplo de uso:
$matriz = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

echo somaDiagonalPrincipal($matriz); // Saída: 15
?>