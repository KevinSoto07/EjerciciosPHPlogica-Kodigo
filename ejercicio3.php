<?php

function frecuenciaCaracteres($texto){
    $frecuencia = [];

    for($i = 0; $i < strlen($texto); $i++){
        $caracter = $texto[$i];

        if(isset($frecuencia[$caracter])){
            $frecuencia[$caracter]++;
        } else{
            $frecuencia[$caracter] = 1;
        }
    }

    echo "Frecuencia de caracteres: ";
    foreach($frecuencia as $car => $cant){
        echo "el caracter '$car' aparece $cant veces, ";
    }
}

frecuenciaCaracteres("juanito pablito");

?>