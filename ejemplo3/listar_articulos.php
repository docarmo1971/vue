<?php
include "conexion.php";

$resultado = $conexion->query("SELECT * FROM articulos");
$articulos = [];

while ($fila = $resultado->fetch_assoc()) {
    $articulos[] = $fila;
}

echo json_encode($articulos);
