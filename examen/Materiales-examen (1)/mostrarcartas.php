<?php
session_start();
require_once 'funciones.php';

$inicial=[
    "boca_abajo.jpg",
    "boca_abajo.jpg",
    "boca_abajo.jpg",
    "boca_abajo.jpg",
    "boca_abajo.jpg",
    "boca_abajo.jpg"
];

if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['btn'])){
        $inicial=asignacion($inicial,$_POST['btn'],$_SESSION['baraja']);
        $_SESSION['levantadas']++;    
    }
}else{  
    if(!isset($_SESSION['baraja'])){
                $baraja=[
            "copas_02.jpg",
            "copas_05.jpg",
            "copas_03.jpg",
            "copas_02.jpg",
            "copas_05.jpg",
            "copas_03.jpg"
        ];
        $_SESSION['baraja']= emojiAleatorio($baraja);
        }
        if(!isset($_SESSION['levantadas'])){
        $cartasLevantadas=0;
        $_SESSION['levantadas']=$cartasLevantadas;
    }
    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mostrarcartas.php</title>
</head>
<body>
    <h1>Bienvenid@,<?= $_SESSION['login']; ?></h1>    
    <label><b>Cartas Levantadas: </b><input type="text" name="levantada" value="<?= $_SESSION['levantadas']; ?>"></label>
    <br></br>
    <br></br>
    <form action="" method="POST">
        <button type="submit" name="btn" value="0">Levantar carta 1</button>
        <button type="submit" name="btn" value="1">Levantar carta 2</button>
        <button type="submit" name="btn" value="2">Levantar carta 3</button>
        <button type="submit" name="btn" value="3">Levantar carta 4</button>
        <button type="submit" name="btn" value="4">Levantar carta 5</button>
        <button type="submit" name="btn" value="5">Levantar carta 6</button>
    </form>
    <br></br>
    <form action="resultado.php" method="POST">    
        <label><b>Pareja: </b><input type="text" name="input1"></label>  
        <input type="text" name="input2"></label>
        <button type="submit" name="btnCheck">Comprobar</button>
    </form>
    <br></br>
    <table>
        <tr>
            <?php
                foreach($inicial as $imagen){
            ?>
        <td><img src="<?= $imagen; ?>" width="120px" height="170px"></td>

            <?php
                }
            ?>
    </tr>
</body>
</html>