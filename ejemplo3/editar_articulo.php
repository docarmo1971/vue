<?php
include "conexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$sql = "UPDATE articulos
        SET codigo=?, descripcion=?, cantidad=?, precio=?
        WHERE id=?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param(
    "ssidi",
    $data['codigo'],
    $data['descripcion'],
    $data['cantidad'],
    $data['precio'],
    $data['id']
);

$stmt->execute();

echo json_encode(["ok" => true]);
