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



function calcularPremio(array $tirada , array $premios):int{
    if (empty($tirada) || empty($premios)) {
        return 0;
    }   
    $pareja=$tirada[0]==$tirada[1];
    $pareja_dos=$tirada[1]==$tirada[2];
    $pareja_tres=$tirada[0]==$tirada[2];
        if($pareja && $pareja_dos){
            $img=$tirada[0];
            return $premios[$img]?? 0;
            }
        if($pareja || $pareja_dos || $pareja_tres){
            $imagen=$pareja ? $tirada[0] : $tirada[1];
            return 1 ;
        }
        return 0;
}

function guardarPartida($con,$creditosFinal,$creditosInicial,$partida,$tiradas,$nombreUsu){
    $balance=$creditosFinal-$creditosInicial;
    $sql="UPDATE jugadores SET tiradas = tiradas + ?, partidas = partidas + ?, balance = balance + ? WHERE nombre = ?";
        $stmt=$con->prepare($sql);
        $stmt->bind_param("iiis",$tiradas,$partida,$balance, $nombreUsu);
        $stmt->execute();
    $codigo=$stmt->get_result();
    return $codigo;
}
?>
