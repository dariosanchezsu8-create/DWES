<?php
session_start();
require_once 'funciones.php';
require_once 'bd.php';
$con=conectar();
if($_SERVER['REQUEST_METHOD']==="POST"){
    $resultado=guardarPartida($con,$_SESSION['creditos'],CREDITOS_INICIALES,1,$_SESSION['tiradas'],$_SESSION['nom']);
    $_SESSION['resultado']=$resultado;
}   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>guardar.php</title>
    <link rel="stylesheet" href="css.css">

</head>
<body>
    <h1>RESULTADOS PARTIDAS</h1>
    <?php
    if($_SESSION['creditos']>=0){
     ?>
    <p>Has ganado <?=$_SESSION['creditos']; ?> creditos</p>
    <?php
        }else{
    ?>
    <p>Has perdido <?=$_SESSION['creditos']; ?> creditos</p>
    <?php
        }
    ?>
    <p></p>
    <form action="estadisticas.php" method="POST">
       <button> Estadisticas</button>
    </form>
</body>
</html>