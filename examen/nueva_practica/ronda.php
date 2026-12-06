<?php
session_start();
require_once 'conexion.php';
require_once 'funciones.php';
$con=conectar();
$valor=0;
if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['btn'])){
        $valor=$_POST['btn'];
    }
    if(isset($_POST['btnP'])){
        $_SESSION['puja_monedas']=$_SESSION['puja_monedas']+10;
        $_SESSION['monedas']=$_SESSION['monedas']-10;
        if($_SESSION['monedas']<=0){
            echo "Sin monedas";  
        }
    }

}else{
    if(!isset($_SESSION['pto'])){
        $puntos=0;
        $_SESSION['pto']=$puntos;
    }
    if(!isset($_SESSION['lotesWin'])){
        $loteWin=0;
        $_SESSION['lotesWin']=$loteWin;
    }  
    if(!isset($_SESSION['monedas'])){
        $_SESSION['monedas']=MONEDAS_INICIALES;
    } 
    if(!isset($_SESSION['puja_monedas'])){
        $pmonedas=0;
        $_SESSION['puja_monedas']=$pmonedas;
    } 
}
$resultado=consultaSql($con);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ronda.php</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <h1>Bienvenido/a <?= $_SESSION['nom']; ?></h1>
    <h1>Subasta Express - Ronda Activa</h1>
    <p>Monedas: <?= $_SESSION['monedas']; ?></p>
    <p>Puntos: <?= $_SESSION['pto']; ?></p>
    <p>Lotes Ganados: <?= $_SESSION['lotesWin']; ?></p>
    
    <div class="contenedor">
        <div>
            <?php
            $datos=asignacion($valor,consultaSql($con));
            ?>
            <h2>Lote en Subasta Activa:</h2>
            <img src="<?="img/". $datos['imagen']; ?>" width="130px" height="100px">
            <p>Bonificacion:<?= $datos['bonificacion']; ?> ptos</p>    
            <p>Puja Actual Rival: <?= $datos['precio_base']; ?>  monedas</p>    
           

            <p>Tu Puja <?= $_SESSION['puja_monedas']; ?> monedas</p>    
            <?php
                if($_SESSION['monedas']>=0){
            ?>
            <form action="" method="POST"> 
                <button type="submit" name="btnP">PUJAR (+10)</button>
            </form>
            <?php
                }
                ?>
            <form action="cerrar_ronda.php" method="POST">
                <button type="submit">FINALIZAR RONDA</button>
            </form>

        </div>
        <div>
            <h2>Catálogo de Lotes Disponibles:</h2>
        <table style="border:3px solid black;">
        <tr>
            <td style="border:3px solid black;">Imagen</td>
            <td style="border:3px solid black;">Artículo</td>
            <td style="border:3px solid black;">Puja Rival</td>
            <td style="border:3px solid black;">Bonificacion</td>
            <td style="border:3px solid black;">Acción</td>
        </tr>
            <?php
                for($i=0;$i<count($resultado);$i++){

            ?>
        <tr>
            <td style="border:3px solid black;"><img src="<?= "img/".$resultado[$i]['imagen'];?>" width="130px" height="100px"></td>
            <td style="border:3px solid black;"><?= $resultado[$i]['titulo'];?></td>
            <td style="border:3px solid black;"><?= $resultado[$i]['precio_base']; ?> </td>
            <td style="border:3px solid black;"><?= "+".$resultado[$i]['bonificacion'];?></td>
            <td style="border:3px solid black;">
            <form action="" method="POST">    
                <button type="submit" name="btn" value="<?= $i; ?>">Elegir</button>
            </form>
            </td>
                <?php
                }
                ?>
             </tr>
        </table>
        </div>
    </div>
</body>
</html>