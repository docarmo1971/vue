<?php
$conexion = new mysqli("localhost", "root", "", "factura_vue");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión");
}
