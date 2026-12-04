<?php
session_start();
require_once 'conexion.php';
require_once 'funciones.php';
$puntos=0;
if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['input1']) && isset($_POST['input2'])){
    $num1=$_POST['input1'];
    $num1--;
    $num2=$_POST['input2'];
    $num2--;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>resultado.php</title>
</head>
<body>
    <h1>Bienvenid@, <?= $_SESSION['login'];?></h1>
    <?php
    if(comprobar($num1,$num2,$_SESSION['baraja'])){
        $puntos=1
    ?>
        <h1>Acierto posiciones <?= $num1+1; ?> y <?= $num2+1; ?> después de <?= $_SESSION['levantadas'];?> intentos</h1>
        <h3><b>Se le sumará 1 punto, así como <?= $_SESSION['levantadas'];?></b></h3>
    <?php
        }else{
        $puntos=-1
    ?>
    <h1>Fallo posiciones <?= $num1; ?> y <?= $num2; ?> después de <?= $_SESSION['levantadas'];?> intentos</h1>
    <h3><b>Se le restará 1 punto, así como <?= $_SESSION['levantadas'];?></b></h3>
    <?php
            }
        $stmt = $conn->prepare("UPDATE jugador SET puntos = puntos + ?, extra = extra + ? WHERE login = ?");
        $stmt->bind_param("iis", $puntos, $_SESSION['levantadas'], $_SESSION['login']);
        $stmt->execute();
            ?>
    
    <h2>Puntos por jugador</h2>
    <table style="border:3px solid black;">
        <tr>
            <td style="border:3px solid black;">Nombre</td>
            <td style="border:3px solid black;">Puntos</td>
            <td style="border:3px solid black;">Extra</td>
        </tr>
            <?php
                $stmt = $conn->prepare("SELECT * FROM jugador");
                $stmt->execute();
                $filas = $stmt->get_result();
                foreach($filas as $datos){
            ?>
        <tr>
            <td style="border:3px solid black;"><?= $datos['nombre']; ?></td>
            <td style="border:3px solid black;"><?= $datos['puntos']; ?></td>
            <td style="border:3px solid black;"><?= $datos['extra']; ?></td>
          </tr>
               <?php
                }
                ?>
    </table>
    <br></br>
    <a href="salir.php">Volver a jugar</a>
</body>
</html>