<?php

function sumaPares($numeros){
    $suma = 0;

    foreach($numeros as $num){
        if ($num % 2 == 0){
            $suma += $num;
        }
    }

    echo "La suma de los números pares es: $suma";
}

$lista = [1,2,3,4,5,6,7,8,9];
sumaPares($lista)


?>