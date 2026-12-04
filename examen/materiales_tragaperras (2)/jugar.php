<?php
session_start();
require_once 'bd.php';
require_once 'funciones.php';
$con=conectar();

if($_SERVER['REQUEST_METHOD']==="POST"){
    $listaDef=[];
    $_SESSION['tiradas']++;
    $_SESSION['creditos']--;
    $listaDef=emojiAleatorio(emojisDisponibles(NUM_RODILLOS,$_SESSION['frutas']));
    $_SESSION['listaDef']=$listaDef;

}else{
     $valor=0;
     $listaDef=[];
     $_SESSION['listaDef']=$listaDef;
    if(!isset($_SESSION['tiradas'])){
        $tiradas=0;
        $_SESSION['tiradas']=$tiradas;
    }
    if(!isset($_SESSION['creditos'])){
        $_SESSION['creditos']=CREDITOS_INICIALES;
    }
    $frutas=[
        "img/cereza.png","img/limon.png",
        "img/sandia.png","img/uva.png"
    ];
    $_SESSION['frutas']=$frutas;
    $listaDef=array_slice($frutas,0,3);
    $_SESSION['listaDef']=$listaDef;
    $frutasCreditos=[
        "img/cereza.png"=>2,
        "img/limon.png"=>4,
        "img/uva.png"=>6,
        "img/sandia.png"=>10,
        "Dos iguales"=>1
    ];
    $_SESSION['frutaCreditos']=$frutasCreditos;
}

?>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Partida</title>
    <link rel="stylesheet" href="css.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .contenedor { display: flex; gap: 60px; align-items: flex-start; }
        .creditos { color: #1565c0; font-size: 20px; font-weight: bold; margin: 0; }
        .maquina { background: #263238; border-radius: 14px; padding: 16px; display: inline-flex; gap: 18px; }
        .rodillo { background: #fff; border-radius: 8px; width: 140px; height: 136px;
                   display: flex; align-items: center; justify-content: center; }
        .rodillo img { width: 110px; height: 110px; }
        .premios { border-collapse: collapse; }
        .premios td { border: 1px solid #888; padding: 4px 12px; }
        .premios img { width: 32px; height: 32px; }
        .gana { color: #2e7d32; } .pareja { color: #ef6c00; } .nada { color: #c62828; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="contenedor">
        <div>
            <h1>Bienvenido/a, <?= $_SESSION['nom']; ?></h1>
            <div class="maquina">
                <?php
                    foreach($_SESSION['listaDef'] as $fruta){

                ?>
                <div class="rodillo"><img src="<?= $fruta; ?>"></div>
                <?php
                    }
                ?>
            </div>
            <h2 class="gana"></h2>
            <?php
                $valor=calcularPremio($_SESSION['listaDef'] ?? [],$_SESSION['frutaCreditos']);
                $texto="";
                if($valor>1){
                    $texto="¡TRES IGUALES! Ganas ".$valor." créditos";
                    $_SESSION['creditos']=$_SESSION['creditos']+$valor;    
                }elseif ($valor==1){
                    $texto="Dos Iguales";
                    $_SESSION['creditos']=$_SESSION['creditos']+$valor;    
                }else{
                   $texto="Sin premio";
                }
            ?>
            <p><?= $texto;?></p>
            <form method="post" action="jugar.php">
                <input type="submit" name="tirar" value="TIRAR">
            </form>
    
            <form method="post" action="guardar.php">
                <input type="submit" name="cobrar" value="COBRAR">
            </form>
        </div>
        <div>
            <p class="creditos">Créditos: <?= $_SESSION['creditos']; ?></p>
            <p>Tiradas: <?=$_SESSION['tiradas']; ?></p>
            <h3>Tabla de premios</h3>
            <table class="premios">
                <?php

                    foreach($_SESSION['frutaCreditos'] as $clave =>$valor){
                        if($clave ==="Dos iguales"){        
                    ?>
                    <tr><td><?=$clave;?></td><td><?=$valor;?></td></tr>
                <?php
                      }else{
                ?>

                <tr><td><img src="<?= $clave; ?>"> × 3</td><td><?=$valor;?></td></tr>
                <?php
                    }
                    }
                    ?>
            </table>
        </div>
    </div>
</body>
</html>
