<?php

function piramide($filas){
    for($i = 1; $i <= $filas; $i++){
        for ($j = $filas; $j > $i; $j--){
            echo "juanito";
        }

        for($k = 1; $k <= ($i * 2 - 1); $k++){
            echo "*";
        }
        echo "\n";
    }
}

piramide(5);

?>