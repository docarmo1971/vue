<?php
include "conexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO articulos (codigo, descripcion, cantidad, precio)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "ssid",
    $data['codigo'],
    $data['descripcion'],
    $data['cantidad'],
    $data['precio']
);

$stmt->execute();

echo json_encode(["ok" => true]);
