<?php
session_start();
require_once 'bd.php';
$con=conectar();
if($_SERVER['REQUEST_METHOD']==="POST"){
    $sql = "SELECT nombre, tiradas, partidas, balance
    FROM jugadores
    ORDER BY balance DESC";
    $stmt=$con->prepare($sql);
    $stmt->execute();
    $filas=$stmt->get_result();
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estadisticas.php</title>
    <link rel="stylesheet" href="css.css">

</head>
<body>
    <h1>Estadísticas - usuario: <?=$_SESSION['nom']; ?> </h1>
    <table style="border:3px solid black;">
        <tr>
            <td style="border:3px solid black;">jugador</td>
            <td style="border:3px solid black;">Partidas</td>
            <td style="border:3px solid black;">Tiradas</td>
            <td style="border:3px solid black;">Balance</td>
        </tr>
            <?php
                foreach($filas as $datos){
                    
                $estilo="";
                if($_SESSION['nom']==$datos['nombre']){
                    $estilo="background-color:#fff3b0;";
                }
            ?>
        <tr style="<?= $estilo; ?>">
            <td style="border:3px solid black;"><?= $datos['nombre'];?></td>
            <td style="border:3px solid black;"><?= $datos['partidas'];?></td>
            <td style="border:3px solid black;"><?= $datos['tiradas'];?></td>
            <td style="border:3px solid black;"><?= $datos['balance'];?></td>
            <?php
                }
            ?>
        </tr>
    </table>
    <a href="salir.php">Volver a jugar</a>
</body>
</html>

