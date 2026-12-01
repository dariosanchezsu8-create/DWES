<?php
// Ejercicio 1.a: comentario explicativo (RA1).
/*
El cliente desde su navegador envia la peticion al servidor web
Este hará cumplir las reglas interpretando el codigo y devolviendo un HTML
con la respuesta a la solicitud del cliente. En el caso de que la peticion
solicite trabajar o consultar datos el servidor se encargará de devolver en su respuesta
los datos necesarios que el cliente solicita.
El codigo PHP se ejecuta en el lado del servidor y es interpretado por el interprete
PHP dentro del servidor. Este mostrará un HTML en el navegador del cliente
*/
// Ejercicio 1.c: lógica de acceso (validación, consulta preparada, sesión y redirección).

session_start();
require_once 'bd.php';
$con=conectar();

if($_SERVER['REQUEST_METHOD']==="POST"){
    if(isset($_POST['login']) && isset($_POST['clave'])){
        $_SESSION['login']=$_POST['login'];
        $_SESSION['clave']=$_POST['clave'];

        $sql ="SELECT nombre,login , clave FROM jugadores";
        $stmt=$con->prepare($sql);
        $stmt->execute();
        $resultado=$stmt->get_result();
        while ($fila = $resultado->fetch_assoc()) {
            $pwdBD=password_hash($fila['clave'],PASSWORD_DEFAULT);
            $_SESSION['nom']=$fila['nombre'];
            if($fila['login']==$_SESSION['login'] && password_verify($_SESSION['clave'], $pwdBD)) {
                header("Location: jugar.php");
                exit();
            }
       }
          echo "<p style='color:red;'>Usuario o clave incorrectos.</p>";
       }
    }



?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tragaperras - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        label { display: inline-block; width: 70px; }
        p { margin: 10px 0; }
        .error { color: #c62828; }
    </style>
</head>
<body>
    <h1>Tragaperras – Acceso</h1>
    <form method="post" action="">
        <p><label for="login">Login:</label> <input type="text" name="login" id="login"></p>
        <p><label for="clave">Clave:</label> <input type="password" name="clave" id="clave"></p>
        <p><label></label> <input type="submit" name="entrar" value="ENTRAR"></p>
    </form>
</body>
</html>
