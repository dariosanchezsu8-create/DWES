<?php
function emojisDisponibles(int $num, array $a):array{
    $emojPartido=[];

    for($i=0;$i<$num;$i++){
        $emojPartido[]=$a[$i];
    }
    return $emojPartido;

}

function emojiAleatorio(array $emojPartido):array{
    $aleatorio=[];

    for($i=0;$i<count($emojPartido);$i++){
        $indice=rand(0,count($emojPartido)-1);
        $aleatorio[]=$emojPartido[$indice];
    }
    return $aleatorio;
}

?>