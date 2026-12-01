<?php
/**
 * bd.php - Funciones de acceso a la base de datos TRAGAPERRAS.
 * Se facilita la función conectar(). El alumno añadirá validarUsuario(),
 * guardarPartida() y obtenerEstadisticas().
 */
require_once 'config.php';

/**
 * Abre una conexión con la base de datos usando las constantes de config.php.
 *
 * @return mysqli Conexión abierta con juego de caracteres utf8mb4.
 */
function conectar(): mysqli
{
    $con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$con) {
        die('Error de conexión: ' . mysqli_connect_error());
    }
    mysqli_set_charset($con, 'utf8mb4');
    return $con;
}
