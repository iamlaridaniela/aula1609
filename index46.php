<?php
function contarVogais($str) {
    return preg_match_all('/[aeiouAEIOU]/', $str);
}
echo contarVogais("Exemplo de frase");
?>