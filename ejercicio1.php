<?php

function listaInvertida($numeros){
    $invertida = array_reverse($numeros);
    echo "Lista original: ";
    print_r($numeros);

    echo "Lista invertida: ";
    print_r($invertida);
}

$lista = [1, 2, 3, 4, 5, 6, 7, 8, 9];
listaInvertida($lista);

?>