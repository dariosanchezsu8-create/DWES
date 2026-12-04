<?php

function emojiAleatorio(array $emojPartido):array{
    shuffle($emojPartido);
    return $emojPartido;
}

function asignacion(array $inicial,int $indice, array $baraja): array{
    $valor="";
    $valor=$baraja[$indice];
    $inicial[$indice]=$valor;
    return $inicial;
}

function comprobar(int $num1, int $num2, array $baraja):bool{
    $valor_uno="";
    $valor_dos="";
    $valor_uno=$baraja[$num1];
    $valor_dos=$baraja[$num2];
    
    if($valor_uno===$valor_dos){
        return true;
    }else{
        return false;
    }
}


?>