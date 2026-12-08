<?php
session_start();
require_once 'conexion.php';
$con=conectar();
    $sql="SELECT nombre,rondas, puntos_totales, lotes_ganados FROM usuarios ORDER BY puntos_totales DESC, lotes_ganados ASC";
    $stmt=$con->prepare($sql);
    $stmt->execute();
    $resultado=$stmt->get_result();
    $filas = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>estadisticas.php</title>
</head>
<body>
    <h1>Rankin de Subasta Express -Usuario: <?= $_SESSION['nom']; ?></h1>
 <table style="border:3px solid black;">
        <tr>
            <td style="border:3px solid black;">Nombre</td>
            <td style="border:3px solid black;">Rondas</td>
            <td style="border:3px solid black;">Lotes Ganados</td>
            <td style="border:3px solid black;">Puntos Totales</td>
        </tr>
        <?php
            foreach($filas as $datos){

                $estilo="";
                if($_SESSION['nom']==$datos['nombre']){
                    $estilo="background-color:#fff3b0;";
                }
                ?>
        <tr style="<?= $estilo; ?>">
            <td style="border:3px solid black;"><?= $datos['nombre']; ?></td>
            <td style="border:3px solid black;"><?= $datos['rondas']; ?></td>
            <td style="border:3px solid black;"><?= $datos['lotes_ganados']; ?></td>
            <td style="border:3px solid black;"><?= $datos['puntos_totales']; ?></td>
            <?php
            }
            ?>
        </tr>
</table>
<br></br>
    <a href="salir.php">Cerrar Sesión</a>
   <a href="ronda.php">Volver a jugar</a>
</body>
</html>