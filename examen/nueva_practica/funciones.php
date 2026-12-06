<?php
function asignacion(int $indice, array $consulta):array {
    $datos=$consulta[$indice];
    return $datos;
}


function consultaSql(mysqli $con): array{
    $filas=[];
    $sql="SELECT * FROM lotes";
    $stmt=$con->prepare($sql);
    $stmt->execute();
    $resultado=$stmt->get_result();
    $filas = $resultado ? $resultado->fetch_all(MYSQLI_ASSOC) : [];
    return $filas;
   }

?>