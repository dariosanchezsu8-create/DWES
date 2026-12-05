<?php
session_start();
require_once 'conexion.php';
$con=conectar();
if($_SERVER['REQUEST_METHOD']==="POST"){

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
    
    $sql="SELECT * FROM lotes";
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
    <title>ronda.php</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>
    <h1>Bienvenido/a <?= $_SESSION['nom']; ?></h1>
    <h1>Subasta Express - Ronda Activa</h1>
    <p>Monedas: <?= $_SESSION['monedas']; ?></p>
    <p>Puntos: <?= $_SESSION['pto']; ?></p>
    <p>Lotes Ganados: <?= $_SESSION['lotesWin']; ?></p>
    
    <div class="contendor">
        <div>
            <h2>Lote en Subasta Activa:</h2>
            <p>Bonificacion: x ptos</p>    
            <p>Puja Actual Rival: x monedas</p>    
            <p></p> 
            
            

            <p>Tu Puja x monedas</p>    
            <button type="submit">PUJAR (+10)</button>
            <button type="submit">FINALIZAR RONDA</button>
        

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
                foreach($filas as $datos){

            ?>
        <tr>
            <td style="border:3px solid black;"><img src="<?= "img/".$datos['imagen'];?>" width="130px" height="100px"></td>
            <td style="border:3px solid black;"><?= $datos['titulo'];?></td>
            <td style="border:3px solid black;"><?= $datos['precio_base'] ?> </td>
            <td style="border:3px solid black;"><?= "+".$datos['bonificacion'];?></td>
            <td style="border:3px solid black;"><button type="submit">Elegir</button></td>
                <?php
                }
                ?>
        </tr>

</table>
        </div>

    </div>
</body>
</html>