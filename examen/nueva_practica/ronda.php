<?php
session_start();
require_once 'conexion.php';
require_once 'funciones.php';
$con=conectar();
$valor=0;
$ganaLote=false;
if($_SERVER['REQUEST_METHOD']==="POST"){

    if(isset($_POST['btn'])){
        $_SESSION['puja_monedas']=0;
        $valor=$_POST['btn'];
        $datos=asignacion($valor,consultaSql($con));
        $_SESSION['datosAll']=$datos;
        $_SESSION['puja_rival']=$_SESSION['datosAll']['precio_base'];
        $_SESSION['imagen']=$_SESSION['datosAll']['imagen'];
        $_SESSION['boni']=$_SESSION['datosAll']['bonificacion'];
    }
    if(isset($_POST['btnP'])){
         if(!$_SESSION['monedas']>0){
            echo "Sin monedas"; 
         }
        $_SESSION['puja_monedas']=$_SESSION['puja_monedas']+10;
        $_SESSION['monedas']=$_SESSION['monedas']-10;

        $aleatorio=random_int(0,MAX_RIVAL_EXTRA);
        $_SESSION['puja_rival']=$_SESSION['puja_rival']+$aleatorio;
        if($_SESSION['puja_monedas']>$_SESSION['puja_rival'] && $_SESSION['monedas']>=0){
            $ganaLote=true;
            $_SESSION['lotesWin']++;
            $_SESSION['pto']=$_SESSION['pto']+$_SESSION['boni'];
    }
    }

}else{
    if(!isset($_SESSION['pto'])){
        $puntos=0;
        $_SESSION['pto']=$puntos;
    }else{
        $_SESSION['pto']=0;
    }
    if(!isset($_SESSION['lotesWin'])){
        $loteWin=0;
        $_SESSION['lotesWin']=$loteWin;
    }else{
        $_SESSION['lotesWin']=0;
    }
    if(!isset($_SESSION['datosAll'])){
        $_SESSION['datosAll']="";
    }  
    if(!isset($_SESSION['monedas'])){
        $_SESSION['monedas']=MONEDAS_INICIALES;
    } 
    if(!isset($_SESSION['puja_monedas'])){
        $pmonedas=0;
        $_SESSION['puja_monedas']=$pmonedas;
    }else{
        $_SESSION['puja_monedas']=0;
    }
    
    if(!isset($_SESSION['boni'])){
        $_SESSION['boni']=0;
        }  
    if(!isset($_SESSION['puja_rival'])){
        $_SESSION['puja_rival']=0;
        }
    if(!isset($_SESSION['imagen'])){
        $_SESSION['imagen']="";
        }
    $datos=asignacion($valor,consultaSql($con));
    $_SESSION['datosAll']=$datos;
        $_SESSION['puja_rival']=$_SESSION['datosAll']['precio_base'];
        $_SESSION['imagen']=$_SESSION['datosAll']['imagen'];
        $_SESSION['boni']=$_SESSION['datosAll']['bonificacion'];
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
            ?>
            <h2>Lote en Subasta Activa:</h2>
            <img src="<?="img/". $_SESSION['imagen']; ?>" width="130px" height="100px">
            <p>Bonificacion: <?= $_SESSION['boni']; ?> ptos</p>    
            <p>Puja Actual Rival: <?= $_SESSION['puja_rival']; ?>  monedas</p>    
           

            <p>Tu Puja <?= $_SESSION['puja_monedas']; ?> monedas</p>    
            <?php
                if($_SESSION['monedas']>0){
                    if(!$ganaLote){
            ?>
            <form action="" method="POST"> 
                <button type="submit" name="btnP">PUJAR (+10)</button>
            </form>
            <?php
                }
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