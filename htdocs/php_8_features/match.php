<?php

    $busca = 11;
/*
    $resultado = match ($busca) {
        "1" => "Encontrou o valor 1" ,
        1 => "Encontrou o número 1" ,
        default => "Não encontrou",
    };

    echo $resultado;
    echo "<hr>";
**/
    //Com lógica 

    $resultado = match (true) {
        $busca < 20 => "a busca é menor que 20" ,
        $busca > 20 => "A busca é maior que 20" ,
        $busca = 20 => "A busca é igual a 20" ,
        default => "Não encontrou",
    };

    echo $resultado;