<?php
session_start();
require_once 'conexion.php';
$con=conectar();
$error="";
if($_SERVER['REQUEST_METHOD']==="POST"){
if($_SESSION['monedas']<0){
    $_SESSION['monedas']=0;
}
    $stmt = $con->prepare("UPDATE usuarios SET rondas = rondas + ?, puntos_totales = puntos_totales + ?, lotes_ganados=lotes_ganados + ? WHERE nombre = ?");
    $rondas = 1;
    $stmt->bind_param("iiis", $rondas, $_SESSION['pto'], $_SESSION['lotesWin'], $_SESSION['nom']);
    $stmt->execute();
    $error="Guardado correctamente";          

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cerrar_ronda.php</title>
</head>
<body>
    <h1>Ronda finalizada - <?= $_SESSION['nom']; ?></h1>
    <h2>Resumen de la ronda</h2>
    <p>Monedas restantes: <?= $_SESSION['monedas']; ?></p>
    <p>Puntos sumados en la ronda: <?= $_SESSION['pto']; ?></p>
    <p>Lotes ganados: <?= $_SESSION['lotesWin']; ?></p>
    <p><?= $error; ?></p>



    <a href="ranking.php">Estadisticas del juego</a>    <a href="ronda.php">Nueva ronda</a>
</body>
</html>