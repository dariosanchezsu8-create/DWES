<?php
session_start();
require_once 'conexion.php';
$con=conectar();

if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['login']) && isset($_POST['clave'])){
        $_SESSION['login']=$_POST['login'];
        $_SESSION['clave']=$_POST['clave'];

        $sql ="SELECT nombre, login , clave FROM usuarios";
        $stmt=$con->prepare($sql);
        $stmt->execute();
        $resultado=$stmt->get_result();
        while ($fila = $resultado->fetch_assoc()) {
            $pwdBD=password_hash($fila['clave'],PASSWORD_DEFAULT);
            $_SESSION['nom']=$fila['nombre'];
            if($fila['login']==$_SESSION['login'] && password_verify($_SESSION['clave'], $pwdBD)) {
                header("Location: ronda.php");
                exit();
            }
       }
          echo "<p style='color:red;'>Usuario o clave incorrectos.</p>";
       }
    {

}

}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subasta - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Subasta – Acceso</h1>
    <form method="POST" action="">
        <p><label for="login">Login:</label> <input type="text" name="login" id="login"></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave"></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
</body>
</html>